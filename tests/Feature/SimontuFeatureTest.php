<?php

namespace Tests\Feature;

use App\Models\{Satker, Task, User};
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SimontuFeatureTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_register_requires_admin_activation_before_login(): void
    {
        $satker = Satker::where('kode_satker', 'UPT IJK')->first();

        $res = $this->post('/register', [
            'tipe_akun'             => 'Staff',
            'nama'                  => 'Budi Santoso',
            'uname'                 => 'budi',
            'email'                 => 'budi@unsada.ac.id',
            'jabatan'               => 'Teknisi Jaringan',
            'satker_id'             => $satker->id,
            'password'              => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ]);

        $res->assertRedirect('/login');
        $this->assertDatabaseHas('users', ['uname' => 'budi', 'status' => 'Nonaktif']);

        $this->post('/login', ['uname' => 'budi', 'password' => 'rahasia123'])
            ->assertSessionHasErrors('uname');

        $admin = User::where('uname', 'admin')->first();
        $budi  = User::where('uname', 'budi')->first();
        $this->actingAs($admin)->put("/management/users/{$budi->id}", [
            'uname'   => 'budi',
            'nama'    => 'Budi Santoso',
            'jabatan' => 'Teknisi Jaringan',
            'email'   => 'budi@unsada.ac.id',
            'status'  => 'Aktif',
        ])->assertRedirect('/management/users');

        $this->post('/login', ['uname' => 'budi', 'password' => 'rahasia123'])
            ->assertRedirect('/dashboard');
    }

    public function test_pelapor_report_notifies_admin_can_forward_cross_unit_and_assign_staff(): void
    {
        $pelapor  = User::where('uname', 'mitra01')->first();
        $admin    = User::where('uname', 'admin')->first();
        $kepalaFt = User::where('uname', 'kepala_ft')->first();
        $staffFt  = User::where('uname', 'staff_ft')->first();
        $sIjk     = Satker::where('kode_satker', 'UPT IJK')->first();
        $sFt      = Satker::where('kode_satker', 'FT')->first();

        $this->actingAs($pelapor)->post('/pelapor', [
            'target_satker_id' => $sIjk->id,
            'jenis'            => 'Complain',
            'judul'            => 'Proyektor Lab FT mati',
            'lokasi'           => 'Lab TI Lt. 2',
            'instansi_pelapor' => 'PT Mitra Teknologi Nusantara',
            'catatan'          => 'Perlu pengecekan unit proyektor sebelum kuliah tamu.',
        ])->assertRedirect('/pelapor');

        $task = Task::where('judul', 'Proyektor Lab FT mati')->firstOrFail();
        $this->assertEquals('Menunggu Penugasan', $task->status);

        $this->actingAs($admin)->patch("/tasks/{$task->id}/assign", [
            'target_satker_id' => $sFt->id,
            'pic_user_id'      => null,
            'prioritas'        => 'Tinggi',
        ])->assertRedirect('/tasks');

        $this->assertEquals($sFt->id, $task->fresh()->target_satker_id);

        $this->actingAs($kepalaFt)->patch("/tasks/{$task->id}/assign", [
            'target_satker_id' => $sFt->id,
            'pic_user_id'      => $staffFt->id,
            'deadline'         => now()->addDays(2)->toDateString(),
            'prioritas'        => 'Tinggi',
        ])->assertRedirect('/tasks');

        $this->assertEquals($staffFt->id, $task->fresh()->pic_user_id);

        $this->actingAs($staffFt)->patch("/tasks/{$task->id}/progres", [
            'checklist_submitted' => 1,
            'steps'               => [1, 2, 3, 4],
        ])->assertRedirect('/tasks');

        $this->assertEquals(100, $task->fresh()->progres);
        $this->assertEquals('Selesai', $task->fresh()->status);
    }

    public function test_role_middleware_blocks_staff_from_management_and_foreign_task(): void
    {
        $staff = User::where('uname', 'edhy')->first();
        $other = User::where('uname', 'elmina')->first();

        $this->actingAs($staff)->get('/management/users')->assertStatus(403);
        $this->actingAs($staff)->post('/tasks', [])->assertStatus(403);

        $foreignTask = Task::create([
            'tanggal'     => now()->toDateString(),
            'jenis'       => 'Complain',
            'judul'       => 'Perbaikan Switch Lab',
            'lokasi'      => 'Lab TI',
            'pic_user_id' => $other->id,
            'deadline'    => now()->addDays(2)->toDateString(),
            'prioritas'   => 'Tinggi',
            'progres'     => 0,
            'status'      => 'Pending',
        ]);

        $this->actingAs($staff)
            ->patch("/tasks/{$foreignTask->id}/progres", ['checklist_submitted' => 1, 'steps' => [1, 2]])
            ->assertStatus(403);
    }

    public function test_overdue_tasks_sync_automatically_and_delete_protection_works(): void
    {
        $admin = User::where('uname', 'admin')->first();
        $staff = User::where('uname', 'edhy')->first();

        $task = Task::create([
            'tanggal'     => now()->subDays(5)->toDateString(),
            'jenis'       => 'Pemeliharaan Rutin',
            'judul'       => 'Audit Server Kampus',
            'lokasi'      => 'Ruang Server',
            'pic_user_id' => $staff->id,
            'deadline'    => now()->subDay()->toDateString(),
            'prioritas'   => 'Tinggi',
            'progres'     => 25,
            'status'      => 'In Progress',
        ]);

        $this->actingAs($admin)->get('/tasks')->assertOk();
        $this->assertEquals('Terlambat', $task->fresh()->status);

        $this->actingAs($admin)
            ->delete("/management/users/{$staff->id}")
            ->assertSessionHas('error');
        $this->assertDatabaseHas('users', ['id' => $staff->id]);
    }
}