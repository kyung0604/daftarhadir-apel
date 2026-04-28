<?php

namespace App\Http\Controllers;

use App\Models\Lokasi;
use Illuminate\Http\Request;

class LokasiController extends Controller
{
    public function index()
    {
        $lokasi = Lokasi::all();
        return view('admin.lokasi.index', compact('lokasi'));
    }

    public function create()
    {
        return view('admin.lokasi.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'radius' => 'required|numeric',
        ]);

        Lokasi::create($request->all());

        return redirect()->route('lokasi.index')
        ->with('success', 'Lokasi berhasil ditambahkan');
    }
    public function edit($id)
    {
        $lokasi = Lokasi::findOrFail($id);
        return view('admin.lokasi.edit', compact('lokasi'));
    }

    public function update(Request $request, $id)
    {
        $lokasi = Lokasi::findOrFail($id);
        $lokasi->update($request->all());

        return redirect()->route('lokasi.index')
            ->with('success', 'Lokasi berhasil diupdate');
    }

    public function destroy($id)
    {
        $lokasi = Lokasi::findOrFail($id);
        $lokasi->delete();

        return redirect()->route('lokasi.index')
            ->with('success', 'Lokasi berhasil dihapus');
    }
    public function data(Request $request)
    {
        $query = Lokasi::query();

        // 🔍 SEARCH
        if ($search = $request->input('search.value')) {
            $search = strtolower($search);

            $query->where(function ($q) use ($search) {
                $q->whereRaw('LOWER(nama) LIKE ?', ["%{$search}%"])
                ->orWhereRaw('CAST(latitude AS TEXT) LIKE ?', ["%{$search}%"])
                ->orWhereRaw('CAST(longitude AS TEXT) LIKE ?', ["%{$search}%"]);
            });
        }

        $total = Lokasi::count();
        $filtered = $query->count();

        // 🔄 SORT
        $columns = [
            0 => 'nama',
            1 => 'latitude',
            2 => 'radius',
        ];

        if ($request->has('order')) {
            $columnIndex = $request->order[0]['column'];
            $dir = $request->order[0]['dir'];

            if (isset($columns[$columnIndex])) {
                $query->orderBy($columns[$columnIndex], $dir);
            } else {
                $query->orderBy('id', 'desc');
            }
        } else {
            $query->orderBy('id', 'desc');
        }

        // 📄 PAGINATION
        $data = $query
            ->skip($request->start)
            ->take($request->length)
            ->get();

        $result = [];

        foreach ($data as $index => $row) {
            $result[] = [
                'nama' => $row->nama,
                'koordinat' => $row->latitude . ', ' . $row->longitude,
                'radius' => $row->radius . ' m',
                'aksi' => '
                    <div class="aksi-group">
                        <a href="'.route('lokasi.edit', $row->id).'" class="btn-edit">
                            <i class="fa-solid fa-pen"></i>
                        </a>
                        <form action="'.route('lokasi.destroy', $row->id).'" method="POST" class="form-delete">
                            '.csrf_field().method_field('DELETE').'
                            <button type="button" class="btn-delete btn-confirm-delete">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </form>
                    </div>
                '
            ];
        }

        return response()->json([
            'draw' => intval($request->draw),
            'recordsTotal' => $total,
            'recordsFiltered' => $filtered,
            'data' => $result
        ]);
    }
}