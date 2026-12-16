<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MahasiswaController extends Controller
{
    public function index(): View
    {
        $data = Mahasiswa::query()->get();

        return view('mahasiswa', ['data' => $data]);
    }

    public function create(): View
    {
        return view('mahasiswa-create');
    }

    public function getMahasiswa(int $id): View
    {
        $data = Mahasiswa::query()->findOrFail($id);

        return view('tampilmahasiswa', compact('data'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->validationRules());

        Mahasiswa::query()->create($validated);

        return redirect()
            ->route('datamhs')
            ->with('status', 'Data mahasiswa berhasil ditambahkan.');
    }

    public function edit(Mahasiswa $mahasiswa): View
    {
        return view('mahasiswa-edit', ['mahasiswa' => $mahasiswa]);
    }

    public function update(Request $request, Mahasiswa $mahasiswa): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'nim' => [
                'required',
                'integer',
                'min:1',
                Rule::unique('mahasiswas', 'nim')->ignore($mahasiswa->getKey()),
            ],
            'prodi' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('mahasiswas', 'email')->ignore($mahasiswa->getKey()),
            ],
            'nohp' => [
                'required',
                'string',
                'regex:/^[0-9]+$/',
                'max:20',
                Rule::unique('mahasiswas', 'nohp')->ignore($mahasiswa->getKey()),
            ],
            'foto' => ['required', 'string', 'max:255'],
        ]);

        $mahasiswa->update($validated);

        return redirect()
            ->route('datamhs')
            ->with('status', 'Data mahasiswa berhasil diperbarui.');
    }

    public function destroy(Mahasiswa $mahasiswa): RedirectResponse
    {
        $mahasiswa->delete();

        return redirect()
            ->route('datamhs')
            ->with('status', 'Data berhasil dihapus.');
    }

    private function validationRules(?Mahasiswa $mahasiswa = null): array
    {
        $nimUnique = Rule::unique('mahasiswas', 'nim');
        $emailUnique = Rule::unique('mahasiswas', 'email');
        $nohpUnique = Rule::unique('mahasiswas', 'nohp');

        if ($mahasiswa !== null) {
            $nimUnique->ignore($mahasiswa->getKey());
            $emailUnique->ignore($mahasiswa->getKey());
            $nohpUnique->ignore($mahasiswa->getKey());
        }

        return [
            'name' => ['required', 'string', 'max:255'],
            'nim' => ['required', 'integer', 'min:1', $nimUnique],
            'prodi' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', $emailUnique],
            'nohp' => ['required', 'string', 'regex:/^[0-9]+$/', 'max:20', $nohpUnique],
            'foto' => ['required', 'string', 'max:255'],
        ];
    }
}
