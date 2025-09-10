<?php

namespace App\Http\Controllers;

use App\Models\patient;
use App\Models\hospital;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PatientController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Ambil hospital_id dari query string
        $hospital_id = $request->query('hospital_id');

        // Debug: Cek apakah hospital_id tersedia
        Log::info('Hospital ID:', ['hospital_id' => $hospital_id]);

        // Filter pasien berdasarkan hospital_id
        $patient = Patient::when($hospital_id, function ($query) use ($hospital_id) {
            return $query->where('hospital_id', $hospital_id);
        })->with('hospital')->get();

        $hospital = Hospital::all();

        return view('patients.index', compact('patient', 'hospital'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $hospital = hospital::all();
        return view('patients.create', compact('hospital'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'address' => 'required',
            'phone_number' => 'required',
            'hospital_id' => 'required|exists:hospitals,id'
        ]);
        patient::create($request->all());
        return redirect()->route('patients.index')
            ->with('success', 'Patient created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $patient = patient::findOrFail($id);
        return view('patients.show', compact('patient'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $patient = patient::findOrFail($id);
        $hospital = hospital::all();
        return view('patients.update', compact('patient', 'hospital'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $content = [
            'name' => 'required',
            'address' => 'required',
            'phone_number' => 'required',
            'hospital_id' => 'required|exists:hospitals,id'
        ];
        $request->validate($content);
        $patient = patient::findOrFail($id);
        $patient->update($request->all());
        return redirect()->route('patients.index')
            ->with('success', 'Patient updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(patient $patient)
    {
        $patient->delete();
        return response()->json([
            'success' => true,
            'message' => 'Data pasien berhasil dihapus'
        ]);
    }
}
