<?php

namespace App\Console\Commands;

use App\Models\SchoolStudent;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use RuntimeException;

#[Signature('students:import {file : Path to a UTF-8 CSV roster}')]
#[Description('Import or update the student roster from a CSV file')]
class ImportSchoolStudents extends Command
{
    private const REQUIRED_COLUMNS = [
        'jenjang', 'kelas', 'rombel', 'nama_lengkap', 'nama_orang_tua_1', 'nama_orang_tua_2', 'email', 'whatsapp',
    ];

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $handle = fopen($this->argument('file'), 'rb');
        if ($handle === false) {
            $this->error('File CSV tidak dapat dibuka.');

            return self::FAILURE;
        }

        try {
            $headers = fgetcsv($handle);
            if ($headers === false || array_diff(self::REQUIRED_COLUMNS, $headers) !== []) {
                throw new RuntimeException('Header wajib: '.implode(',', self::REQUIRED_COLUMNS));
            }

            $imported = 0;
            DB::transaction(function () use ($handle, $headers, &$imported): void {
                while (($values = fgetcsv($handle)) !== false) {
                    if (count($values) !== count($headers)) {
                        continue;
                    }

                    $row = array_combine($headers, $values);
                    if ($row === false || collect(self::REQUIRED_COLUMNS)->take(6)->contains(fn (string $column): bool => trim($row[$column]) === '')) {
                        continue;
                    }

                    SchoolStudent::query()->updateOrCreate(
                        array_intersect_key($row, array_flip(['jenjang', 'kelas', 'rombel', 'nama_lengkap'])),
                        array_intersect_key($row, array_flip(['nama_orang_tua_1', 'nama_orang_tua_2', 'email', 'whatsapp'])),
                    );
                    $imported++;
                }
            });

            $this->info("Roster siswa berhasil diimpor/diperbarui: {$imported} baris.");

            return self::SUCCESS;
        } catch (RuntimeException $exception) {
            $this->error($exception->getMessage());

            return self::FAILURE;
        } finally {
            fclose($handle);
        }
    }
}
