<?php

namespace App\Http\Controllers;
use App\Models\Pegawai;
use App\Models\UnitKerja;
use Illuminate\Http\Request;

class PegawaiController extends Controller
{
   public function index()
    {
        return view('admin.pegawai.index');
    }
    public function create()
    {
        $unitList = UnitKerja::where('status', 'aktif')->orderBy('nama')->get();

        return view('admin.pegawai.create', compact('unitList'));
    }
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'nip' => 'required|string|max:50|unique:pegawai,nip',
            'jenis_kelamin' => 'required|in:L,P',
            'jabatan' => 'nullable|string|max:255',
            'unit_kerja' => 'required|string|max:255',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        Pegawai::create([
            'nama' => $request->nama,
            'nip' => $request->nip,
            'jenis_kelamin' => $request->jenis_kelamin,
            'jabatan' => $request->jabatan,
            'unit_kerja' => $request->unit_kerja,
            'status' => $request->status ?? 'aktif',
        ]);

        return redirect()->route('pegawai.index')
            ->with('success', 'Berhasil tambah pegawai');
    }
    public function edit($id)
    {
        $pegawai = Pegawai::findOrFail($id);
        $unitList = UnitKerja::where('status', 'aktif')->orderBy('nama')->get();

        return view('admin.pegawai.edit', compact('pegawai', 'unitList'));
    }
    public function update(Request $request, $id)
    {
        $pegawai = Pegawai::findOrFail($id);

        $request->validate([
            'nama' => 'required|string|max:255',
            'nip' => 'required|string|max:50|unique:pegawai,nip,' . $pegawai->id,
            'jenis_kelamin' => 'required|in:L,P',
            'jabatan' => 'nullable|string|max:255',
            'unit_kerja' => 'required|string|max:255',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        $pegawai->update([
            'nama' => $request->nama,
            'nip' => $request->nip,
            'jenis_kelamin' => $request->jenis_kelamin,
            'jabatan' => $request->jabatan,
            'unit_kerja' => $request->unit_kerja,
            'status' => $request->status,
        ]);

        return redirect()->route('pegawai.index')
            ->with('success', 'Berhasil update');
    }
    public function destroy($id)
    {
        Pegawai::findOrFail($id)->delete();

        return back()->with('success', 'Berhasil hapus');
    }
    public function data(Request $request)
    {
        $query = Pegawai::leftJoin('unit_kerja', function ($join) {
                $join->on(
                    \DB::raw('pegawai.unit_kerja::bigint'),
                    '=',
                    'unit_kerja.id'
                );
            })
            ->select([
                'pegawai.id',
                'pegawai.nama',
                'pegawai.nip',
                'pegawai.jenis_kelamin',
                'pegawai.jabatan',
                'pegawai.status',
                'unit_kerja.nama as unit_nama',
            ]);

        // SEARCH
        if ($search = $request->input('search.value')) {
            $search = strtolower($search);

            $query->where(function ($q) use ($search) {
                $q->whereRaw('LOWER(pegawai.nama) LIKE ?', ["%{$search}%"])
                ->orWhereRaw('LOWER(pegawai.nip) LIKE ?', ["%{$search}%"]);
            });
        }

        $total = Pegawai::count();

        $filtered = $query->count();

        // 🔄 SORT (TARUH DI SINI)
        $columns = [
            1 => 'pegawai.nama',
            2 => 'pegawai.nip',
            3 => 'pegawai.jenis_kelamin',
            4 => 'pegawai.jabatan',
            6 => 'pegawai.status',
        ];

        if ($request->has('order')) {
            $columnIndex = $request->order[0]['column'];
            $dir = $request->order[0]['dir'];

            if (isset($columns[$columnIndex])) {
                $query->orderBy($columns[$columnIndex], $dir);
            } else {
                $query->orderBy('pegawai.id', 'desc');
            }
        } else {
            $query->orderBy('pegawai.id', 'desc');
        }

        // 📄 PAGINATION (HAPUS orderBy di sini!)
        $data = $query
            ->skip($request->start)
            ->take($request->length)
            ->get();
        
        // PAGINATION
        $data = $query
            ->skip($request->start)
            ->take($request->length)
            ->get();

        $result = [];

        foreach ($data as $index => $row) {
            $result[] = [
                'no' => $request->start + $index + 1,
                'nama' => $row->nama,
                'nip' => $row->nip,
                'jenis_kelamin' => $row->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan',
                'jabatan' => $row->jabatan,
                'unit' => $row->unit_nama ?? $row->unit_kerja ?? '-',
                'status' => $row->status == 'aktif'
                    ? '<span class="status-badge aktif">Aktif</span>'
                    : '<span class="status-badge nonaktif">Nonaktif</span>',
                'aksi' => '
                    <div class="aksi-group">
                        <a href="'.route('pegawai.edit', $row->id).'" class="btn-edit">
                            <i class="fa-solid fa-pen"></i>
                        </a>
                        <form action="'.route('pegawai.destroy', $row->id).'" method="POST" class="form-delete">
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
