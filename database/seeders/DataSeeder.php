<?php

namespace Database\Seeders;

use App\Models\Author;
use App\Models\Contract;
use App\Models\Role;
use App\Models\User;
use App\Models\WillingnessForm;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * DataSeeder — data dummy.
 */
class DataSeeder extends Seeder
{
    public function run(): void
    {
        $penulisRole = Role::where('name', 'penulis')->firstOrFail();
        $admin = User::whereHas('role', fn ($q) => $q->where('name', 'admin'))->firstOrFail();

        $forms = [
            [
                'main_author_name' => 'Dr. Budi Santoso',
                'main_author_email' => 'budi.santoso@uny.ac.id',
                'main_author_institution' => 'Universitas Negeri Yogyakarta',
                'main_author_phone' => '081234567801',
                'co_author_1_name' => 'Drs. Hadi Purnomo, M.Pd.',
                'co_author_1_email' => 'hadi.purnomo@uny.ac.id',
                'co_author_1_institution' => 'Universitas Negeri Yogyakarta',
                'book_title' => 'Pengantar Kecerdasan Artifisial untuk Pendidikan',
                'book_type' => 'bukuajar',
                'field_of_study' => 'Teknologi Pendidikan',
                'book_abstract' => 'Buku ajar pengantar konsep kecerdasan artifisial dan penerapannya dalam pembelajaran.',
                'target_audience' => 'Mahasiswa S1 Teknologi Pendidikan',
                'status' => 'approved',
                'contract_status' => 'contract_validated',
            ],
            [
                'main_author_name' => 'Siti Rahayu, M.Si.',
                'main_author_email' => 'siti.rahayu@uny.ac.id',
                'main_author_institution' => 'Universitas Negeri Yogyakarta',
                'main_author_phone' => '081234567802',
                'co_author_1_name' => 'Dr. Rina Wulandari',
                'co_author_1_email' => 'rina.wulandari@uny.ac.id',
                'co_author_1_institution' => 'Universitas Negeri Yogyakarta',
                'book_title' => 'Metodologi Penelitian Kualitatif',
                'book_type' => 'bukureferensi',
                'field_of_study' => 'Penelitian Pendidikan',
                'book_abstract' => 'Referensi metode penelitian kualitatif dari desain sampai pelaporan.',
                'target_audience' => 'Mahasiswa Pascasarjana',
                'status' => 'approved',
                'contract_status' => 'contract_uploaded',
            ],
            [
                'main_author_name' => 'Agus Wijaya, M.Pd.',
                'main_author_email' => 'agus.wijaya@uny.ac.id',
                'main_author_institution' => 'Universitas Negeri Yogyakarta',
                'main_author_phone' => '081234567803',
                'co_author_1_name' => 'Dewi Anggraini, M.Pd.',
                'co_author_1_email' => 'dewi.anggraini@uny.ac.id',
                'co_author_1_institution' => 'Universitas Negeri Yogyakarta',
                'book_title' => 'Media Pembelajaran Interaktif Berbasis Web',
                'book_type' => 'bukuajar',
                'field_of_study' => 'Teknologi Pendidikan',
                'book_abstract' => null,
                'target_audience' => 'Mahasiswa S1',
                'status' => 'approved',
                'contract_status' => 'contract_rejected',
            ],
            [
                'main_author_name' => 'Dewi Lestari, M.Hum.',
                'main_author_email' => 'dewi.lestari@uny.ac.id',
                'main_author_institution' => 'Universitas Negeri Yogyakarta',
                'main_author_phone' => '081234567804',
                'co_author_1_name' => 'Fitri Handayani, M.Hum.',
                'co_author_1_email' => 'fitri.handayani@uny.ac.id',
                'co_author_1_institution' => 'Universitas Negeri Yogyakarta',
                'co_author_2_name' => 'Nur Halimah, M.Hum.',
                'co_author_2_email' => 'nur.halimah@uny.ac.id',
                'co_author_2_institution' => 'Universitas Negeri Yogyakarta',
                'book_title' => 'Sastra Anak dan Pembentukan Karakter',
                'book_type' => 'bukureferensi',
                'field_of_study' => 'Pendidikan Bahasa',
                'book_abstract' => 'Kajian sastra anak sebagai media pembentukan karakter peserta didik.',
                'target_audience' => 'Guru dan Mahasiswa',
                'status' => 'pending',
                'contract_status' => null,
            ],
            [
                'main_author_name' => 'Rina Marlina, M.Sc.',
                'main_author_email' => 'rina.marlina@uny.ac.id',
                'main_author_institution' => 'Universitas Negeri Yogyakarta',
                'main_author_phone' => '081234567805',
                'co_author_1_name' => 'Yuni Astuti, M.Sc.',
                'co_author_1_email' => 'yuni.astuti@uny.ac.id',
                'co_author_1_institution' => 'Universitas Negeri Yogyakarta',
                'book_title' => 'Statistika Terapan untuk Penelitian Sosial',
                'book_type' => 'bukuajar',
                'field_of_study' => 'Statistika',
                'book_abstract' => null,
                'target_audience' => null,
                'status' => 'pending',
                'contract_status' => null,
            ],
            [
                'main_author_name' => 'Joko Prasetyo, M.Kom.',
                'main_author_email' => 'joko.prasetyo@uny.ac.id',
                'main_author_institution' => 'Universitas Negeri Yogyakarta',
                'main_author_phone' => '081234567806',
                'co_author_1_name' => 'Andi Kurniawan, M.Kom.',
                'co_author_1_email' => 'andi.kurniawan@uny.ac.id',
                'co_author_1_institution' => 'Universitas Negeri Yogyakarta',
                'book_title' => 'Dasar Pemrograman Python',
                'book_type' => 'bukuajar',
                'field_of_study' => 'Ilmu Komputer',
                'book_abstract' => 'Buku ajar dasar pemrograman Python untuk pemula.',
                'target_audience' => 'Mahasiswa S1',
                'status' => 'rejected',
                'rejection_reason' => 'Judul serupa sudah masuk program hibah periode berjalan.',
                'rejected_at' => now()->subDays(2),
                'contract_status' => null,
            ],
        ];

        if (! is_dir(storage_path('app/public/contracts'))) {
            mkdir(storage_path('app/public/contracts'), 0755, true);
        }

        foreach ($forms as $i => $row) {
            $contractStatus = $row['contract_status'];
            unset($row['contract_status']);

            $form = WillingnessForm::firstOrCreate(
                ['main_author_email' => $row['main_author_email'], 'status' => $row['status']],
                $row
            );

            if ($row['status'] !== 'approved' || ! $contractStatus) {
                continue;
            }

            // Tiru logika approve(): buat User + Author
            $user = User::firstOrCreate(
                ['email' => $form->main_author_email],
                [
                    'name' => $form->main_author_name,
                    'password' => Hash::make('password123'),
                    'role_id' => $penulisRole->id,
                    'status' => 'active',
                ]
            );

            $author = Author::firstOrCreate(
                ['user_id' => $user->id],
                [
                    'institution' => $form->main_author_institution,
                    'field_of_study' => $form->field_of_study,
                ]
            );

            // PDF dummy 1 halaman (valid, bisa di-preview di browser)
            $fileName = 'seed_kontrak_'.($i + 1).'.pdf';
            $this->makeDummyPdf(
                storage_path('app/public/contracts/'.$fileName),
                'Kontrak Hibah Buku - '.$form->book_title.' ('.$form->main_author_name.')'
            );

            $contractData = [
                'file_path' => 'contracts/'.$fileName,
                'original_name' => 'Kontrak_Hibah_'.str($form->main_author_name)->slug('_').'.pdf',
                'status' => $contractStatus,
            ];

            if ($contractStatus === 'contract_validated') {
                $contractData += [
                    'notes' => 'Kontrak divalidasi oleh admin (data seeder portfolio).',
                    'validated_by' => $admin->id,
                    'validated_at' => now()->subDay(),
                    'draft_deadline' => now()->addWeek(),
                ];
            }

            if ($contractStatus === 'contract_rejected') {
                $contractData += [
                    'notes' => 'Tanda tangan tidak terbaca, mohon unggah ulang (data seeder portfolio).',
                    'validated_by' => $admin->id,
                    'validated_at' => now()->subDay(),
                ];
            }

            Contract::updateOrCreate(['author_id' => $author->id], $contractData);
        }

        $this->command->info('DataSeeder: '.WillingnessForm::count().' willingness forms, '.Contract::count().' contracts.');
    }

