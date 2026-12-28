<?php

namespace Tests\Feature;

use App\Models\Student;
use App\Models\Subject;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class EraporApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_public_health_and_school_settings_endpoints(): void
    {
        $this->getJson('/api/health')
            ->assertOk()
            ->assertJson(['status' => 'ok', 'connected' => true]);

        $this->getJson('/api/school-settings')
            ->assertOk()
            ->assertJsonPath('data.npsn', '10307381')
            ->assertJsonPath('data.nama_sekolah', 'SD Negeri 04 Kajai');
    }

    public function test_login_and_dashboard_summary(): void
    {
        $this->postJson('/api/auth/login', [
            'email' => 'admin@sdn04kajai.sch.id',
            'password' => 'wrong-password',
        ])->assertStatus(401);

        $login = $this->postJson('/api/auth/login', [
            'email' => 'admin@sdn04kajai.sch.id',
            'password' => 'Erapor@2026',
        ])->assertOk();

        $token = $login->json('token');
        $this->assertNotEmpty($token);

        $this->withToken($token)
            ->getJson('/api/dashboard/summary')
            ->assertOk()
            ->assertJsonPath('stats.total_siswa', 216)
            ->assertJsonPath('stats.total_rombel', 6)
            ->assertJsonPath('stats.total_mapel', 9);
    }

    public function test_rbac_enforcement_for_wali_guru_and_admin(): void
    {
        $student = Student::firstOrFail();
        $subject = Subject::where('kode_mapel', 'MTK')->firstOrFail();

        $wali = User::where('role', 'wali')->firstOrFail();
        Sanctum::actingAs($wali);
        $this->postJson('/api/grades', [
            'student_id' => $student->id,
            'subject_id' => $subject->id,
            'formatif' => 90,
            'uts' => 90,
            'uas' => 90,
        ])->assertStatus(403);
        $this->getJson('/api/users')->assertStatus(403);

        $guru = User::where('role', 'guru')->firstOrFail();
        Sanctum::actingAs($guru);
        $this->postJson('/api/grades', [
            'student_id' => $student->id,
            'subject_id' => $subject->id,
            'formatif' => 80,
            'uts' => 90,
            'uas' => 100,
        ])
            ->assertOk()
            ->assertJsonPath('data.nilai_akhir', 91)
            ->assertJsonPath('data.predikat', 'A');
        $this->postJson('/api/students', [
            'nisn' => '9999999999',
            'nama' => 'Siswa Uji Coba',
            'jk' => 'L',
            'classroom_id' => $student->classroom_id,
            'nama_ortu' => 'Orang Tua Uji',
        ])->assertStatus(403);

        $admin = User::where('role', 'admin')->firstOrFail();
        Sanctum::actingAs($admin);
        $this->getJson('/api/users')->assertOk()->assertJsonCount(6, 'data');
        $this->postJson('/api/students', [
            'nisn' => '9999999999',
            'nama' => 'Siswa Uji Coba',
            'jk' => 'L',
            'classroom_id' => $student->classroom_id,
            'nama_ortu' => 'Orang Tua Uji',
        ])->assertStatus(201);
    }

    public function test_rapor_endpoint_returns_complete_payload(): void
    {
        $student = Student::firstOrFail();
        $guru = User::where('role', 'guru')->firstOrFail();
        Sanctum::actingAs($guru);

        $this->getJson("/api/rapor/{$student->id}")
            ->assertOk()
            ->assertJsonPath('school.npsn', '10307381')
            ->assertJsonPath('student.id', $student->id)
            ->assertJsonCount(9, 'grades')
            ->assertJsonPath('summary.jumlah_mapel', 9);
    }
}
