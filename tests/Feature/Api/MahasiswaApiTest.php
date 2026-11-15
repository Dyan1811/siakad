<?php
/**
 * NAME: Rian Firmansyah
 * NIM: 3202416045
 * DATE: 13/11/2026
 */
namespace Tests\Feature\Api;

use App\Models\Mahasiswa;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class MahasiswaApiTest extends TestCase
{
    use RefreshDatabase;

    /**Pengaman: RefreshDatabase mengosongkan seluruh tabel. */
    public function setUp(): void
    {
        if (($_ENV['DB_DATABASE'] ?? getenv('DB_DATABASE')) !== 'siakad_test') {
            $this->markTestSkipped(
                'DB_DATABASE bukan siakad_test; periksa phpunit.xml.'
            );
        }

        parent::setUp();
    }

    private function loginSebagai(string $role): User 
    {
        $user = User::factory()->create(['role' => $role]);
        Sanctum::actingAs($user);

        return $user;
    }

    public function test_tamu_ditolak_dengan_401(): void 
    {
        $this->getJson('/api/v1/mahasiswa')->assertUnauthorized();
    }

    public function test_pengguna_login_melihat_daftar_berpaginasi(): void 
    {
        Mahasiswa::factory()->count(15)->create();
        $this->loginSebagai('mahasiswa');

        $this->getJson('/api/v1/mahasiswa?per_page=5')
            ->assertOk()
            ->assertJsonCount(5, 'data')
            ->assertJsonPath('meta.total', 15)
            ->assertJsonStructure([
                'data' => [['id', 'nim', 'nama', 'gender', 'email', 'angkatan', 'prodi']],
                'links',
                'meta',
            ]);
    }

    public function test_admin_dapat_menambah_mahasiswa(): void 
    {
        $this->loginSebagai('admin');

        $this->postJson('/api/v1/mahasiswa', [
            'nim' => '3202416045',
            'nama' => 'Rian Firmansyah',
            'jenis_kelamin' => 'L',
            'email' => 'fryan@siakad.test',
            'angkatan' => '2024',
            'program_studi' => 'D3 Teknik Informatika',
        ])
            ->assertCreated()
            ->assertHeader('Location')
            ->assertJsonPath('data.nim', '3202416045');

        $this->assertDatabaseHas('mahasiswa', ['email' => 'fryan@siakad.test']);
    }

    public function test_validasi_gagal_menjawab_422(): void 
    {
        $this->loginSebagai('admin');

        $this->postJson('/api/v1/mahasiswa', ['email' => 'bukan-email'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['nim', 'nama', 'jenis_kelamin', 'email', 'angkatan', 'program_studi']);
    }

    public function test_non_admin_tidak_dapat_menghapus(): void 
    {
        $mahasiswa = Mahasiswa::factory()->create();
        $this->loginSebagai('mahasiswa');

        $this->deleteJson("/api/v1/mahasiswa/{$mahasiswa->id}")->assertForbidden();
        $this->assertDatabaseHas('mahasiswa', ['id' => $mahasiswa->id]);
    }
}
