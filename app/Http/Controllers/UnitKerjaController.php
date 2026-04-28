<?php
namespace App\Http\Controllers;
use App\Models\UnitKerja;
use Illuminate\Http\Request;

class UnitKerjaController extends Controller
{
    public function index()
    {
        $unit = UnitKerja::latest()->get();

        return view('admin.unitkerja.index', compact('unit'));
    }

    public function create()
    {
        return view('admin.unitkerja.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'status' => 'required|in:aktif,nonaktif'
        ]);

        UnitKerja::create($request->all());

        return redirect()->route('unit.index')->with('success', 'Berhasil tambah unit');
    }

    public function edit($id)
    {
        $unit = UnitKerja::findOrFail($id);
        return view('admin.unitkerja.edit', compact('unit'));
    }

    public function update(Request $request, $id)
    {
        $unit = UnitKerja::findOrFail($id);

        $request->validate([
            'nama' => 'required|string|max:255',
            'status' => 'required|in:aktif,nonaktif'
        ]);

        $unit->update($request->all());

        return redirect()->route('unit.index')->with('success', 'Berhasil update');
    }

    public function destroy($id)
    {
        UnitKerja::findOrFail($id)->delete();

        return back()->with('success', 'Berhasil hapus');
    }
    public function data(Request $request)
    {
        $query = UnitKerja::query();

        // 🔍 SEARCH
        if ($search = $request->input('search.value')) {
            $search = strtolower($search);

            $query->whereRaw('LOWER(nama) LIKE ?', ["%{$search}%"]);
        }

        $total = UnitKerja::count();
        $filtered = $query->count();

        // 🔄 SORT
        $columns = [
            1 => 'nama',
            2 => 'status',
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
                'no' => $request->start + $index + 1,
                'nama' => $row->nama,
                'status' => $row->status == 'aktif'
                    ? '<span class="status-badge aktif">Aktif</span>'
                    : '<span class="status-badge nonaktif">Nonaktif</span>',
                'aksi' => '
                    <div class="aksi-group">
                        <a href="'.route('unit.edit', $row->id).'" class="btn-edit">
                            <i class="fa-solid fa-pen"></i>
                        </a>
                        <form action="'.route('unit.destroy', $row->id).'" method="POST" class="form-delete">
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