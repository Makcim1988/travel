<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NotesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('main');
    }

    public function brest()
    {
        return view('brest');
    }

    public function lida()
    {
        return view('lida');
    }

    public function baranovichi()
    {
        return view('baranovichi');
    }

    public function grodno()
    {
        return view('grodno');
    }

    public function brestSecond()
    {
        return view('brestsecond');
    }

    public function brestthird()
    {
        return view('brestthird');
    }
    
    public function vitebsk()
    {
        return view('vitebsk');
    }
    
    public function nesvizh()
    {
        return view('nesvizh');
    }
    
    public function grodnoSecond()
    {
        return view('grodnosecond');
    }
    
    public function mogilev()
    {
        return view('mogilev');
    }
    
    public function zaslavl()
    {
        return view('zaslavl');
    }
    
    public function stankovo()
    {
        return view('stankovo');
    }
    
    public function dzerzhinsk()
    {
        return view('dzerzhinsk');
    }
    
    public function grodnoThird()
    {
        return view('grodnothird');
    }
    
    public function brestFourth()
    {
        return view('brestfourth');
    }
    
    public function brestFifth()
    {
        return view('brestfifth');
    }
    
    public function grodnoFourth()
    {
        return view('grodnofourth');
    }
    
    public function brestSixth()
    {
        return view('brestsixth');
    }
    
    public function brestSeventh()
    {
        return view('brestseventh');
    }
    
    public function murovanka()
    {
        return view('murovanka');
    }
    
    public function mir()
    {
        return view('mir');
    }
    
    public function blon()
    {
        return view('blon');
    }
    
    public function borisov()
    {
        return view('borisov');
    }
    
    public function bobruisk()
    {
        return view('bobruisk');
    }
    
    public function gomel()
    {
        return view('gomel');
    }
    
    public function chernavicy()
    {
        return view('chernavicy');
    }
    
    public function kamenec()
    {
        return view('kamenec');
    }
    
    public function polock()
    {
        return view('polock');
    }
    
    public function khatyn()
    {
        return view('khatyn');
    }
    
    public function logoysk()
    {
        return view('logoysk');
    }
	
    public function borisovtwo()
    {
        return view('borisovtwo');
    }
	
    public function nanosy()
    {
        return view('nanosy');
    }
    
    public function orsha()
    {
        return view('orsha');
    }
    
    public function bresteighth()
    {
        return view('bresteighth');
    }
    
    public function dukora()
    {
        return view('dukora');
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
    public function show(string $id)
    {
        //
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
