<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminOrderStatusTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'name' => 'Test Admin',
            'email' => 'admin@example.test',
            'password' => 'password',
            'role' => User::ROLE_ADMIN,
            'status' => User::STATUS_APPROVED,
        ]);
    }

    public function test_admin_cannot_start_service_until_payment_is_approved(): void
    {
        $order = $this->createOrder(Order::STATUS_APPROVED, Payment::STATUS_PENDING);

        $this->actingAs($this->admin)
            ->post(route('admin.orders.updateStatus', $order), ['status' => Order::STATUS_IN_PROGRESS])
            ->assertSessionHasErrors('status');

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => Order::STATUS_APPROVED,
        ]);
    }

    public function test_admin_can_move_a_paid_order_through_the_service_lifecycle(): void
    {
        $order = $this->createOrder(Order::STATUS_APPROVED, Payment::STATUS_APPROVED);

        $this->actingAs($this->admin)
            ->post(route('admin.orders.updateStatus', $order), ['status' => Order::STATUS_IN_PROGRESS]);

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => Order::STATUS_IN_PROGRESS,
        ]);

        $this->post(route('admin.orders.updateStatus', $order), ['status' => Order::STATUS_COMPLETED]);

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => Order::STATUS_COMPLETED,
        ]);
    }

    public function test_admin_cannot_mark_an_approved_order_completed_without_starting_service(): void
    {
        $order = $this->createOrder(Order::STATUS_APPROVED, Payment::STATUS_APPROVED);

        $this->actingAs($this->admin)
            ->post(route('admin.orders.updateStatus', $order), ['status' => Order::STATUS_COMPLETED])
            ->assertSessionHasErrors('status');

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => Order::STATUS_APPROVED,
        ]);
    }

    private function createOrder(string $status, string $paymentStatus): Order
    {
        $customer = User::create([
            'name' => 'Test Customer',
            'email' => 'customer@example.test',
            'password' => 'password',
            'role' => User::ROLE_CUSTOMER,
            'status' => User::STATUS_APPROVED,
        ]);

        $order = Order::create([
            'order_code' => 'ORD-STATUS1',
            'user_id' => $customer->id,
            'service_type' => 'cuci_ac',
            'ac_unit_count' => 1,
            'problem_description' => 'AC tidak dingin',
            'service_address' => 'Alamat pelanggan',
            'scheduled_at' => now()->addDay(),
            'estimated_cost' => 400000,
            'status' => $status,
        ]);

        Payment::create([
            'order_id' => $order->id,
            'user_id' => $customer->id,
            'amount' => 400000,
            'payment_method' => 'transfer_bank',
            'status' => $paymentStatus,
        ]);

        return $order;
    }
}
