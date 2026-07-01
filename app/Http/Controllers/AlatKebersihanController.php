<?php

namespace App\Http\Controllers;

use App\Models\AlatKebersihan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;
use Yajra\DataTables\Facades\DataTables;

class AlatKebersihanController extends Controller
{
    public function index()
    {
        return view('admin.alat-kebersihan.index');
    }

    public function datatable()
    {
        $query = AlatKebersihan::query();

        return DataTables::of($query)
            ->addColumn('gambar_thumb', function (AlatKebersihan $item) {
                return $item->gambar
                    ? '<img src="' . asset('storage/' . $item->gambar) . '" width="45" height="45" class="rounded border" style="object-fit: cover;">'
                    : '<div class="bg-light rounded border d-flex align-items-center justify-content-center" style="width:45px;height:45px;"><i class="bi bi-image text-muted"></i></div>';
            })
            ->addColumn('aksi', function (AlatKebersihan $item) {
                $editUrl = route('admin.alat-kebersihan.edit', $item->id);
                $deleteUrl = route('admin.alat-kebersihan.destroy', $item->id);

                return '
                    <div class="d-flex justify-content-center gap-1">
                        <a href="' . $editUrl . '" class="btn btn-light btn-sm border px-2" title="Edit">
                            <i class="bi bi-pencil-square text-warning"></i>
                        </a>
                        <button type="button" class="btn btn-light btn-sm border px-2 btn-delete" title="Hapus" data-url="' . $deleteUrl . '">
                            <i class="bi bi-trash3 text-danger"></i>
                        </button>
                    </div>
                ';
            })
            ->rawColumns(['gambar_thumb', 'aksi'])
            ->make(true);
    }

    public function create()
    {
        return view('admin.alat-kebersihan.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_alat' => 'required|string|max:255',
            'jenis' => 'required|string|max:255',
            'kondisi' => 'required|string|max:255',
            'lokasi_penyimpanan' => 'required|string|max:255',
            'gambar' => 'required|image|mimes:jpeg,jpg,png|max:2048',
        ]);

        $validated['gambar'] = $request->file('gambar')->store('alat_kebersihan', 'public');

        AlatKebersihan::create($validated);

        return redirect()->route('admin.alat-kebersihan.index')->with('success', 'Data alat kebersihan berhasil ditambahkan!');
    }

    public function edit(AlatKebersihan $alatKebersihan)
    {
        return view('admin.alat-kebersihan.edit', ['item' => $alatKebersihan]);
    }

    public function update(Request $request, AlatKebersihan $alatKebersihan)
    {
        $validated = $request->validate([
            'nama_alat' => 'required|string|max:255',
            'jenis' => 'required|string|max:255',
            'kondisi' => 'required|string|max:255',
            'lokasi_penyimpanan' => 'required|string|max:255',
            'gambar' => 'nullable|image|mimes:jpeg,jpg,png|max:2048',
        ]);

        if ($request->hasFile('gambar')) {
            if ($alatKebersihan->gambar) {
                Storage::disk('public')->delete($alatKebersihan->gambar);
            }
            $validated['gambar'] = $request->file('gambar')->store('alat_kebersihan', 'public');
        }

        $alatKebersihan->update($validated);

        return redirect()->route('admin.alat-kebersihan.index')->with('success', 'Data alat kebersihan berhasil diperbarui!');
    }

    public function destroy(AlatKebersihan $alatKebersihan)
    {
        if ($alatKebersihan->gambar) {
            Storage::disk('public')->delete($alatKebersihan->gambar);
        }

        $alatKebersihan->delete();

        return redirect()->route('admin.alat-kebersihan.index')->with('success', 'Data alat kebersihan berhasil dihapus!');
    }

    public function exportPdf()
    {
        $items = AlatKebersihan::all();
        $pdf = Pdf::loadView('admin.alat-kebersihan.pdf', compact('items'));

        return $pdf->download('laporan-inventaris-alat-kebersihan.pdf');
    }
}
