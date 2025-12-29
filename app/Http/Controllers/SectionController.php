<?php

namespace App\Http\Controllers;

use App\Models\Section;
use Illuminate\Http\Request;
class SectionController extends Controller
{
    public function index()
    {
        $sections = Section::all();
        return view('admin.sections.index', compact('sections'));
    }

    public function create()
    {
        return view('admin.sections.create');
    }

    public function store(Request $request)
    {
        $request->validate(['name' => 'required|unique:sections']);
        Section::create($request->all());
        return redirect()->route('sections.index')->with('success', 'Section added successfully.');
    }

    public function edit(Section $section)
    {
        return view('admin.sections.edit', compact('section'));
    }

    public function update(Request $request, Section $section)
    {
        $request->validate(['name' => 'required|unique:sections,name,' . $section->id]);
        $section->update($request->all());
        return redirect()->route('sections.index')->with('success', 'Section updated successfully.');
    }

    public function destroy(Section $section)
    {
        $section->delete();
        return redirect()->route('sections.index')->with('success', 'Section deleted successfully.');
    }
}
