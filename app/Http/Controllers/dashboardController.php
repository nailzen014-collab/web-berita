<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\data_berita;
class dashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

    $dataBerita = data_berita::all();
    return view('welcome', compact('dataBerita'));
       
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('Berita.form');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'judulBerita' => 'required',
            'gambarBerita' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'isiBerita' => 'required',
            'author' => 'required',
            'tanggalTerbit' => 'required|date',
        ]);


        data_berita::create($request->all());
        return redirect('/')->with('success', 'Berita berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
