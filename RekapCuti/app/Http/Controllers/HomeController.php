<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    // public function __construct()
    // {
    //     $this->middleware('auth');
    // }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        // dd(auth()->user()->getroleNames());

        return view('home');
    }

    public function admin()
    {
        // dd(auth()->user()->getroleNames());

        // return view('home-admin');
    }

    public function pengajuanCuti()
    {
        
    }

    public function pengajuanCutiStore(Request $request)
    {
        dd($request->all());
        // $cuti = Cuti::create($request->all());
    }

    public function rekapCuti()
    {
        
    }

    public function contact()
    {
        return view('contact');
    }
}
