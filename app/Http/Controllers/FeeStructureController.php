<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\FeeStructure;
use App\Models\AcademicYear;
use App\Models\FeeType;
use App\Models\Sclass;

class FeeStructureController extends Controller {
    public function index(Request $request)
    {
        $academicYears = AcademicYear::all();
        $classes = SClass::all();

        $query = FeeStructure::with(['sclass', 'academicYear']);

        if ($request->has('academic_year_id')) {
            $query->where('academic_year_id', $request->academic_year_id);
        }

        if ($request->has('sclass_id')) {
            $query->where('sclass_id', $request->sclass_id);
        }

        $feeStructures = $query->get();

        return view('admin.fee_structures.index', compact('feeStructures', 'academicYears', 'classes'));
    }

    public function create() {
        $classes = Sclass::all();
        $academicYears = AcademicYear::all();
        $feeTypes = FeeType::all(); // Assuming you have a FeeType model

        return view('admin.fee_structures.create', compact('classes', 'academicYears', 'feeTypes'));
    }

public function store(Request $request) {
    $validated = $request->validate([
        'class_id' => 'sometimes|exists:sclasses,id',
        'sclass_id' => 'sometimes|exists:sclasses,id',
        'academic_year_id' => 'required|exists:academic_years,id',
        'fee_type' => 'sometimes|string|max:255',
        'location_size' => 'nullable|string|max:255',
        // accept an 'amounts' object AND individual month keys (defensive)
        'amounts' => 'nullable|array',
        'amounts.april' => 'nullable|numeric',
        'amounts.may' => 'nullable|numeric',
        'amounts.june' => 'nullable|numeric',
        'amounts.july' => 'nullable|numeric',
        'amounts.august' => 'nullable|numeric',
        'amounts.september' => 'nullable|numeric',
        'amounts.october' => 'nullable|numeric',
        'amounts.november' => 'nullable|numeric',
        'amounts.december' => 'nullable|numeric',
        'amounts.january' => 'nullable|numeric',
        'amounts.february' => 'nullable|numeric',
        'amounts.march' => 'nullable|numeric',
        // also allow top-level months in case some forms send them
        'april' => 'nullable|numeric',
        'may' => 'nullable|numeric',
        'june' => 'nullable|numeric',
        'july' => 'nullable|numeric',
        'august' => 'nullable|numeric',
        'september' => 'nullable|numeric',
        'october' => 'nullable|numeric',
        'november' => 'nullable|numeric',
        'december' => 'nullable|numeric',
        'january' => 'nullable|numeric',
        'february' => 'nullable|numeric',
        'march' => 'nullable|numeric',
    ]);

    // Normalize sclass_id (support class_id from form)
    $sclassId = $request->input('sclass_id') ?? $request->input('class_id');
    if ($sclassId) {
        $validated['sclass_id'] = $sclassId;
    }

    // Merge amounts[] (if provided) into validated top-level month keys
    $amounts = $request->input('amounts', []);
    if (is_array($amounts)) {
        // Only keep expected month keys to be safe
        $months = ['april','may','june','july','august','september','october','november','december','january','february','march'];
        foreach ($months as $m) {
            if (array_key_exists($m, $amounts)) {
                $validated[$m] = $amounts[$m];
            }
            // Also allow top-level month if it was sent directly
            elseif ($request->has($m)) {
                $validated[$m] = $request->input($m);
            }
        }
    }

    // Ensure other optional values are present if sent
    if ($request->has('fee_type')) {
        $validated['fee_type'] = $request->input('fee_type');
    }
    if ($request->has('location_size')) {
        $validated['location_size'] = $request->input('location_size');
    }

    // Create record
    $feeStructure = FeeStructure::create($validated);

    return redirect()->route('fee_structures.index')->with('success', 'Fee structure added successfully!');
}


    public function update(Request $request, $id) {
        $feeStructure = FeeStructure::findOrFail($id);

        $validated = $request->validate([
            'sclass_id' => 'required|exists:sclasses,id',
            'academic_year_id' => 'required|exists:academic_years,id',
            'fee_type' => 'sometimes|string|max:255',
         //   'fee_types' => 'sometimes|string|max:255', // in case form uses plural
            'location_size' => 'nullable|string|max:255',
            'april' => 'nullable|numeric',
            'may' => 'nullable|numeric',
            'june' => 'nullable|numeric',
            'july' => 'nullable|numeric',
            'august' => 'nullable|numeric',
            'september' => 'nullable|numeric',
            'october' => 'nullable|numeric',
            'november' => 'nullable|numeric',
            'december' => 'nullable|numeric',
            'january' => 'nullable|numeric',
            'february' => 'nullable|numeric',
            'march' => 'nullable|numeric',
        ]);

        // Normalize fee_type / fee_types for update too
        $feeTypeValue = $request->input('fee_type') ?? $request->input('fee_types') ?? null;
        if ($feeTypeValue !== null) {
            $validated['fee_type'] = $feeTypeValue;
            $validated['fee_types'] = $feeTypeValue;
        }

        // Ensure location_size in validated payload even if null
        if ($request->has('location_size')) {
            $validated['location_size'] = $request->input('location_size');
        }

        $feeStructure->update($validated);

        return redirect()->route('fee_structures.index')->with('success', 'Fee structure updated successfully!');
    }

    public function edit($id) {
        $feeStructure = FeeStructure::findOrFail($id);
        $classes = Sclass::all();
        $academicYears = AcademicYear::all();
        return view('admin.fee_structures.edit', compact('feeStructure', 'classes', 'academicYears'));
    }

    public function destroy($id) {
        // If you want to keep soft deletes use ->delete(); but original code used forceDelete()
        FeeStructure::findOrFail($id)->forceDelete();
        return redirect()->route('fee_structures.index')->with('success', 'Fee structure deleted successfully!');
    }
}
