<?php

namespace App\Http\Controllers;

use App\Models\Kehadiran;
use Illuminate\Http\Request;
use App\Models\Lokasi;
use App\Models\UnitKerja;
use App\Models\Pegawai;
use Illuminate\Support\Facades\DB;

class KehadiranController extends Controller
{
    public function index()
    {
        $lokasi = \App\Models\Lokasi::all();

        $lokasiApel = \App\Models\Lokasi::where('nama', 'Gedung Administrasi Terpadu RSUD Sidoarjo Barat')->first();

        $unitList = UnitKerja::where('status', 'aktif')->get();

        return view('kehadiran.form', compact('lokasi', 'unitList', 'lokasiApel'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'jenis_identitas' => 'required|in:nip,nik',
            'nomor_identitas' => 'nullable|string|max:50',
            'nama' => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:L,P',
            'jabatan' => 'nullable|string|max:255',
            'unit_kerja' => 'required|string|max:255',
            'status_kehadiran' => 'required|in:hadir,terlambat,pelayanan,dinas_luar,cuti,izin,sakit',
            'foto_base64' => 'required',
            'surat_keterangan' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:4096',
            'laporan_dinas_luar' => 'nullable|file|mimes:pdf,doc,docx|max:4096',
        ]);

        $surat = null;
        if ($request->hasFile('surat_keterangan')) {
            $surat = $request->file('surat_keterangan')
                ->store('surat_keterangan', 'public');
        }

        $laporan = null;
        if ($request->hasFile('laporan_dinas_luar')) {
            $laporan = $request->file('laporan_dinas_luar')
                ->store('laporan_dinas_luar', 'public');
        }
        $jamSekarang = now('Asia/Jakarta')->format('H:i:s');

        $terlambat = $jamSekarang > '08:00:00';
        $lokasiApel = Lokasi::where('nama', 'Gedung Administrasi Terpadu RSUD Sidoarjo Barat')->first();

        function hitungJarak($lat1, $lon1, $lat2, $lon2) {
            $R = 6371000;
            $dLat = deg2rad($lat2 - $lat1);
            $dLon = deg2rad($lon2 - $lon1);

            $a = sin($dLat/2)*sin($dLat/2) +
                cos(deg2rad($lat1)) *
                cos(deg2rad($lat2)) *
                sin($dLon/2)*sin($dLon/2);

            return $R * 2 * atan2(sqrt($a), sqrt(1-$a));
        }

        // ambil jarak TERDEKAT dari semua lokasi
        $jarakTerdekat = null;

        $jarakTerdekat = hitungJarak(
            $request->latitude,
            $request->longitude,
            $lokasiApel->latitude,
            $lokasiApel->longitude
        );
        
        // 🔥 cek GPS dulu
        if (!$request->latitude || !$request->longitude) {
            return back()->withErrors(['lokasi' => 'Lokasi tidak valid'])->withInput();
        }

        // 🔥 baru cek radius
        $radius = $lokasiApel->radius ?? 75;

        if ($request->status_kehadiran == 'hadir' && $jarakTerdekat > $radius) {
            return back()->withErrors([
                'status_kehadiran' => 'Anda di luar lokasi apel'
            ])->withInput();
        }
        Kehadiran::create([
            'tanggal' => now()->toDateString(),
            'jenis_identitas' => $request->jenis_identitas,
            'nomor_identitas' => $request->nomor_identitas,
            'nama' => $request->nama,
            'jenis_kelamin' => $request->jenis_kelamin,
            'jabatan' => $request->jabatan,
            'unit_kerja' => $request->unit_kerja,
            'status_kehadiran' => $request->status_kehadiran,
            'foto_apel' => $request->foto_base64,
            'surat_keterangan' => $surat,
            'laporan_dinas_luar' => $laporan,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'jarak_meter' => $jarakTerdekat,
            'jam_presensi' => $jamSekarang,
            'terlambat' => $terlambat,
        ]);

        return redirect()
            ->route('kehadiran.index')
            ->with('success', 'Kehadiran berhasil dikirim');
    }
    public function adminIndex(Request $request)
    {
        \Carbon\Carbon::setLocale('id');
        $radiusMaksimal = 100;

        $bulan = $request->bulan ?? now()->month;
        $tahun = $request->tahun ?? now()->year;

        $apel = Kehadiran::select('tanggal')
            ->selectRaw("
                SUM(
                    CASE
                        WHEN status_kehadiran = 'hadir'
                        AND COALESCE(jarak_meter, 0) <= ?
                        THEN 1 ELSE 0
                    END
                ) as jumlah_hadir
            ", [$radiusMaksimal])
            ->selectRaw("
                SUM(
                    CASE
                        WHEN status_kehadiran != 'hadir'
                        OR (
                            status_kehadiran = 'hadir'
                            AND jarak_meter IS NOT NULL
                            AND jarak_meter > ?
                        )
                        THEN 1 ELSE 0
                    END
                ) as jumlah_tidak_hadir
            ", [$radiusMaksimal])
            ->when($bulan, function ($q) use ($bulan) {
                $q->whereMonth('tanggal', $bulan);
            })
            ->when($tahun, function ($q) use ($tahun) {
                $q->whereYear('tanggal', $tahun);
            })
            ->groupBy('tanggal')
            ->orderByDesc('tanggal')
            ->paginate(10)
            ->withQueryString();

        return view('admin.kehadiran.index', compact('apel', 'bulan', 'tahun'));
    }

    public function show($tanggal)
    {
        $kehadiran = Kehadiran::whereDate('tanggal', $tanggal)->get();
        $lokasiList = \App\Models\Lokasi::all();

        return view('admin.kehadiran.show', compact('kehadiran', 'tanggal', 'lokasiList'));
    }
    public function exportExcel($tanggal)
    {
        $data = Kehadiran::whereDate('tanggal', $tanggal)->get();
        $lokasiList = Lokasi::all();

        $filename = "kehadiran-$tanggal.xls";

        return response()->view('admin.kehadiran.excel', compact('data','lokasiList'))
            ->header('Content-Type', 'application/vnd.ms-excel')
            ->header('Content-Disposition', "attachment; filename=$filename");
    }
    public function getByNip(Request $request)
    {
        $nip = $request->nip;

        $pegawai = \App\Models\Pegawai::leftJoin('unit_kerja', function ($join) {
            $join->on(
                \DB::raw('pegawai.unit_kerja::bigint'),
                '=',
                'unit_kerja.id'
            );
        })
        ->select(
            'pegawai.nama',
            'pegawai.nip',
            'pegawai.jenis_kelamin',
            'pegawai.jabatan',
            'unit_kerja.nama as unit_nama'
        )
        ->where('pegawai.nip', $nip)
        ->first();

        if (!$pegawai) {
            return response()->json(['status' => false]);
        }

        return response()->json([
            'status' => true,
            'data' => $pegawai
        ]);
    }
    public function data(Request $request)
    {
        \Carbon\Carbon::setLocale('id');

        $radiusMaksimal = 100;
        $bulan = $request->bulan;
        $tahun = $request->tahun;

        // ✅ BASE QUERY DULU
        $query = Kehadiran::select('tanggal')
            ->selectRaw("
                SUM(
                    CASE
                        WHEN status_kehadiran = 'hadir'
                        AND COALESCE(jarak_meter, 0) <= ?
                        THEN 1 ELSE 0
                    END
                ) as jumlah_hadir
            ", [$radiusMaksimal])
            ->selectRaw("
                SUM(
                    CASE
                        WHEN status_kehadiran != 'hadir'
                        OR (
                            status_kehadiran = 'hadir'
                            AND jarak_meter IS NOT NULL
                            AND jarak_meter > ?
                        )
                        THEN 1 ELSE 0
                    END
                ) as jumlah_tidak_hadir
            ", [$radiusMaksimal])
            ->groupBy('tanggal');

        // ✅ FILTER BULAN
        if ($bulan) {
            $query->whereMonth('tanggal', $bulan);
        }

        if ($tahun) {
            $query->whereYear('tanggal', $tahun);
        }

        // 🔍 SEARCH
        if ($search = $request->input('search.value')) {
            $query->havingRaw("CAST(tanggal AS TEXT) LIKE ?", ["%{$search}%"]);
        }

        $total = Kehadiran::select('tanggal')->groupBy('tanggal')->count();
        $filtered = $query->count();

        // 🔄 SORT
        if ($request->has('order')) {
            $dir = $request->order[0]['dir'];
            $query->orderBy('tanggal', $dir);
        } else {
            $query->orderByDesc('tanggal');
        }

        // 📄 PAGINATION
        $data = $query
            ->skip($request->start)
            ->take($request->length)
            ->get();

        $result = [];

        foreach ($data as $row) {
            $result[] = [
                'tanggal' => \Carbon\Carbon::parse($row->tanggal)->translatedFormat('d F Y'),
                'judul' => '
                    <div class="nama-wrap">
                        <strong>Apel Pagi RSUD Sidoarjo Barat</strong>
                        <span>'.\Carbon\Carbon::parse($row->tanggal)->translatedFormat('l').'</span>
                    </div>
                ',
                'hadir' => '<span class="status-badge status-hadir">'.$row->jumlah_hadir.' Peserta</span>',
                'tidak_hadir' => '<span class="status-badge status-izin_cuti">'.$row->jumlah_tidak_hadir.' Orang</span>',
                'aksi' => '
                    <a href="'.route('admin.kehadiran.show', $row->tanggal).'" class="btn-action btn-view">
                        <i class="fa-solid fa-eye"></i>
                    </a>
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
    public function laporanData(Request $request)
    {
        \Carbon\Carbon::setLocale('id');

        $bulan = $request->bulan;
        $tahun = $request->tahun;

        $query = Kehadiran::query();

        // FILTER
        if ($bulan) {
            $query->whereMonth('tanggal', $bulan);
        }

        if ($tahun) {
            $query->whereYear('tanggal', $tahun);
        }

        // SEARCH
        if ($search = $request->input('search.value')) {
            $search = strtolower($search);

            $query->where(function ($q) use ($search) {
                $q->whereRaw('LOWER(nama) LIKE ?', ["%$search%"])
                ->orWhereRaw('LOWER(nomor_identitas) LIKE ?', ["%$search%"])
                ->orWhereRaw('LOWER(jabatan) LIKE ?', ["%$search%"]);
            });
        }

        $total = Kehadiran::count();
        $filtered = $query->count();

        // SORT
        if ($request->has('order')) {
            $columns = [
                1 => 'nama',
                2 => 'nomor_identitas',
                3 => 'jabatan',
                4 => 'unit_kerja',
                5 => 'status_kehadiran',
                6 => 'tanggal'
            ];

            $colIndex = $request->order[0]['column'];
            $dir = $request->order[0]['dir'];

            if (isset($columns[$colIndex])) {
                $query->orderBy($columns[$colIndex], $dir);
            }
        } else {
            $query->latest();
        }

        // PAGINATION
        $data = $query
            ->skip($request->start)
            ->take($request->length)
            ->get();

        $result = [];

        foreach ($data as $row) {

            // status logic
            $status = $row->status_kehadiran;

            if ($row->terlambat && $status == 'hadir') {
                $status = 'terlambat';
            }

            $result[] = [
                'foto' => '<img src="'.$row->foto_apel.'" width="50" style="border-radius:8px">',
                'nama' => $row->nama,
                'nip' => $row->nomor_identitas,
                'jabatan' => $row->jabatan,
                'unit' => $row->unit_kerja,
                'status' => '<span class="status-badge status-'.$status.'">'.ucfirst($status).'</span>',
                'tanggal' => \Carbon\Carbon::parse($row->tanggal)->translatedFormat('d M Y')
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