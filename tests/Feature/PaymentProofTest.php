<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class PaymentProofTest extends TestCase
{
    use RefreshDatabase;

    public function test_order_participants_can_view_a_private_payment_proof(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('payments/proof.jpg', 'private image');

        [$buyer, $seller, $order] = $this->createOrderWithProof('uploads/payments/proof.jpg');

        $this->actingAs($buyer)
            ->get(route('orders.proof.show', $order))
            ->assertOk()
            ->assertHeader('content-type', 'image/jpeg');

        $this->actingAs($seller)
            ->get(route('orders.proof.show', $order))
            ->assertOk();
    }

    public function test_unrelated_users_cannot_view_a_payment_proof(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('payments/proof.jpg', 'private image');

        [, , $order] = $this->createOrderWithProof('payments/proof.jpg');

        $this->actingAs($this->createUser('pembeli'))
            ->get(route('orders.proof.show', $order))
            ->assertForbidden();
    }

    private function createOrderWithProof(string $proof): array
    {
        $buyer = $this->createUser('pembeli');
        $seller = $this->createUser('petani');

        $order = Order::create([
            'code' => 'AGR-TEST-001',
            'buyer_id' => $buyer->id,
            'seller_id' => $seller->id,
            'recipient_name' => 'Pembeli',
            'phone' => '081234567890',
            'shipping_address' => 'Alamat uji',
            'total' => 10000,
        ]);

        Payment::create([
            'order_id' => $order->id,
            'method' => 'transfer',
            'status' => 'menunggu_verifikasi',
            'amount' => 10000,
            'proof' => $proof,
        ]);

        return [$buyer, $seller, $order];
    }

    private function createUser(string $role): User
    {
        return User::create([
            'name' => ucfirst($role),
            'email' => Str::uuid() . '@example.test',
            'password' => 'test-password',
            'role' => $role,
            'is_active' => true,
        ]);
    }
}
