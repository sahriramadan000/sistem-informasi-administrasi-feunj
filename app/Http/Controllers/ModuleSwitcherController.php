<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ModuleSwitcherController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        // Seluruh pengguna terautentikasi dapat melihat Portal Pilihan Modul;
        // modul yang tidak memiliki hak akses akan ditampilkan dalam status nonaktif.
        return view('module_switcher');
    }
}
