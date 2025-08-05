<?php

namespace App\Http\Controllers;

use App\Models\MasterLetter;
use App\Http\Requests\StoreMasterLetterRequest;
use App\Http\Requests\UpdateMasterLetterRequest;

class MasterLetterController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('pages.master-letters.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pages.master-letters.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreMasterLetterRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(MasterLetter $masterLetter)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(MasterLetter $masterLetter)
    {
        return view('pages.master-letters.edit', [
            'masterLetter' => $masterLetter,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateMasterLetterRequest $request, MasterLetter $masterLetter)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(MasterLetter $masterLetter)
    {
        //
    }
}
