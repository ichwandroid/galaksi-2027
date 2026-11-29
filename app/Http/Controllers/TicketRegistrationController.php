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
                'price' => 35000,
                'desc' => 'Berlaku untuk 2 orang tua. Akses pertunjukan dan expo pendidikan.',
            ],
            'VIP' => [
                'label' => 'VIP',
                'price' => 75000,
                'desc' => 'Berlaku untuk 2 orang tua. Akses VIP pertunjukan dan expo pendidikan.',
            ],
        ];
    }

    public function create(): View
    {
        return view('tickets.create', [
            'setting' => EventSetting::current(),
            'categories' => self::categories(),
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
        return response()->json($student->only(['id', 'nama_lengkap', 'nama_orang_tua_1', 'nama_orang_tua_2', 'email', 'whatsapp']));
    }

    public function store(Request $request): RedirectResponse
    {
        $categories = self::categories();

        $validated = $request->validate([
            'student_id' => ['required', 'integer', 'exists:school_students,id'],
            'buyer_email' => ['required', 'email', 'max:255'],
            'buyer_phone' => ['required', 'string', 'max:32'],
            'category' => ['required', 'in:'.implode(',', array_keys($categories))],
            'quantity' => ['required', 'integer', 'min:1', 'max:20'],
        ]);

        $student = SchoolStudent::query()->findOrFail($validated['student_id']);

        $unitPrice = $categories[$validated['category']]['price'];
        $totalAmount = $unitPrice * (int) $validated['quantity'];

        do {
            $orderCode = 'GLK-2027-'.strtoupper(Str::random(5));
        } while (TicketOrder::query()->where('order_code', $orderCode)->exists());

        $order = TicketOrder::query()->create([
            'order_code' => $orderCode,
            'buyer_name' => $student->nama_lengkap,
            'buyer_email' => $validated['buyer_email'],
            'buyer_phone' => $validated['buyer_phone'],
            'category' => $validated['category'],
            'quantity' => (int) $validated['quantity'],
            'total_amount' => $totalAmount,
            'status' => 'pending',
            'notes' => 'Orang tua: '.$student->nama_orang_tua_1.' / '.$student->nama_orang_tua_2,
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
