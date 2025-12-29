<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ReceiptController extends Controller
{
    public function receipt(Request $request)
{
    $student = \App\Models\Student::findOrFail($request->id);

    $receipt = null;
    if ($request->has('receipt_id')) {
        $receipt = \App\Models\Receipt::with('student')->findOrFail($request->receipt_id);
        $fees = $receipt->fees; // already decoded as array because of cast
    } else {
        // fallback: try session or previous behavior (if needed)
        $fees = session('receipt_fees', []);
    }

    return view('fees.receipt', compact('student', 'fees', 'receipt'));
}

}
