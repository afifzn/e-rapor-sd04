<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
use App\Models\Attendance;
use App\Models\Classroom;
use App\Models\Grade;
use App\Models\SchoolSetting;
use App\Models\Student;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $defaultPassword = Hash::make('Erapor@2026');

        // 1. Users (RBAC: superadmin, admin, guru, wali)
        $users = [
            ['name' => 'Ikhfal Mayendra', 'email' => 'ikhfal.mayendra@sdn04kajai.sch.id', 'nip' => null, 'role' => 'superadmin', 'status' => 'aktif'],
            ['name' => 'Admin Akademik', 'email' => 'admin@sdn04kajai.sch.id', 'nip' => null, 'role' => 'admin', 'status' => 'aktif'],
            ['name' => 'Hendra Saputra, S.Pd', 'email' => 'hendra.saputra@sdn04kajai.sch.id', 'nip' => '19880412 201503 1 004', 'role' => 'guru', 'status' => 'aktif'],
            ['name' => 'Rina Marlina, S.Pd', 'email' => 'rina.marlina@sdn04kajai.sch.id', 'nip' => '19910218 201903 2 008', 'role' => 'guru', 'status' => 'aktif'],
            ['name' => 'Drs. Syafrizal, M.Pd', 'email' => 'kepsek@sdn04kajai.sch.id', 'nip' => '19691105 199412 1 002', 'role' => 'admin', 'status' => 'aktif'],
            ['name' => 'Wali Murid (Contoh)', 'email' => '0151000037', 'nip' => null, 'role' => 'wali', 'status' => 'aktif'],
        ];

        $userMap = [];
        foreach ($users as $u) {
            $userMap[$u['email']] = User::updateOrCreate(
                ['email' => $u['email']],
                [
                    'name' => $u['name'],
                    'nip' => $u['nip'],
                    'role' => $u['role'],
                    'status' => $u['status'],
                    'password' => $defaultPassword,
                ]
            );
        }

        // 2. Academic Years
        $activeYear = AcademicYear::updateOrCreate(
            ['tahun_ajaran' => '2026/2027', 'semester' => 'ganjil'],
            ['is_active' => true]
        );
        AcademicYear::updateOrCreate(
            ['tahun_ajaran' => '2025/2026', 'semester' => 'genap'],
            ['is_active' => false]
        );
        AcademicYear::updateOrCreate(
            ['tahun_ajaran' => '2025/2026', 'semester' => 'ganjil'],
            ['is_active' => false]
        );

        // 3. Classrooms (6 Rombel: Kelas I - VI)
        $classroomDefs = [
            ['nama_kelas' => 'I', 'fase' => 'A', 'kuota' => 30, 'base_year' => '019', 'wali_email' => 'rina.marlina@sdn04kajai.sch.id'],
            ['nama_kelas' => 'II', 'fase' => 'A', 'kuota' => 34, 'base_year' => '018', 'wali_email' => 'rina.marlina@sdn04kajai.sch.id'],
            ['nama_kelas' => 'III', 'fase' => 'B', 'kuota' => 38, 'base_year' => '017', 'wali_email' => 'rina.marlina@sdn04kajai.sch.id'],
            ['nama_kelas' => 'IV', 'fase' => 'B', 'kuota' => 42, 'base_year' => '016', 'wali_email' => 'rina.marlina@sdn04kajai.sch.id'],
            ['nama_kelas' => 'V', 'fase' => 'C', 'kuota' => 32, 'base_year' => '015', 'wali_email' => 'hendra.saputra@sdn04kajai.sch.id'],
            ['nama_kelas' => 'VI', 'fase' => 'C', 'kuota' => 40, 'base_year' => '014', 'wali_email' => 'hendra.saputra@sdn04kajai.sch.id'],
        ];

        $classrooms = [];
        foreach ($classroomDefs as $def) {
            $classrooms[$def['nama_kelas']] = Classroom::updateOrCreate(
                ['nama_kelas' => $def['nama_kelas']],
                [
                    'fase' => $def['fase'],
                    'kuota' => $def['kuota'],
                    'wali_kelas_id' => $userMap[$def['wali_email']]->id ?? null,
                ]
            );
        }

        // 4. Subjects (9 Mata Pelajaran Aktif)
        $subjectDefs = [
            ['kode_mapel' => 'PAI', 'nama_mapel' => 'Pendidikan Agama Islam', 'kkm' => 75],
            ['kode_mapel' => 'BIN', 'nama_mapel' => 'Bahasa Indonesia', 'kkm' => 75],
            ['kode_mapel' => 'MTK', 'nama_mapel' => 'Matematika', 'kkm' => 70],
            ['kode_mapel' => 'IPAS', 'nama_mapel' => 'IPAS', 'kkm' => 75],
            ['kode_mapel' => 'PPKN', 'nama_mapel' => 'PPKn', 'kkm' => 75],
            ['kode_mapel' => 'PJOK', 'nama_mapel' => 'PJOK', 'kkm' => 78],
            ['kode_mapel' => 'SBDP', 'nama_mapel' => 'Seni Budaya', 'kkm' => 75],
            ['kode_mapel' => 'BING', 'nama_mapel' => 'Bahasa Inggris', 'kkm' => 70],
            ['kode_mapel' => 'MLK', 'nama_mapel' => 'Muatan Lokal Keminangkabauan', 'kkm' => 75],
        ];

        $subjects = [];
        foreach ($subjectDefs as $s) {
            $subjects[] = Subject::updateOrCreate(
                ['kode_mapel' => $s['kode_mapel']],
                ['nama_mapel' => $s['nama_mapel'], 'kkm' => $s['kkm']]
            );
        }

        // 5. Students (216 nama unik, persis mengikuti generator frontend)
        $firstNames = [
            'Aditya', 'Ahmad', 'Aisyah', 'Akbar', 'Alif', 'Amira', 'Andika', 'Anisa',
            'Arif', 'Aulia', 'Ayu', 'Azka', 'Bima', 'Bintang', 'Cahya', 'Citra',
            'Daffa', 'Dina', 'Dwi', 'Eka', 'Fadli', 'Fajar', 'Farah', 'Fathir',
            'Fikri', 'Fitri', 'Galang', 'Gita', 'Hafiz', 'Hana', 'Ilham', 'Indah',
            'Intan', 'Iqbal', 'Jihan', 'Kamil', 'Kayla', 'Keisha', 'Laila', 'Luthfi',
        ];
        $lastNames = [
            'Pratama', 'Saputra', 'Putri', 'Rahma', 'Hidayat', 'Kusuma', 'Permata',
            'Wijaya', 'Setiawan', 'Ramadhan', 'Azhari', 'Mulyadi', 'Kurniawan', 'Nugroho',
            'Sari', 'Azzahra', 'Fauzan', 'Hakim', 'Lestari', 'Maulana', 'Santoso',
        ];

        $usedNames = [];
        $idCounter = 1;
        $comboIdx = 0;
        $students = [];

        foreach ($classroomDefs as $q) {
            $added = 0;
            while ($added < $q['kuota']) {
                $fname = $firstNames[$comboIdx % count($firstNames)];
                $lname = $lastNames[intdiv($comboIdx, count($firstNames)) % count($lastNames)];
                $fullName = "{$fname} {$lname}";
                $comboIdx++;
                if (isset($usedNames[$fullName])) {
                    continue;
                }
                $usedNames[$fullName] = true;

                $nisn = $q['base_year'].substr((string) (1000000 + $idCounter * 37), -7);
                $jk = ($idCounter % 2 === 0) ? 'P' : 'L';
                $status = ($idCounter % 9 === 0) ? 'Proses Input' : 'Siap Cetak';

                $students[] = Student::updateOrCreate(
                    ['nisn' => $nisn],
                    [
                        'nama' => $fullName,
                        'jk' => $jk,
                        'classroom_id' => $classrooms[$q['nama_kelas']]->id,
                        'nama_ortu' => "Bpk./Ibu {$lname}",
                        'status_rapor' => $status,
                    ]
                );

                $idCounter++;
                $added++;
            }
        }

        // 6. Grades & Attendances for active academic year (batch upsert)
        $now = now();
        $gradeRows = [];
        $attendanceRows = [];

        foreach ($students as $student) {
            foreach ($subjects as $subject) {
                $base = 74 + (($student->id * 7 + strlen($subject->nama_mapel) * 3) % 21);
                $formatif = min(100, $base);
                $uts = min(100, $base + 2);
                $uas = min(100, $base + 1);
                $calc = Grade::calculateResult($formatif, $uts, $uas, $subject->nama_mapel);

                $gradeRows[] = [
                    'student_id' => $student->id,
                    'subject_id' => $subject->id,
                    'academic_year_id' => $activeYear->id,
                    'formatif' => $formatif,
                    'uts' => $uts,
                    'uas' => $uas,
                    'nilai_akhir' => $calc['nilai_akhir'],
                    'predikat' => $calc['predikat'],
                    'deskripsi' => $calc['deskripsi'],
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }

            $attendanceRows[] = [
                'student_id' => $student->id,
                'academic_year_id' => $activeYear->id,
                'sakit' => $student->id % 3,
                'izin' => ($student->id + 1) % 2,
                'alpha' => $student->id % 15 === 0 ? 1 : 0,
                'catatan_wali' => 'Pertahankan semangat belajar, kedisiplinan, dan akhlak mulia di semester berikutnya.',
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        foreach (array_chunk($gradeRows, 500) as $chunk) {
            Grade::upsert(
                $chunk,
                ['student_id', 'subject_id', 'academic_year_id'],
                ['formatif', 'uts', 'uas', 'nilai_akhir', 'predikat', 'deskripsi', 'updated_at']
            );
        }

        Attendance::upsert(
            $attendanceRows,
            ['student_id', 'academic_year_id'],
            ['sakit', 'izin', 'alpha', 'catatan_wali', 'updated_at']
        );

        // 7. School Settings
        SchoolSetting::updateOrCreate(
            ['npsn' => '10307381'],
            [
                'pemda' => 'Pemerintah Kota Pariaman',
                'dinas' => 'Dinas Pendidikan, Pemuda dan Olahraga',
                'nama_sekolah' => 'SD Negeri 04 Kajai',
                'alamat' => 'Jl. Kajai Raya, Kec. Pariaman Timur, Kota Pariaman, Sumatera Barat',
                'kodepos' => '25532',
                'kepsek' => 'Drs. Syafrizal, M.Pd',
                'nip_kepsek' => '19691105 199412 1 002',
                'tempat_rapor' => 'Pariaman Timur',
                'tanggal_rapor' => '19 Desember 2026',
            ]
        );
    }
}
