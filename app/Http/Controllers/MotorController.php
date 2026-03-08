<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use App\Models\Motor;

class MotorController extends Controller
{
    public function index(): View
    {
        $motor = Motor::latest()->paginate(5);
        return view('motor.index', compact('motor'));
    }

    public function create(): View
    {
        return view('motor.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'gambar'    => 'required|image|mimes:jpeg,jpg,png|max:2048',
            'nama'      => 'required|min:5',
            'deskripsi' => 'required|min:10',
            'harga'     => 'required|numeric',
            'stok'      => 'required|numeric'
        ]);

        $gambar = $request->file('gambar');
        $gambar->storeAs('public/motor', $gambar->hashName());

        Motor::create([
            'gambar'    => $gambar->hashName(),
            'nama'      => $request->nama,
            'deskripsi' => $request->deskripsi,
            'harga'     => $request->harga,
            'stok'      => $request->stok
        ]);

        return redirect()->route('motor.index')
            ->with(['success' => 'Data Berhasil Disimpan!']);
    }

    public function show(string $id): View  // ✅ ditambahkan
    {
        $motor = Motor::findOrFail($id);
        return view('motor.show', compact('motor'));
    }

    public function edit(string $id): View  // ✅ ditambahkan
    {
        $motor = Motor::findOrFail($id);
        return view('motor.edit', compact('motor'));
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        $motor = Motor::findOrFail($id);  // ✅ fix: Motor kapital, variabel $motor

        $request->validate([
            'gambar'    => 'image|mimes:jpeg,jpg,png|max:2048',
            'nama'      => 'required|min:5',
            'deskripsi' => 'required|min:10',
            'harga'     => 'required|numeric',
            'stok'      => 'required|numeric'
        ]);

        if ($request->hasFile('gambar')) {
            $gambar = $request->file('gambar');
            $gambar->storeAs('public/motor', $gambar->hashName());

            Storage::delete('public/motor/' . $motor->gambar); // ✅ fix: folder motor

            $motor->update([
                'gambar'    => $gambar->hashName(),
                'nama'      => $request->nama,
                'deskripsi' => $request->deskripsi,
                'harga'     => $request->harga,
                'stok'      => $request->stok
            ]);
        } else {
            $motor->update([
                'nama'      => $request->nama,
                'deskripsi' => $request->deskripsi,
                'harga'     => $request->harga,
                'stok'      => $request->stok
            ]);
        }

        return redirect()->route('motor.index')  // ✅ fix: motor bukan mobil
            ->with(['success' => 'Data Berhasil Diubah!']);
    }

    public function destroy(string $id): RedirectResponse
    {
        $motor = Motor::findOrFail($id);
        Storage::delete('public/motor/' . $motor->gambar);
        $motor->delete();

        return redirect()->route('motor.index')
            ->with(['success' => 'Data Berhasil Dihapus!']);
    }
}
