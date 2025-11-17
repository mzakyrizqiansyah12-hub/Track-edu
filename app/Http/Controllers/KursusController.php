<?php

namespace App\Http\Controllers;
use App\Models\Kursus;
use Illuminate\Http\Request;

class KursusController extends Controller
{
    public function index (){
        
        $kursus = Kursus::all();
        return view('DaftarKursus', ['kursus'=>$kursus]);
    }

    public function create(){

        return view('admin');

    }    

    public function store(Request $request){

        $request->validate([

            'nama' => 'required|string|max:255',
            'pengampu' => 'required|string|max:255',

        ]);

        Kursus::create([
            'nama' => $request->nama,
            'pengampu' => $request->pengampu,
        ]);
        return redirect()->route('admin.create')->with('status', 'Kursus berhasil ditambahkan !! ');
    }
}
