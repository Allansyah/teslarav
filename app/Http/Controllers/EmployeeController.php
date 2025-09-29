<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Province;
use App\Models\Kabupaten;
use App\Models\Kecamatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EmployeeController extends Controller
{

    public function index()
    {
        $data = Employee::with(['province', 'kabupaten', 'kecamatan'])->get();

        $summary = DB::table('kabupatens')
            ->leftJoin('kecamatans', 'kecamatans.kabupaten_id', '=', 'kabupatens.id')
            ->leftJoin('orangons', 'orangons.kabupaten_id', '=', 'kabupatens.id')
            ->select(
                'kabupatens.id',
                'kabupatens.nama as kabupaten_nama',
                DB::raw('COUNT(DISTINCT kecamatans.id) as jumlah_kecamatan'),
                DB::raw('COUNT(DISTINCT orangons.id) as jumlah_penduduk')
            )
            ->groupBy('kabupatens.id', 'kabupatens.nama')
            ->get();

        return view('dataupd', compact('data', 'summary'));
    }



    public function tampilkan($id)
    {
        $data = Employee::findOrFail($id);
        $provinces = Province::all();
        $kabupatens = Kabupaten::all();
        $kecamatans = Kecamatan::all();

        return view('tampilkan', compact('data', 'provinces', 'kabupatens', 'kecamatans'));
    }

    public function newdata(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'notelpon' => 'required|string|max:20',
            'province_id' => 'required|exists:provinces,id',
            'kabupaten_id' => 'required|exists:kabupatens,id',
            'kecamatan_id' => 'required|exists:kecamatans,id',
        ]);

        $data = Employee::findOrFail($id);
        $data->update($request->all());

        return redirect()->route('penduduk')->with('berhasil', 'Data terupdate');
    }

    public function hapus($id)
    {
        $data = Employee::findOrFail($id);
        $data->delete();

        return redirect()->route('penduduk')->with('berhasil', 'Data terhapus');
    }

    public function create()
    {
        $provinces = Province::all();
        return view('plusdata', compact('provinces'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'notelpon' => 'required|string|max:20',
            'province_id' => 'required|exists:provinces,id',
            'kabupaten_id' => 'required|exists:kabupatens,id',
            'kecamatan_id' => 'required|exists:kecamatans,id',
        ]);

        Employee::create($request->all());

        return redirect()->route('penduduk')->with('berhasil', 'Data Berhasil Tersimpan');
    }


    public function getKabupaten($province_id)
    {
        return response()->json(Kabupaten::where('province_id', $province_id)->get());
    }

    public function getKecamatan($kabupaten_id)
    {
        return response()->json(Kecamatan::where('kabupaten_id', $kabupaten_id)->get());
    }
}
