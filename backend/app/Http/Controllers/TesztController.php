<?php

namespace App\Http\Controllers;

use App\Models\Teszt;
use App\Http\Requests\StoreTesztRequest;
use App\Http\Requests\UpdateTesztRequest;

class TesztController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Teszt::all();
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
    public function store(StoreTesztRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Teszt $teszt)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Teszt $teszt)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTesztRequest $request, Teszt $teszt)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Teszt $teszt)
    {
        //
    }
}
