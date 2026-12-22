<?php

namespace Tests\Feature;

use App\Models\Kelas;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ManagementTest extends TestCase
{
    use RefreshDatabase;

    /** @return array{0: User, 1: Kelas, 2: User} */
    private function setupKelas(): array
    {
        $dosen = User::create(['name' => 'Dosen', 'email' => 'dosen@test.id', 'password' => Hash::make('password123')]);
        $dosen->forceFill(['role' => 'dosen'])->save();

        $kelas = Kelas::create([
            'dosen_id' => $dosen->id, 'name' => '5.2', 'subject' => 'Web', 'class_code' => 'KLSABC123',
        ]);

        $mhs = User::create([
            'name' => 'Mahasiswa', 'npm' => '24105111099',
            'password' => Hash::make('password123'), 'kelas_id' => $kelas->id,
        ]);
        $mhs->forceFill(['role' => 'mahasiswa'])->save();

        return [$dosen->fresh(), $kelas, $mhs->fresh()];
    }

    public function test_dosen_mengubah_nama_dan_mata_kuliah_tanpa_mengubah_kode_kelas(): void
    {
        [$dosen, $kelas] = $this->setupKelas();
        $code = $kelas->class_code;

        $this->actingAs($dosen)->put(route('dosen.kelas.update', $kelas), [
            'name' => '5.3', 'subject' => 'Rekayasa Perangkat Lunak',
        ])->assertRedirect(route('dosen.kelas.show', $kelas));

        $kelas->refresh();
        $this->assertSame('5.3', $kelas->name);
        $this->assertSame('Rekayasa Perangkat Lunak', $kelas->subject);
        $this->assertSame($code, $kelas->class_code);
    }

    public function test_dosen_tidak_dapat_mengubah_menghapus_atau_memublikasikan_kelas_dosen_lain(): void
    {
        [, $kelas] = $this->setupKelas();

        $other = User::create(['name' => 'Dosen Lain', 'email' => 'lain@test.id', 'password' => Hash::make('password123')]);
        $other->forceFill(['role' => 'dosen'])->save();

        $this->actingAs($other)->put(route('dosen.kelas.update', $kelas), [
            'name' => 'Ambil Alih', 'subject' => 'X',
        ])->assertForbidden();
        $this->actingAs($other)->delete(route('dosen.kelas.destroy', $kelas))->assertForbidden();
        $this->actingAs($other)->post(route('dosen.kelas.publish', $kelas))->assertForbidden();
        $this->assertDatabaseHas('kelas', ['id' => $kelas->id, 'name' => '5.2']);
    }

    public function test_dosen_menghapus_kelas_miliknya(): void
    {
        [$dosen, $kelas] = $this->setupKelas();

        $this->actingAs($dosen)
            ->delete(route('dosen.kelas.destroy', $kelas))
            ->assertRedirect(route('dosen.dashboard'));

        $this->assertDatabaseMissing('kelas', ['id' => $kelas->id]);
    }

    public function test_validasi_form_kelas_wajib_nama_dan_mata_kuliah(): void
    {
        [$dosen] = $this->setupKelas();

        $this->actingAs($dosen)
            ->post(route('dosen.kelas.store'), ['name' => '', 'subject' => ''])
            ->assertSessionHasErrors(['name', 'subject']);
    }

    public function test_reset_password_mahasiswa_menghasilkan_password_acak_dan_wajib_ganti(): void
    {
        [$dosen, , $mhs] = $this->setupKelas();
        $oldHash = $mhs->password;

        $this->actingAs($dosen)
            ->post(route('dosen.akun.reset', $mhs), ['npm' => $mhs->npm])
            ->assertRedirect();

        $mhs->refresh();
        $this->assertTrue($mhs->must_change_password);
        $this->assertNotSame($oldHash, $mhs->password);
        $this->assertDatabaseHas('audit_logs', ['action' => 'account.password_reset', 'auditable_id' => $mhs->id]);
    }

    public function test_dosen_tidak_dapat_mereset_atau_menghapus_mahasiswa_kelas_lain(): void
    {
        [$dosen, , $mhs] = $this->setupKelas();
        $kelasLain = Kelas::create([
            'dosen_id' => $dosen->id, 'name' => '5.3', 'subject' => 'Web', 'class_code' => 'KLSXYZ123',
        ]);
        $mhsLain = User::create([
            'name' => 'Mahasiswa Lain', 'npm' => '24105111098',
            'password' => Hash::make('password123'), 'kelas_id' => $kelasLain->id,
        ]);
        $mhsLain->forceFill(['role' => 'mahasiswa'])->save();

        $other = User::create(['name' => 'Dosen Lain', 'email' => 'lain@test.id', 'password' => Hash::make('password123')]);
        $other->forceFill(['role' => 'dosen'])->save();

        $this->actingAs($other)->post(route('dosen.akun.reset', $mhsLain), ['npm' => $mhsLain->npm])->assertForbidden();
        $this->actingAs($other)->delete(route('dosen.akun.destroy', $mhsLain))->assertForbidden();
        $this->assertDatabaseHas('users', ['id' => $mhsLain->id]);
        $this->assertNotNull($mhs);
    }

    public function test_dosen_tidak_dapat_menghapus_akun_dosen_lain(): void
    {
        [$dosen] = $this->setupKelas();
        $other = User::create(['name' => 'Dosen Lain', 'email' => 'lain@test.id', 'password' => Hash::make('password123')]);
        $other->forceFill(['role' => 'dosen'])->save();

        $this->actingAs($dosen)->delete(route('dosen.akun.destroy', $other))->assertForbidden();
        $this->assertDatabaseHas('users', ['id' => $other->id]);
    }

    public function test_dosen_menghapus_akun_mahasiswa_di_kelasnya_dan_mencatat_audit(): void
    {
        [$dosen, , $mhs] = $this->setupKelas();

        $this->actingAs($dosen)
            ->delete(route('dosen.akun.destroy', $mhs))
            ->assertRedirect();

        $this->assertDatabaseMissing('users', ['id' => $mhs->id]);
        $this->assertDatabaseHas('audit_logs', [
            'actor_id' => $dosen->id,
            'action' => 'account.deleted',
            'auditable_id' => $mhs->id,
        ]);
    }

    public function test_akun_dosen_hanya_dapat_dibuat_lewat_perintah_artisan(): void
    {
        $this->artisan('app:make-dosen', [
            'email' => 'dosenbaru@test.id',
            'name' => 'Dosen Baru',
            '--password' => 'password123',
        ])->assertSuccessful();

        $this->assertDatabaseHas('users', [
            'email' => 'dosenbaru@test.id',
            'name' => 'Dosen Baru',
            'role' => 'dosen',
        ]);
    }
}
