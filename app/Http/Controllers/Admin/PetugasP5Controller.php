<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PetugasP5;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PetugasP5Controller extends Controller
{
    public function index(): View
    {
        return view('admin.petugas-p5.index', [
            'petugas' => PetugasP5::query()->orderBy('nama')->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('admin.petugas-p5.form', [
            'petugasP5' => new PetugasP5,
            'action' => route('admin.petugas-p5.store'),
            'method' => 'POST',
            'title' => 'Tambah Petugas P5',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        PetugasP5::create($request->validate($this->rules()));

        return redirect()->route('admin.petugas-p5.index')
            ->with('success', 'Data petugas P5 berhasil ditambahkan.');
    }

    public function edit(PetugasP5 $petugasP5): View
    {
        return view('admin.petugas-p5.form', [
            'petugasP5' => $petugasP5,
            'action' => route('admin.petugas-p5.update', $petugasP5),
            'method' => 'PUT',
            'title' => 'Edit Petugas P5',
        ]);
    }

    public function update(Request $request, PetugasP5 $petugasP5): RedirectResponse
    {
        $petugasP5->update($request->validate($this->rules($petugasP5)));

        return redirect()->route('admin.petugas-p5.index')
            ->with('success', 'Data petugas P5 berhasil diperbarui.');
    }

    public function destroy(PetugasP5 $petugasP5): RedirectResponse
    {
        $petugasP5->delete();

        return redirect()->route('admin.petugas-p5.index')
            ->with('success', 'Data petugas P5 berhasil dihapus.');
    }

    private function rules(?PetugasP5 $petugasP5 = null): array
    {
        $nisRule = Rule::unique('petugas_p5', 'nis');

        if ($petugasP5 !== null) {
            $nisRule->ignore($petugasP5);
        }

        return [
            'nama' => ['required', 'string', 'max:255'],
            'nis' => [
                'required',
                'string',
                'max:30',
                $nisRule,
            ],
            'rayon' => ['required', 'string', 'max:100'],
            'rombel' => ['required', 'string', 'max:100'],
        ];
    }
}
