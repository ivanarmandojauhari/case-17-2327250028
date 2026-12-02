<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CustomerPaymentAmountTest extends TestCase
{
    use RefreshDatabase;

    public function test_payment_uses_admin_estimate_and_shows_status_alerts(): void
    {
        Storage::fake('public');

        $customer = User::create([
            'name' => 'Test Customer',
            'email' => 'customer@example.test',
            'password' => 'password',
            'role' => User::ROLE_CUSTOMER,
            'status' => User::STATUS_APPROVED,
        ]);

        $order = Order::create([
            'order_code' => 'ORD-TEST123',
            'user_id' => $customer->id,
            'service_type' => 'cuci_ac',
            'tipe_ac' => 'cassette',
            'ac_unit_count' => 1,
            'problem_description' => 'AC tidak dingin',
            'service_address' => 'Alamat pelanggan',
            'scheduled_at' => now()->addDay(),
            'estimated_cost' => 400000,
            'status' => Order::STATUS_APPROVED,
        ]);

        $this->actingAs($customer)
            ->get(route('customer.payments.create', $order))
            ->assertOk()
            ->assertSee('Tipe AC')
            ->assertSee('Cassette');

        $response = $this->actingAs($customer)->post(route('customer.payments.store', $order), [
            'amount' => 1,
            'payment_method' => 'transfer_bank',
            'payment_proof' => UploadedFile::fake()->createWithContent(
                'proof.png',
                base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAIAAACQd1PeAAAADUlEQVR4nGP4z8AAAAMBAQDJ/pLvAAAAAElFTkSuQmCC')
            ),
        ]);

        $response->assertRedirect(route('customer.orders.show', $order));
        $this->assertDatabaseHas('payments', [
            'order_id' => $order->id,
            'user_id' => $customer->id,
            'amount' => 400000,
        ]);

        $payment = Payment::where('order_id', $order->id)->firstOrFail();

        $this->actingAs($customer)
            ->get(route('customer.payments.show', $payment))
            ->assertSee('Konfirmasi pembayaran telah dikirim dan menunggu verifikasi admin.')
            ->assertSee('Tipe AC')
            ->assertSee('Cassette');

        $admin = User::create([
            'name' => 'Test Admin',
            'email' => 'admin@example.test',
            'password' => 'password',
            'role' => User::ROLE_ADMIN,
            'status' => User::STATUS_APPROVED,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.payments.show', $payment))
            ->assertSee('Konfirmasi pembayaran ini menunggu verifikasi Anda.')
            ->assertSee('Tipe AC')
            ->assertSee('Cassette');

        $payment->update([
            'status' => Payment::STATUS_REJECTED,
            'admin_note' => 'Bukti pembayaran kurang jelas.',
        ]);

        $this->actingAs($customer)
            ->get(route('customer.payments.show', $payment))
            ->assertSee('Bukti pembayaran kurang jelas.')
            ->assertSee('Kirim Ulang Konfirmasi');
    }
}
