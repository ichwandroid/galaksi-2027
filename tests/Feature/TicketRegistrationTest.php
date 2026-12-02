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
            ->assertSee('Konfirmasi')
            ->assertSee('Formulir Konfirmasi Kehadiran');
    }

    public function test_attending_student_gets_free_student_and_two_reguler_parent_tickets(): void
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
            'upgrade_vip_qty' => 0,
            'extra_reguler_qty' => 0,
            'extra_vip_qty' => 0,
        ]);

        $order = TicketOrder::query()->firstOrFail();

        $this->assertTrue($order->is_attending);
        $this->assertSame('Dewi Anggraini', $order->buyer_name);
        $this->assertSame('Reguler', $order->category);
        $this->assertSame(3, $order->quantity);
        $this->assertSame(0, $order->total_amount);

        $response->assertRedirect("/tiket/{$order->order_code}");

        $this->get("/tiket/{$order->order_code}")
            ->assertOk()
            ->assertSee($order->order_code)
            ->assertSee('Dewi Anggraini')
            ->assertSee('1 tiket (Gratis)')
            ->assertSee('2 Reguler (Gratis)')
            ->assertSee('Gratis (Rp 0)');
    }

    public function test_attending_student_can_upgrade_parent_tickets_to_vip_and_add_extra_tickets(): void
    {
        $student = SchoolStudent::query()->create([
            'jenjang' => 'SMP',
            'kelas' => '7',
            'rombel' => 'B',
            'nama_lengkap' => 'Raka Pratama',
            'nama_orang_tua_1' => 'Bapak Raka',
            'nama_orang_tua_2' => 'Ibu Raka',
        ]);

        // Upgrade 2 parent tickets to VIP (2 * 40.000 = 80.000)
        // + 1 extra Reguler (35.000) + 1 extra VIP (75.000) => 190.000 total, 5 tickets
        $response = $this->post('/tiket', [
            'student_id' => $student->id,
            'buyer_email' => 'raka@example.com',
            'buyer_phone' => '081234567800',
            'upgrade_vip_qty' => 2,
            'extra_reguler_qty' => 1,
            'extra_vip_qty' => 1,
        ]);

        $order = TicketOrder::query()->firstOrFail();

        $this->assertSame('VIP', $order->category);
        $this->assertSame(2, $order->upgrade_vip_qty);
        $this->assertSame(1, $order->extra_reguler_qty);
        $this->assertSame(1, $order->extra_vip_qty);
        $this->assertSame(5, $order->quantity);
        $this->assertSame(190000, $order->total_amount);

        $response->assertRedirect("/tiket/{$order->order_code}");

        $this->get("/tiket/{$order->order_code}")
            ->assertOk()
            ->assertSee('2 Upgrade VIP')
            ->assertSee('1 Reguler, 1 VIP')
            ->assertSee('190.000');
    }

    public function test_siblings_with_same_no_kk_only_get_two_free_parent_tickets_once_and_no_kk_is_hidden(): void
    {
        $kk = '3573010101010001';

        $olderSibling = SchoolStudent::query()->create([
            'jenjang' => 'SMP',
            'kelas' => '8',
            'rombel' => 'A',
            'nama_lengkap' => 'Ahmad Kakak',
            'no_kk' => $kk,
            'nama_orang_tua_1' => 'Bapak Ahmad',
            'nama_orang_tua_2' => 'Ibu Ahmad',
        ]);

        $youngerSibling = SchoolStudent::query()->create([
            'jenjang' => 'SD',
            'kelas' => '3',
            'rombel' => 'B',
            'nama_lengkap' => 'Siti Adik',
            'no_kk' => $kk,
            'nama_orang_tua_1' => 'Bapak Ahmad',
            'nama_orang_tua_2' => 'Ibu Ahmad',
        ]);

        // JSON endpoint must not leak no_kk, and initially quota is unclaimed
        $this->getJson("/tiket/siswa/{$youngerSibling->id}")
            ->assertOk()
            ->assertJson([
                'id' => $youngerSibling->id,
                'parent_quota_claimed' => false,
            ])
            ->assertJsonMissing(['no_kk' => $kk]);

        // Older sibling claims the 2 free parent tickets (3 total tickets, Rp 0)
        $this->post('/tiket', [
            'student_id' => $olderSibling->id,
            'buyer_email' => 'ortu@example.com',
            'buyer_phone' => '081234567822',
            'upgrade_vip_qty' => 0,
            'extra_reguler_qty' => 0,
            'extra_vip_qty' => 0,
        ])->assertRedirect();

        // Younger sibling endpoint now reports parent_quota_claimed = true, still without no_kk
        $this->getJson("/tiket/siswa/{$youngerSibling->id}")
            ->assertOk()
            ->assertJson([
                'id' => $youngerSibling->id,
                'parent_quota_claimed' => true,
            ])
            ->assertJsonMissing(['no_kk' => $kk]);

        // Even if younger sibling tries to upgrade parent tickets, backend grants 0 free parent tickets
        // and only charges for extra tickets (1 extra Reguler = Rp 35.000), total = 2 tickets (1 student + 1 extra)
        $response = $this->post('/tiket', [
            'student_id' => $youngerSibling->id,
            'buyer_email' => 'ortu@example.com',
            'buyer_phone' => '081234567822',
            'upgrade_vip_qty' => 2,
            'extra_reguler_qty' => 1,
            'extra_vip_qty' => 0,
        ]);

        $secondOrder = TicketOrder::query()->where('student_id', $youngerSibling->id)->firstOrFail();

        $this->assertSame(0, $secondOrder->parent_tickets_qty);
        $this->assertSame(0, $secondOrder->upgrade_vip_qty);
        $this->assertSame(2, $secondOrder->quantity);
        $this->assertSame(35000, $secondOrder->total_amount);

        $response->assertRedirect("/tiket/{$secondOrder->order_code}");

        $this->get("/tiket/{$secondOrder->order_code}")
            ->assertOk()
            ->assertSee('0 tiket (Kuota keluarga sudah tercatat)')
            ->assertDontSee($kk);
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
