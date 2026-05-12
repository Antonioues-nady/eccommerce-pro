<?php

namespace App\Http\Controllers;

use App\Models\Proudect;
use App\Http\Requests\StoreProudectRequest;
use App\Http\Requests\UpdateProudectRequest;

class ProudectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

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
    public function store(StoreProudectRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Proudect $proudect)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Proudect $proudect)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProudectRequest $request, Proudect $proudect)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Proudect $proudect)
    {
        //
    }
}
