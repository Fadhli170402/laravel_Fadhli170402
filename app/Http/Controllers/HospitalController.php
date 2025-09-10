<?php

namespace App\Http\Controllers;

use App\Models\hospital;
use Illuminate\Http\Request;

class HospitalController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = hospital::all();
        return view('hospitals.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('hospitals.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validate = $request->validate([
            'name' => 'required',
            'address' => 'required',
            'email' => 'required|email',
            'telephone' => 'required'
        ]);

        hospital::create($validate);
        return redirect()->route('hospitals.index')
            ->with('success', 'Hospital created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $hospital = hospital::find($id);
        return view('hospitals.index', compact('hospital'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $hospital = hospital::find($id);
        return view('hospitals.update', compact('hospital'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $content = [
            'name' => 'required',
            'address' => 'required',
            'email' => 'required|email',
            'telephone' => 'required'
        ];

        $validateData = $request->validate($content);
        hospital::whereId($id)->update($validateData);
        return redirect()->route('hospitals.index')
            ->with('success', 'Hospital updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(hospital $hospital)
    {
        $hospital->delete();
        return response()->json([
            'success' => true,
            'message' => 'Data rumah sakit berhasil dihapus'
        ]);
    }
}
