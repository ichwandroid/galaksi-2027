<?php

namespace Tests\Feature;

use App\Models\SchoolStudent;
use App\Models\TicketOrder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TicketRegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_ticket_form_page_renders(): void
    {
        $this->get('/tiket')
            ->assertOk()
            ->assertSee('Pesan Tiket')
            ->assertSee('Formulir Pemesanan');
    }

    public function test_visitor_can_submit_ticket_order_and_view_receipt(): void
    {
        $student = SchoolStudent::query()->create([
            'jenjang' => 'SD',
            'kelas' => '4',
            'rombel' => 'A',
            'nama_lengkap' => 'Dewi Anggraini',
            'nama_orang_tua_1' => 'Bapak Dewi',
            'nama_orang_tua_2' => 'Ibu Dewi',
        ]);

        $response = $this->post('/tiket', [
            'student_id' => $student->id,
            'buyer_email' => 'dewi@example.com',
            'buyer_phone' => '081234567899',
            'category' => 'VIP',
            'quantity' => 3,
            'notes' => 'Wali murid SD 2',
        ]);

        $order = TicketOrder::query()->firstOrFail();

        $this->assertSame('Dewi Anggraini', $order->buyer_name);
        $this->assertSame(225000, $order->total_amount);
        $this->assertSame('pending', $order->status);

        $response->assertRedirect("/tiket/{$order->order_code}");

        $this->get("/tiket/{$order->order_code}")
            ->assertOk()
            ->assertSee($order->order_code)
            ->assertSee('Dewi Anggraini')
            ->assertSee('225.000');
    }

    public function test_tenant_umkm_page_renders(): void
    {
        $this->get('/tenant')
            ->assertOk()
            ->assertSee('Tenant UMKM')
            ->assertSee('388788781')
            ->assertSee('Danny');
    }
}
