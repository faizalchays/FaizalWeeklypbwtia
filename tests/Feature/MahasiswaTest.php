<?php

namespace Tests\Feature;

use App\Models\Mahasiswa;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MahasiswaTest extends TestCase
{
    use RefreshDatabase;

    public function test_mahasiswa_page_is_reachable(): void
    {
        $this->get('/datamahasiswa')
            ->assertOk()
            ->assertSee('PBW TIA | Backend')
            ->assertSee('<title>PBW TIA | Backend</title>', false)
            ->assertSee('DATA MAHASISWA')
            ->assertSee('Data Mahasiswa')
            ->assertSee('id="offcanvasNavbar"', false)
            ->assertSee(route('datamhs'), false)
            ->assertSee('Tambah Data')
            ->assertSee(route('datamhs.create'), false);
    }

    public function test_create_page_displays_mahasiswa_form(): void
    {
        $this->get(route('datamhs.create'))
            ->assertOk()
            ->assertSee('Tambah Data Mahasiswa')
            ->assertSee(route('datamhs.store'), false);
    }

    public function test_valid_store_creates_mahasiswa_and_returns_to_table(): void
    {
        $data = [
            'name' => 'Siti Aminah',
            'nim' => 10000003,
            'prodi' => 'Teknologi Informasi',
            'email' => 'siti@example.test',
            'nohp' => 70000000003,
            'foto' => 'siti.jpg',
        ];

        $this->post(route('datamhs.store'), $data)
            ->assertRedirect(route('datamhs'))
            ->assertSessionHas('status', 'Data mahasiswa berhasil ditambahkan.');

        $this->assertDatabaseHas('mahasiswas', $data);
    }

    public function test_store_rejects_email_used_by_another_mahasiswa(): void
    {
        $mahasiswa = $this->createMahasiswa();

        $this->from(route('datamhs.create'))
            ->post(route('datamhs.store'), [
                'name' => 'Budi Pratama',
                'nim' => 10000002,
                'prodi' => 'Teknologi Informasi',
                'email' => $mahasiswa->email,
                'nohp' => 70000000002,
                'foto' => 'budi.jpg',
            ])
            ->assertSessionHasErrors('email');

        $this->assertDatabaseCount('mahasiswas', 1);
    }

    public function test_edit_page_shows_existing_mahasiswa_values(): void
    {
        $mahasiswa = $this->createMahasiswa();

        $this->get(route('datamhs.edit', $mahasiswa))
            ->assertOk()
            ->assertSee('Edit Data Mahasiswa')
            ->assertSee('value="Ayu Pratama"', false)
            ->assertSee('value="ayu@example.test"', false)
            ->assertSee(route('datamhs.update', $mahasiswa), false);
    }

    public function test_valid_update_saves_mahasiswa_and_returns_to_table(): void
    {
        $mahasiswa = $this->createMahasiswa();
        $updatedData = [
            'name' => 'Ayu Updated',
            'nim' => 10000001,
            'prodi' => 'Sistem Informasi',
            'email' => 'ayu@example.test',
            'nohp' => 70000000001,
            'foto' => 'ayu-updated.jpg',
        ];

        $this->put(route('datamhs.update', $mahasiswa), $updatedData)
            ->assertRedirect(route('datamhs'))
            ->assertSessionHas('status', 'Data mahasiswa berhasil diperbarui.');

        $this->assertDatabaseHas('mahasiswas', [
            'id' => $mahasiswa->id,
            'name' => 'Ayu Updated',
            'prodi' => 'Sistem Informasi',
            'foto' => 'ayu-updated.jpg',
        ]);
    }

    public function test_update_rejects_email_used_by_another_mahasiswa(): void
    {
        $mahasiswa = $this->createMahasiswa();
        $anotherMahasiswa = $this->createMahasiswa([
            'name' => 'Budi Pratama',
            'nim' => 10000002,
            'email' => 'budi@example.test',
            'nohp' => 70000000002,
        ]);

        $this->put(route('datamhs.update', $anotherMahasiswa), [
            'name' => $anotherMahasiswa->name,
            'nim' => $anotherMahasiswa->nim,
            'prodi' => $anotherMahasiswa->prodi,
            'email' => $mahasiswa->email,
            'nohp' => $anotherMahasiswa->nohp,
            'foto' => $anotherMahasiswa->foto,
        ])->assertSessionHasErrors('email');

        $this->assertDatabaseHas('mahasiswas', [
            'id' => $anotherMahasiswa->id,
            'email' => 'budi@example.test',
        ]);
    }

    public function test_delete_removes_mahasiswa_and_returns_to_table(): void
    {
        $mahasiswa = $this->createMahasiswa();

        $this->delete(route('datamhs.destroy', $mahasiswa))
            ->assertRedirect(route('datamhs'))
            ->assertSessionHas('status', 'Data mahasiswa berhasil dihapus.');

        $this->assertDatabaseMissing('mahasiswas', [
            'id' => $mahasiswa->id,
        ]);
    }

    /**
     * @param  array<string, int|string>  $overrides
     */
    private function createMahasiswa(array $overrides = []): Mahasiswa
    {
        return Mahasiswa::query()->create(array_merge([
            'name' => 'Ayu Pratama',
            'nim' => 10000001,
            'prodi' => 'Teknologi Informasi',
            'email' => 'ayu@example.test',
            'nohp' => 70000000001,
            'foto' => 'ayu.jpg',
        ], $overrides));
    }
}
