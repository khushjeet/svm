<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Receipt;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    /**
     * Show receipt (supports passing fees via request/session or loading by receipt_id).
     */
    public function index(Request $request)
    {
        // If a receipt_id is provided, fetch the saved receipt (Option C)
        if ($request->has('receipt_id')) {
            $receipt = Receipt::with('student')->find($request->receipt_id);
            if (!$receipt) {
                return redirect()->back()->with('error', 'Receipt not found.');
            }

            $student = $receipt->student ?? Student::findOrFail($request->id ?? $receipt->student_id);
            $fees = $receipt->fees ?? [];
            // pass the receipt object as well
            return view('admin.fees_collection.fees-receipt', compact('student', 'fees', 'receipt'));
        }

        // If no receipt_id, try to get fees from session (flash stored earlier)
        $feesFromSession = session('fees', null);
        if ($feesFromSession) {
            $student = Student::findOrFail($request->id);
            $fees = $feesFromSession;
            return view('admin.fees_collection.fees-receipt', compact('student', 'fees'));
        }

        // Otherwise read fees from request query (legacy)
        $student = Student::findOrFail($request->id);
        $fees = $request->input('fees', []);
        // store in session in case the user then clicks download (optional)
        session(['fees' => $fees]);

        return view('admin.fees_collection.fees-receipt', compact('student', 'fees'));
    }

    /**
     * Download receipt as PDF by receipt id (requires auth).
     * This loads the receipt from DB and shows the same blade (blade will be captured by html2pdf).
     */
    public function downloadReceipt($id)
    {
        $receipt = Receipt::with('student')->findOrFail($id);

        $student = $receipt->student;
        $fees = $receipt->fees ?? [];

        // return the same view - it will render the full receipt and your html2pdf script will capture it
        return view('admin.fees_collection.fees-receipt', compact('student', 'fees', 'receipt'));
    }
}


