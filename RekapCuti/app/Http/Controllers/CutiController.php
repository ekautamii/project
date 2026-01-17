<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller; // Gunakan Controller dari namespace ini
use App\Models\Cuti;
use Dotenv\Validator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Gate;
use App\Exports\CutiExport;
use Maatwebsite\Excel\Facades\Excel;
use Carbon\Carbon;

class CutiController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:User']); // Pastikan auth dijalankan dulu
    }

    /**
     * Display a listing of the resource.
     */

    public function index()
    {
        //
        // $title = "Rekap Cuti";
        // $cuti = Cuti::query()->paginate(10); // Pastikan menggunakan paginate()
        // return view('pengajuan-cuti.index', compact('title', 'cuti'));
        $title = "Rekap Cuti";
        $cuti = Cuti::all();
        return view('pengajuan-cuti.index', compact(['title','cuti']));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $title = "Pelaporan Cuti";
        return view('pengajuan-cuti.create', compact(['title']));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'nip' => 'required',
            'nama' => 'required',
            'unit_kerja' => 'required',
            'opd' => 'required',
            'tanggal_awal' => 'required|date',
            'tanggal_akhir' => 'required|date|after_or_equal:tanggal_awal',
            'lama_cuti' => 'required',
            'jenis_cuti' => 'required',
            'pangkat' => 'required',
            'file' => 'required|file|mimes:pdf|max:2048', // Maks 2MB, PDF
            // 'bulan' => 'required',
        ], [
            'tanggal_awal.required' => 'Tanggal awal cuti wajib diisi.',
            'tanggal_awal.date' => 'Format tanggal awal tidak valid.',
            'tanggal_akhir.required' => 'Tanggal akhir cuti wajib diisi.',
            'tanggal_akhir.date' => 'Format tanggal akhir tidak valid.',
            'tanggal_akhir.after_or_equal' => 'Tanggal akhir harus setelah atau sama dengan tanggal awal.',
            'file.mimes' => 'File yang diunggah harus berupa PDF.',
            'file.max' => 'File yang diunggah tidak boleh lebih dari 2MB.',
        ]);

        // Ambil nama bulan dari tanggal_awal
        $bulan = Carbon::parse($request->tanggal_awal)->locale('id')->translatedFormat('F');

        if($request->hasFile('file')) {
            $file = $request->file('file');
        }
        $fileName = date('Y-m-d') . '_' . $file->getClientOriginalName();
        $file = $file->storeAs('public', $fileName); // Simpan ke storage
        
        // dd($request->all());
        // Simpan ke database
        Cuti::create([
            'nip' => $request->nip,
            'nama' => $request->nama,
            'unit_kerja' => $request->unit_kerja,
            'opd' => $request->opd,
            'tanggal_awal' => $request->tanggal_awal,
            'tanggal_akhir' => $request->tanggal_akhir,
            'lama_cuti' => $request->lama_cuti,
            'jenis_cuti' => $request->jenis_cuti,
            'pangkat' => $request->pangkat,
            'file' => $fileName, // Simpan path tanpa 'public/'
            'bulan' => $bulan,
        ]);

        return redirect('pengajuan-cuti/create')->with('success', 'Laporan Cuti Berhasil Diunggah.');

        // try {
        //     if ($request->hasFile('file')) {
        //         $file = $request->file('file');
        //         $fileName = date('Y-m-d') . '_' . $file->getClientOriginalName();
        //         $filePath = $file->storeAs('public', $fileName);
        //         dd('File berhasil disimpan di: ' . $filePath);
        //     } else {
        //         dd('File tidak ditemukan');
        //     }
        // } catch (\Exception $e) {
        //     dd('Error saat menyimpan file: ' . $e->getMessage());
        // }

        // // Simpan file di storage (folder public)
        // Storage::disk('public')->put($filePath,file_get_contents($file));
        
        // dd($request->all());

        // Simpan ke database
        // Cuti::create([
        //     'nip' => $request->nip,
        //     'nama' => $request->nama,
        //     'unit_kerja' => $request->unit_kerja,
        //     'opd' => $request->opd,
        //     'tanggal_awal' => $request->tanggal_awal,
        //     'tanggal_akhir' => $request->tanggal_akhir,
        //     'jenis_cuti' => $request->jenis_cuti,
        //     'pangkat' => $request->pangkat,
        //     'file' => str_replace('public/', '', $path), // Simpan path tanpa 'public/'
        // ]);
    
        // if ($request->hasFile('file')) {
        //     $request->validate([
        //         'file' => 'required|mimes:pdf|max:2048', // Hanya PDF, ukuran maks 2MB
        //     ]);
        
        
        //     if ($file->getClientOriginalExtension() === 'pdf') { // Pastikan hanya PDF
        //         $fileName = date('Y-m-d') . '_' . $file->getClientOriginalName();
        //         $filePath = $file->storeAs('public/uploads', $fileName); // Simpan di storage
        

        // $data['nip']    = $request->nip;
        // $data['nama']    = $request->nama;
        // $data['unit_kerja']    = $request->unit_kerja;
        // $data['opd']    = $request->opd;
        // $data['tanggal_awal']    = $request->tanggal_awal;
        // $data['tanggal_akhir']    = $request->tanggal_akhir;
        // $data['jenis_cuti']    = $request->jenis_cuti;
        // $data['pangkat']    = $request->pangkat;
        // $file    = $request->file('file');
        // $filename = date('Y-m-d').$file->getClientOriginalName();
        // $path = 'sk-cuti/'.$filename;

        // Strorage::disk('public')->put($path,file_get_contents($file));

    }

    /**
     * Display the specified resource.
     */
    public function show(Cuti $cuti)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Cuti $cuti)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Cuti $cuti)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Cuti $cuti)
    {
        //
    }
}
