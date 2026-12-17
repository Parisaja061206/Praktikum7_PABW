<?php

namespace App\Http\Controllers;

use App\Models\Usulan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class UsulanController extends Controller
{
    public function index()
    {
        $usulans = Usulan::with('user')->latest()->paginate(6);
        return view('usulans.index', compact('usulans'));
    }

    public function create()
    {
        return view('usulans.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul_usulan'    => 'required|string|max:255',
            'kategori'        => 'required|string|max:100',
            'deskripsi'       => 'required|string',
            'lokasi_proyek'   => 'required|string|max:255',
            'lampiran_berkas' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $path = $request->hasFile('lampiran_berkas')
            ? $request->file('lampiran_berkas')->store('usulan_warga', 'public')
            : null;

        Usulan::create(array_merge($validated, [
            'user_id'         => Auth::id(),
            'lampiran_berkas' => $path,
            'status'          => 'Diajukan',
        ]));

        return redirect()->route('usulans.index')->with('success', 'Usulan Inovasi Warga berhasil dikirim!');
    }

    public function show(Usulan $usulan)
    {
        return view('usulans.show', compact('usulan'));
    }

    public function edit(Usulan $usulan)
    {
        return view('usulans.edit', compact('usulan'));
    }

    public function update(Request $request, Usulan $usulan)
    {
        $validated = $request->validate([
            'judul_usulan'    => 'required|string|max:255',
            'kategori'        => 'required|string|max:100',
            'deskripsi'       => 'required|string',
            'lokasi_proyek'   => 'required|string|max:255',
            'lampiran_berkas' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'status'          => 'required|in:Diajukan,Ditinjau,Disetujui,Ditolak',
        ]);

        $data = $request->except('lampiran_berkas');

        if ($request->hasFile('lampiran_berkas')) {
            if ($usulan->lampiran_berkas) {
                Storage::disk('public')->delete($usulan->lampiran_berkas);
            }
            $data['lampiran_berkas'] = $request->file('lampiran_berkas')->store('usulan_warga', 'public');
        }

        $usulan->update($data);

        return redirect()->route('usulans.index')->with('success', 'Usulan Inovasi berhasil diperbarui!');
    }

    public function destroy(Usulan $usulan)
    {
        if ($usulan->lampiran_berkas) {
            Storage::disk('public')->delete($usulan->lampiran_berkas);
        }
        $usulan->delete();

        return redirect()->route('usulans.index')->with('success', 'Usulan Inovasi berhasil dihapus.');
    }
}
