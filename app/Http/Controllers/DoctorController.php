<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class DoctorController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));

        $doctors = Doctor::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('specialization', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('doctors.index', compact('doctors', 'search'));
    }

    public function create(): View
    {
        return view('doctors.create');
    }

    public function store(Request $request): RedirectResponse
    {
        Doctor::create($this->validatedData($request));

        return redirect()
            ->route('doctors.index')
            ->with('status', 'Data dokter berhasil ditambahkan.');
    }

    public function edit(Doctor $doctor): View
    {
        return view('doctors.edit', compact('doctor'));
    }

    public function update(Request $request, Doctor $doctor): RedirectResponse
    {
        $doctor->update($this->validatedData($request));

        return redirect()
            ->route('doctors.index')
            ->with('status', 'Data dokter berhasil diperbarui.');
    }

    public function destroy(Doctor $doctor): RedirectResponse
    {
        $doctor->delete();

        return redirect()
            ->route('doctors.index')
            ->with('status', 'Data dokter berhasil dihapus.');
    }

    /**
     * @return array{name: string, specialization: string}
     */
    private function validatedData(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'specialization' => ['required', 'string', 'max:100'],
        ], [
            'name.required' => 'Nama dokter wajib diisi.',
            'name.max' => 'Nama dokter maksimal 100 karakter.',
            'specialization.required' => 'Spesialisasi wajib diisi.',
            'specialization.max' => 'Spesialisasi maksimal 100 karakter.',
        ]);
    }
}
