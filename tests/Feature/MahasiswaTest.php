<?php

namespace Tests\Feature;

use App\Models\Mahasiswa;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MahasiswaTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create(['role' => 'admin']));
    }

    public function test_mahasiswa_page_is_reachable(): void
    {
        $this->get(route('datamhs'))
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

    public function test_mahasiswa_table_uses_id_for_edit_and_delete_actions(): void
    {
        $mahasiswa = $this->createMahasiswa();

        $this->get(route('datamhs'))
            ->assertOk()
            ->assertSee(route('datamhs.edit', $mahasiswa), false)
            ->assertSee('action="'.route('datamhs.destroy', $mahasiswa->id).'"', false)
            ->assertSee('name="_method" value="DELETE"', false)
            ->assertSee("return confirm('Apakah Anda sudah yakin?')", false);
    }

    public function test_tampil_data_page_displays_mahasiswa_details(): void
    {
        $mahasiswa = $this->createMahasiswa();

        $this->get(route('tampildata', $mahasiswa->id))
            ->assertOk()
            ->assertSee('Detail Data Mahasiswa')
            ->assertSee('Ayu Pratama')
            ->assertSee('10000001')
            ->assertSee('ayu@example.test')
            ->assertSee('70000000001')
            ->assertSee('ayu.jpg');
    }

    public function test_tampil_data_page_returns_not_found_for_unknown_id(): void
    {
        $this->get(route('tampildata', 999999))
            ->assertNotFound();
    }

    public function test_valid_store_creates_mahasiswa_and_returns_to_table(): void
    {
        $data = [
            'name' => 'Siti Aminah',
            'nim' => 10000003,
            'prodi' => 'Teknologi Informasi',
            'email' => 'siti@example.test',
            'nohp' => '70000000003',
            'foto' => 'siti.jpg',
        ];

        $this->post(route('datamhs.store'), $data)
            ->assertRedirect(route('datamhs'))
            ->assertSessionHas('status', 'Data mahasiswa berhasil ditambahkan.');

        $this->assertDatabaseHas('mahasiswas', $data);
    }

    public function test_store_preserves_leading_zero_in_phone_number(): void
    {
        $data = [
            'name' => 'Siti Aminah',
            'nim' => 10000003,
            'prodi' => 'Teknologi Informasi',
            'email' => 'siti@example.test',
            'nohp' => '083157423336',
            'foto' => 'siti.jpg',
        ];

        $this->post(route('datamhs.store'), $data)
            ->assertRedirect(route('datamhs'));

        $this->assertDatabaseHas('mahasiswas', [
            'email' => 'siti@example.test',
            'nohp' => '083157423336',
        ]);
    }

    public function test_store_rejects_non_numeric_phone_number(): void
    {
        $this->post(route('datamhs.store'), [
            'name' => 'Budi Pratama',
            'nim' => 10000004,
            'prodi' => 'Teknologi Informasi',
            'email' => 'budi@example.test',
            'nohp' => '08nomor',
            'foto' => 'budi.jpg',
        ])->assertSessionHasErrors('nohp');

        $this->assertDatabaseCount('mahasiswas', 0);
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
                'nohp' => '70000000002',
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
            'nohp' => '083157423336',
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
            'nohp' => '083157423336',
        ]);
    }

    public function test_update_rejects_email_used_by_another_mahasiswa(): void
    {
        $mahasiswa = $this->createMahasiswa();
        $anotherMahasiswa = $this->createMahasiswa([
            'name' => 'Budi Pratama',
            'nim' => 10000002,
            'email' => 'budi@example.test',
            'nohp' => '70000000002',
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

        $this->delete(route('datamhs.destroy', $mahasiswa->id))
            ->assertRedirect(route('datamhs'))
            ->assertSessionHas('status', 'Data berhasil dihapus.');

        $this->assertDatabaseMissing('mahasiswas', [
            'id' => $mahasiswa->id,
        ]);
    }

    public function test_get_request_does_not_delete_mahasiswa(): void
    {
        $mahasiswa = $this->createMahasiswa();

        $this->get(route('datamhs.destroy', $mahasiswa->id))
            ->assertMethodNotAllowed();

        $this->assertModelExists($mahasiswa);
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
            'nohp' => '70000000001',
            'foto' => 'ayu.jpg',
        ], $overrides));
    }
}
