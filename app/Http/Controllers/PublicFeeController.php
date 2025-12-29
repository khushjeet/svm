<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\StudentFee;
use App\Models\Sclass;
use App\Models\FeeStructure;
use Carbon\Carbon;

class PublicFeeController extends Controller
{
    /**
     * Show public fee page for scanned link / QR
     * Expected slug format: Name-Roll-YYYYMMDDHHMMSS
     */
    public function show($slug)
    {
        // simple parsing: last segment is timestamp, second last is roll, rest is name (could contain dashes)
        // split by '-' and handle variable name parts
        $parts = explode('-', $slug);

        if (count($parts) < 3) {
            abort(404, 'Invalid fee link.');
        }

        $ts = array_pop($parts);              // timestamp part
        $roll = array_pop($parts);            // roll number part
        $nameParts = $parts;                  // remaining => name parts
        $name = implode(' ', $nameParts);     // not strictly needed

        // find student by roll number or admission_number (adjust field name as required)
        $student = Student::where('roll_number', $roll)
                    ->orWhere('admission_number', $roll)
                    ->first();

        if (! $student) {
            // if not found, try URL-decoded first-last format (fallback)
            $altRoll = urldecode($roll);
            $student = Student::where('roll_number', $altRoll)->first();
        }

        if (! $student) {
            return view('public_fee.notfound', compact('slug'));
        }

        // Payment history
        $payments = StudentFee::where('student_id', $student->id)
                     ->orderBy('created_at', 'desc')
                     ->get();

        // total paid
        $totalPaid = $payments->sum('amount');

        // Compute total due: depends on how you store fee structure.
        // Example approach: sum all months for each fee type defined for student's class
        $sclass = Sclass::where('class_name_in_words', $student->class)->first();
        $totalDue = 0;
        if ($sclass) {
            $feeRows = FeeStructure::where('sclass_id', $sclass->id)->get();

            foreach ($feeRows as $fr) {
                // assume each month is numeric - sum all 12 month columns if present
                $months = ['april','may','june','july','august','september','october','november','december','january','february','march'];
                foreach ($months as $m) {
                    $val = floatval($fr->$m ?? 0);
                    $totalDue += $val;
                }
            }
        }

        // pending = due - paid (not negative)
        $pending = max(0, $totalDue - $totalPaid);

        // Optional: compute per-month pending summary or arrears by fee type — but for public view we'll show totals and history.
        return view('public_fee.show', compact('student', 'payments', 'totalPaid', 'totalDue', 'pending'));
    }
}
