<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AcademicYear;

class AcademicYearController extends Controller {
    public function index() {
        $academicYears = AcademicYear::all(); // Change variable name to $academicYears
        return view('admin.academic_years.index', compact('academicYears')); // Pass correct variable
    }


    public function create() {
        return view('admin.academic_years.create');
    }

    public function store(Request $request) {
        $request->validate(['year' => 'required|unique:academic_years,year']);

        AcademicYear::create($request->all());

        return redirect()->route('academic_years.index')->with('success', 'Academic Year updated successfully.');

    }

    public function edit($id) {
        $academicYear = AcademicYear::findOrFail($id); // Rename variable to $academicYear
        return view('admin.academic_years.edit', compact('academicYear'));
    }


    public function update(Request $request, $id) {
        $request->validate(['year' => 'required|unique:academic_years,year,' . $id]);

        $year = AcademicYear::findOrFail($id);
        $year->update($request->all());

        return redirect()->route('academic_years.index')->with('success', 'Academic Year updated successfully.');

    }

    public function destroy($id) {
        AcademicYear::findOrFail($id)->delete();
        return redirect()->route('academic_years.index')->with('success', 'Academic Year deleted successfully.');
    }
}