    /** PDF 1 halaman minimal yang valid (Helvetica, teks ASCII). */
    private function makeDummyPdf(string $path, string $line): void
    {
        $line = str($line)->ascii()->limit(90, '')->toString();
        $content = "BT /F1 14 Tf 56 780 Td (KONTRAK HIBAH BUKU) Tj ET\n"
            ."BT /F1 10 Tf 56 750 Td (Dokumen dummy untuk keperluan screenshot portfolio.) Tj ET\n"
            .'BT /F1 10 Tf 56 730 Td ('.$this->pdfEscape($line).') Tj ET';

        $objects = [
            1 => "<< /Type /Catalog /Pages 2 0 R >>",
            2 => "<< /Type /Pages /Kids [3 0 R] /Count 1 >>",
            3 => "<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Contents 4 0 R /Resources << /Font << /F1 5 0 R >> >> >>",
            4 => "<< /Length ".strlen($content)." >>\nstream\n".$content."\nendstream",
            5 => "<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>",
        ];

        $pdf = "%PDF-1.4\n";
        $offsets = [];
        foreach ($objects as $num => $body) {
            $offsets[$num] = strlen($pdf);
            $pdf .= "{$num} 0 obj\n{$body}\nendobj\n";
        }
        $xrefAt = strlen($pdf);
        $pdf .= 'xref\n0 '.(count($objects) + 1)."\n";
        $pdf .= "0000000000 65535 f \n";
        foreach ($offsets as $off) {
            $pdf .= sprintf("%010d 00000 n \n", $off);
        }
        $pdf .= 'trailer << /Size '.(count($objects) + 1)." /Root 1 0 R >>\n";
        $pdf .= "startxref\n{$xrefAt}\n%%EOF";

        file_put_contents($path, $pdf);
    }

    private function pdfEscape(string $s): string
    {
        return str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $s);
    }
}
