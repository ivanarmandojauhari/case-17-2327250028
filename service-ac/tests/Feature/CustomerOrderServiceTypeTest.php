<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerOrderServiceTypeTest extends TestCase
{
    use RefreshDatabase;

    public function test_order_form_shows_the_three_supported_service_types(): void
    {
        $customer = $this->createUser(User::ROLE_CUSTOMER, User::STATUS_APPROVED, 'customer@example.test');

        $this->actingAs($customer)
            ->get(route('customer.orders.create'))
            ->assertOk()
            ->assertSee('value="cuci_ac"', false)
            ->assertSee('value="isi_freon"', false)
            ->assertSee('value="perbaikan"', false)
            ->assertDontSee('value="bongkar_pasang"', false);
    }

    public function test_customer_can_submit_each_supported_service_type(): void
    {
        $customer = $this->createUser(User::ROLE_CUSTOMER, User::STATUS_APPROVED, 'customer@example.test');

        foreach (array_keys(Order::SERVICE_TYPES) as $index => $serviceType) {
            $this->actingAs($customer)
                ->post(route('customer.orders.store'), [
                    'service_type' => $serviceType,
                    'ac_unit_count' => 1,
                    'problem_description' => 'AC tidak dingin',
                    'service_address' => 'Alamat pelanggan',
                    'scheduled_at' => now()->addDays($index + 1)->format('Y-m-d H:i:s'),
                ])
                ->assertRedirect(route('customer.orders.index'));

            $this->assertDatabaseHas('orders', [
                'user_id' => $customer->id,
                'service_type' => $serviceType,
            ]);
        }
    }

    public function test_customer_cannot_submit_an_unsupported_service_type(): void
    {
        $customer = $this->createUser(User::ROLE_CUSTOMER, User::STATUS_APPROVED, 'customer@example.test');

        $this->actingAs($customer)
            ->from(route('customer.orders.create'))
            ->post(route('customer.orders.store'), [
                'service_type' => 'perbaikan_umum',
                'ac_unit_count' => 1,
                'problem_description' => 'AC tidak dingin',
                'service_address' => 'Alamat pelanggan',
                'scheduled_at' => now()->addDay()->format('Y-m-d H:i:s'),
            ])
            ->assertSessionHasErrors('service_type');

        $this->assertDatabaseCount('orders', 0);
    }

    public function test_admin_order_list_displays_service_type_labels(): void
    {
        $admin = $this->createUser(User::ROLE_ADMIN, User::STATUS_APPROVED, 'admin@example.test');
        $customer = $this->createUser(User::ROLE_CUSTOMER, User::STATUS_APPROVED, 'customer@example.test');

        foreach (Order::SERVICE_TYPES as $serviceType => $label) {
            Order::create([
                'order_code' => 'ORD-'.strtoupper($serviceType),
                'user_id' => $customer->id,
                'service_type' => $serviceType,
                'ac_unit_count' => 1,
                'problem_description' => 'AC tidak dingin',
                'service_address' => 'Alamat pelanggan',
                'scheduled_at' => now()->addDay(),
            ]);
        }

        $this->actingAs($admin)
            ->get(route('admin.orders.index'))
            ->assertOk()
            ->assertSee('Cuci AC')
            ->assertSee('Isi Freon')
            ->assertSee('Perbaikan');
    }

    private function createUser(string $role, string $status, string $email): User
    {
        return User::create([
            'name' => ucfirst($role),
            'email' => $email,
            'password' => 'password',
            'role' => $role,
            'status' => $status,
        ]);
    }
}
