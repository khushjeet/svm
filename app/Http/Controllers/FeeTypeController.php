<?php
namespace App\Http\Controllers;

use App\Models\FeeType;
use App\Http\Requests\StoreFeeTypeRequest;

class FeeTypeController extends Controller
{
    public function index()
    {
        $feeTypes = FeeType::all();
        return view('admin.fee_types.index', compact('feeTypes'));
    }

    public function create()
    {
        return view('admin.fee_types.create');
    }

    public function store(StoreFeeTypeRequest $request)
    {
        FeeType::create($request->validated());
        return redirect()->route('fee_types.index')->with('success', 'Fee type created successfully.');
    }

    public function edit(FeeType $feeType)
    {
        return view('admin.fee_types.edit', compact('feeType'));
    }

    public function update(StoreFeeTypeRequest $request, FeeType $feeType)
    {
        $feeType->update($request->validated());
        return redirect()->route('fee_types.index')->with('success', 'Fee type updated successfully.');
    }

    public function destroy(FeeType $feeType)
    {
        $feeType->delete();
        return redirect()->route('fee_types.index')->with('success', 'Fee type deleted successfully.');
    }
}
