<?php

namespace App\Http\Controllers;

use App\Models\EventSetting;
use App\Models\SchoolStudent;
use App\Models\TicketOrder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class TicketRegistrationController extends Controller
{
    public const PRICE_REGULER = 35000;

    public const PRICE_VIP = 75000;

    public const PRICE_UPGRADE_VIP = 40000;

    public const FREE_STUDENT_TICKETS = 1;

    public const FREE_PARENT_TICKETS = 2;

    /**
     * Ticket categories and unit prices (IDR).
     *
     * @return array<string, array{label: string, price: int, desc: string}>
     */
    public static function categories(): array
    {
        return [
            'Reguler' => [
                'label' => 'Reguler',
                'price' => self::PRICE_REGULER,
                'desc' => 'Tiket tambahan Reguler untuk akses pertunjukan dan expo pendidikan.',
            ],
            'VIP' => [
                'label' => 'VIP',
                'price' => self::PRICE_VIP,
                'desc' => 'Tiket tambahan VIP untuk akses kursi prioritas pertunjukan dan expo pendidikan.',
            ],
        ];
    }

    public function create(): View
    {
        return view('tickets.create', [
            'setting' => EventSetting::current(),
            'categories' => self::categories(),
            'prices' => [
                'reguler' => self::PRICE_REGULER,
                'vip' => self::PRICE_VIP,
                'upgrade_vip' => self::PRICE_UPGRADE_VIP,
            ],
        ]);
    }

    public function studentOptions(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'jenjang' => ['nullable', 'string', 'max:80'],
            'kelas' => ['nullable', 'string', 'max:80'],
            'rombel' => ['nullable', 'string', 'max:80'],
            'q' => ['nullable', 'string', 'max:100'],
        ]);

        $students = SchoolStudent::query()
            ->when(isset($validated['jenjang']), fn ($query) => $query->where('jenjang', $validated['jenjang']))
            ->when(isset($validated['kelas']), fn ($query) => $query->where('kelas', $validated['kelas']))
            ->when(isset($validated['rombel']), fn ($query) => $query->where('rombel', $validated['rombel']))
            ->when(filled($validated['q'] ?? null), fn ($query) => $query->where('nama_lengkap', 'like', '%'.$validated['q'].'%'));

        if (isset($validated['jenjang'], $validated['kelas'], $validated['rombel'])) {
            return response()->json($students->orderBy('nama_lengkap')->get(['id', 'nama_lengkap']));
        }

        $column = match (true) {
            ! isset($validated['jenjang']) => 'jenjang',
            ! isset($validated['kelas']) => 'kelas',
            ! isset($validated['rombel']) => 'rombel',
            default => 'nama_lengkap',
        };

        return response()->json($students->select($column)->distinct()->orderBy($column)->pluck($column));
    }

    public function student(SchoolStudent $student): JsonResponse
    {
        return response()->json([
            ...$student->only(['id', 'nama_lengkap', 'nama_orang_tua_1', 'nama_orang_tua_2', 'email', 'whatsapp']),
            'parent_quota_claimed' => $this->hasClaimedFamilyParentQuota($student),
        ]);
    }

    private function hasClaimedFamilyParentQuota(SchoolStudent $student): bool
    {
        if (blank($student->no_kk)) {
            return false;
        }

        return TicketOrder::query()
            ->where('status', '!=', 'cancelled')
            ->where('is_attending', true)
            ->where('parent_tickets_qty', '>', 0)
            ->whereHas('student', fn ($query) => $query->where('no_kk', $student->no_kk))
            ->exists();
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'student_id' => ['required', 'integer', 'exists:school_students,id'],
            'buyer_email' => ['required', 'email', 'max:255'],
            'buyer_phone' => ['required', 'string', 'max:32'],
            'upgrade_vip_qty' => ['nullable', 'integer', 'min:0', 'max:2'],
            'extra_reguler_qty' => ['nullable', 'integer', 'min:0', 'max:20'],
            'extra_vip_qty' => ['nullable', 'integer', 'min:0', 'max:20'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $student = SchoolStudent::query()->findOrFail($validated['student_id']);
        $parentQuotaClaimed = $this->hasClaimedFamilyParentQuota($student);

        $parentTicketsQty = $parentQuotaClaimed ? 0 : self::FREE_PARENT_TICKETS;
        $upgradeVipQty = $parentTicketsQty > 0 ? (int) ($validated['upgrade_vip_qty'] ?? 0) : 0;
        $extraRegulerQty = (int) ($validated['extra_reguler_qty'] ?? 0);
        $extraVipQty = (int) ($validated['extra_vip_qty'] ?? 0);

        $totalQuantity = self::FREE_STUDENT_TICKETS + $parentTicketsQty + $extraRegulerQty + $extraVipQty;
        $totalAmount = ($upgradeVipQty * self::PRICE_UPGRADE_VIP)
            + ($extraRegulerQty * self::PRICE_REGULER)
            + ($extraVipQty * self::PRICE_VIP);
        $category = ($upgradeVipQty > 0 || $extraVipQty > 0) ? 'VIP' : 'Reguler';

        $parentRegulerQty = $parentTicketsQty - $upgradeVipQty;
        $summaryParts = ['Hadir', '1 Siswa (Gratis)'];
        if ($parentTicketsQty === 0) {
            $summaryParts[] = '0 Ortu (Kuota keluarga sudah terpakai)';
        } else {
            if ($parentRegulerQty > 0) {
                $summaryParts[] = "{$parentRegulerQty} Ortu Reguler (Gratis)";
            }
            if ($upgradeVipQty > 0) {
                $summaryParts[] = "{$upgradeVipQty} Ortu Upgrade VIP";
            }
        }
        if ($extraRegulerQty > 0) {
            $summaryParts[] = "+{$extraRegulerQty} Tambahan Reguler";
        }
        if ($extraVipQty > 0) {
            $summaryParts[] = "+{$extraVipQty} Tambahan VIP";
        }
        $summaryText = implode(' · ', $summaryParts);

        $parents = trim($student->nama_orang_tua_1.' / '.$student->nama_orang_tua_2, ' /');
        $notesParts = ["Orang tua: {$parents}", $summaryText];
        if (filled($validated['notes'] ?? null)) {
            $notesParts[] = 'Catatan: '.trim((string) $validated['notes']);
        }

        do {
            $orderCode = 'GLK-2027-'.strtoupper(Str::random(5));
        } while (TicketOrder::query()->where('order_code', $orderCode)->exists());

        $order = TicketOrder::query()->create([
            'order_code' => $orderCode,
            'student_id' => $student->id,
            'buyer_name' => $student->nama_lengkap,
            'buyer_email' => $validated['buyer_email'],
            'buyer_phone' => $validated['buyer_phone'],
            'is_attending' => true,
            'category' => $category,
            'parent_tickets_qty' => $parentTicketsQty,
            'upgrade_vip_qty' => $upgradeVipQty,
            'extra_reguler_qty' => $extraRegulerQty,
            'extra_vip_qty' => $extraVipQty,
            'quantity' => $totalQuantity,
            'total_amount' => $totalAmount,
            'status' => 'pending',
            'notes' => implode(' | ', $notesParts),
        ]);

        return redirect()->route('tickets.show', $order->order_code);
    }

    public function show(string $orderCode): View
    {
        $order = TicketOrder::query()
            ->where('order_code', $orderCode)
            ->firstOrFail();

        return view('tickets.show', [
            'order' => $order,
            'setting' => EventSetting::current(),
        ]);
    }
}
