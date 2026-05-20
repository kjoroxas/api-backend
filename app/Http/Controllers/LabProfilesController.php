<?php

namespace App\Http\Controllers;

use App\Models\LabProfiles;
use Illuminate\Http\Request;

class LabProfilesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(LabProfiles $lab_profiles)
    {
        $lab_profiles->get();
        return response()->json([
            "status"=>true,
            "labProfiles"=>$lab_profiles->get()
        ]);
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
    public function show(LabProfiles $lab_profiles)
    {
       return response()->json([
            "status"=>true,
            "labProfiles"=>$lab_profiles
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(LabProfiles $lab_profiles)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, LabProfiles $lab_profiles)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(LabProfiles $lab_profiles)
    {
        //
    }
}
