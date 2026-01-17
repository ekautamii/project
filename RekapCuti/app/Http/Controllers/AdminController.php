<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use Illuminate\Http\Request;
use App\Models\Cuti;
use App\Models\User;


class AdminController extends Controller
{
    // public function __construct()
    // {
    //     $this->middleware(['auth', 'role:Admin']); // Pastikan auth dijalankan dulu
    // }

    /**
     * Display a listing of the resource.
     */

    public function index()
    {
        //
        $title = "Data Cuti";
        $cuti = Cuti::with('User')->paginate(10); // Gunakan paginate, bukan get()
        return view('data-cutii.index', compact(['title','cuti']));

        // $title = "Rekap Cuti";
        // $cuti = Admin::all();
        // $cuti = Cuti::with('User')->get(); 
        // return view('data-cutii.index', compact('cuti'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Admin $admin)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Admin $admin)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Admin $admin)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Admin $admin)
    {
    //     $cuti = Cuti::findOrFail($admin); // Ambil satu record, bukan koleksi
    // $cuti->delete(); // Hapus data

    // return redirect()->route('data-cuti.index')->with('success', 'Data berhasil dihapus');
    }
}
