<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SchoolStudent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;
use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SchoolStudentController extends Controller
{
    private const REQUIRED_COLUMNS = [
        'jenjang', 'kelas', 'rombel', 'nama_lengkap', 'nama_orang_tua_1', 'nama_orang_tua_2', 'email', 'whatsapp',
    ];

    private const TEMPLATE_COLUMNS = [
        'jenjang', 'kelas', 'rombel', 'nama_lengkap', 'no_kk', 'nama_orang_tua_1', 'nama_orang_tua_2', 'email', 'whatsapp',
    ];

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $jenjang = (string) $request->query('jenjang', '');

        $students = SchoolStudent::query()
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($subQuery) use ($search): void {
                    $subQuery->where('nama_lengkap', 'like', "%{$search}%")
                        ->orWhere('no_kk', 'like', "%{$search}%")
                        ->orWhere('nama_orang_tua_1', 'like', "%{$search}%")
                        ->orWhere('nama_orang_tua_2', 'like', "%{$search}%");
                });
            })
            ->when($jenjang !== '', fn ($query) => $query->where('jenjang', $jenjang))
            ->orderBy('jenjang')
            ->orderBy('kelas')
            ->orderBy('rombel')
            ->orderBy('nama_lengkap')
            ->paginate(20)
            ->withQueryString();

        return view('admin.students.index', [
            'students' => $students,
            'search' => $search,
            'jenjang' => $jenjang,
            'levels' => SchoolStudent::query()->select('jenjang')->distinct()->orderBy('jenjang')->pluck('jenjang'),
            'totalStudents' => SchoolStudent::query()->count(),
        ]);
    }

    public function template(): StreamedResponse
    {
        return response()->streamDownload(function (): void {
            $handle = fopen('php://output', 'wb');
            fputcsv($handle, self::TEMPLATE_COLUMNS);
            fputcsv($handle, array_fill(0, count(self::TEMPLATE_COLUMNS), ''));
            fclose($handle);
        }, 'template-roster-siswa.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function import(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'roster' => ['required', 'file', 'mimes:csv,txt', 'max:20480'],
        ]);

        $handle = fopen($validated['roster']->getRealPath(), 'rb');
        if ($handle === false) {
            return back()->withErrors(['roster' => 'File CSV tidak dapat dibuka.']);
        }

        try {
            $headers = fgetcsv($handle);
            if ($headers === false) {
                throw new RuntimeException('File CSV kosong.');
            }

            $headers[0] = preg_replace('/^\xEF\xBB\xBF/', '', $headers[0]);
            $headers = array_map(static fn (string $header): string => trim($header), $headers);
            if (array_diff(self::REQUIRED_COLUMNS, $headers) !== []) {
                throw new RuntimeException('Header CSV harus berisi: '.implode(', ', self::REQUIRED_COLUMNS));
            }

            $rows = [];
            $invalidRows = [];
            $line = 1;
            while (($values = fgetcsv($handle)) !== false) {
                $line++;
                if (count($values) !== count($headers)) {
                    $invalidRows[] = $line;

                    continue;
                }

                $row = array_combine($headers, array_map('trim', $values));
                $validator = Validator::make($row, [
                    'jenjang' => ['required', 'string', 'max:80'],
                    'kelas' => ['required', 'string', 'max:80'],
                    'rombel' => ['required', 'string', 'max:80'],
                    'nama_lengkap' => ['required', 'string', 'max:255'],
                    'no_kk' => ['nullable', 'string', 'max:32'],
                    'nama_orang_tua_1' => ['required', 'string', 'max:255'],
                    'nama_orang_tua_2' => ['required', 'string', 'max:255'],
                    'email' => ['nullable', 'email', 'max:255'],
                    'whatsapp' => ['nullable', 'string', 'max:32'],
                ]);

                if ($validator->fails()) {
                    $invalidRows[] = $line;

                    continue;
                }

                $rows[] = $validator->validated();
            }

            if ($invalidRows !== []) {
                throw new RuntimeException('Impor dibatalkan. Periksa format dan data wajib pada baris: '.implode(', ', array_slice($invalidRows, 0, 20)).(count($invalidRows) > 20 ? ', dan lainnya' : '').'.');
            }

            DB::transaction(function () use ($rows): void {
                foreach ($rows as $row) {
                    SchoolStudent::query()->updateOrCreate(
                        array_intersect_key($row, array_flip(['jenjang', 'kelas', 'rombel', 'nama_lengkap'])),
                        array_intersect_key($row, array_flip(['no_kk', 'nama_orang_tua_1', 'nama_orang_tua_2', 'email', 'whatsapp'])),
                    );
                }
            });

            return redirect()->route('admin.students.index')
                ->with('success', 'Impor selesai. '.count($rows).' data siswa ditambahkan atau diperbarui.');
        } catch (RuntimeException $exception) {
            return back()->withErrors(['roster' => $exception->getMessage()]);
        } finally {
            fclose($handle);
        }
    }
}
