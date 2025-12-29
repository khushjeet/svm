<?php
namespace App\Http\Controllers;

use App\Models\StudentFee;
use App\Models\Student;
use App\Models\AcademicYear;
use App\Models\FeeStructure;
use App\Models\Receipt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class StudentFeeController extends Controller
{
    public function index()
    {
        $studentFees = StudentFee::with(['student', 'academicYear', 'student.feeStructures'])->get();
        return view('admin.student_fees.index', compact('studentFees'));
    }

    public function create()
    {
        $students = Student::all();
        $academicYears = AcademicYear::all();
        $feeStructures = FeeStructure::all();

        return view('admin.student_fees.create', compact('students', 'academicYears', 'feeStructures'));
    }

    // public function store(Request $request)
    // {
    //     $request->validate([
    //         'academic_year_id' => 'required|exists:academic_years,id',
    //         'student_id' => 'required|exists:students,id',
    //         'class' => 'required|string',
    //         'fee_type' => 'required|string',
    //         'location_size' => 'nullable|string|max:255', // ✅ added
    //         'fee_structure_id' => 'required|exists:fee_structures,id',
    //         'amount' => 'required|numeric|min:0',
    //         'month' => 'required|string',
    //         'status' => 'required|in:Paid,Unpaid',
    //     ]);

    //     // ✅ Create with location/size included
    //     StudentFee::create([
    //         'academic_year_id' => $request->academic_year_id,
    //         'student_id' => $request->student_id,
    //         'fee_structure_id' => $request->fee_structure_id,
    //         'class' => $request->class,
    //         'fee_type' => $request->fee_type,
    //         'location_size' => $request->location_size,
    //         'amount' => $request->amount,
    //         'status' => $request->status,
    //         'month' => $request->month,
    //         'payment_mode' => $request->payment_mode ?? null,
    //         'bank_name' => $request->bank_name ?? null,
    //         'branch' => $request->branch ?? null,
    //         'check_no' => $request->check_no ?? null,
    //         'remark' => $request->remark ?? null,
    //     ]);

    //     return redirect()->route('student_fees.index')->with('success', 'Student Fee added successfully!');
    // }

    public function edit(StudentFee $studentFee)
    {
        $students = Student::all();
        $academicYears = AcademicYear::all();
        $feeStructures = FeeStructure::all();

        return view('admin.student_fees.edit', compact('studentFee', 'students', 'academicYears', 'feeStructures'));
    }

    public function update(Request $request, StudentFee $studentFee)
    {
        $request->validate([
            'academic_year_id' => 'required|exists:academic_years,id',
            'student_id' => 'required|exists:students,id',
            'class' => 'required|string',
            'fee_type' => 'required|string',
            'location_size' => 'nullable|string|max:255', // ✅ added
            'fee_structure_id' => 'required|exists:fee_structures,id',
            'amount' => 'required|numeric|min:0',
            'status' => 'required|in:Paid,Unpaid',
        ]);

        // ✅ Update with location/size
        $studentFee->update([
            'academic_year_id' => $request->academic_year_id,
            'student_id' => $request->student_id,
            'fee_structure_id' => $request->fee_structure_id,
            'class' => $request->class,
            'fee_type' => $request->fee_type,
            'location_size' => $request->location_size,
            'amount' => $request->amount,
            'status' => $request->status,
            'month' => $request->month,
            'payment_mode' => $request->payment_mode ?? null,
            'bank_name' => $request->bank_name ?? null,
            'branch' => $request->branch ?? null,
            'check_no' => $request->check_no ?? null,
            'remark' => $request->remark ?? null,
        ]);

        return redirect()->route('student_fees.index')->with('success', 'Student Fee updated successfully!');
    }

    public function destroy(StudentFee $studentFee)
    {
        $studentFee->delete();
        return redirect()->route('student_fees.index')->with('success', 'Student Fee deleted successfully!');
    }

    public function collectFee($id)
    {
        $student = Student::find($id);

        if (!$student) {
            return redirect()->back()->with('error', 'Student not found.');
        }

        return view('admin.student_fees.index', compact('student'));
    }

    public function collections($id)
    {
        $student = Student::findOrFail($id);
        $students = Student::findOrFail($id);

        if (!$student) {
            return redirect()->back()->with('error', 'Student not found.');
        }

        return view('admin.student_fees.create', compact('student', 'students'));
    }

    public function showStudentFeeForm($student_id, $academic_year_id)
    {
        $feeStructures = FeeStructure::all();

        $paidFees = StudentFee::where('student_id', $student_id)
            ->where('academic_year_id', $academic_year_id)
            ->pluck('fee_structure_id')
            ->toArray();

        return view('admin.student_fees.create', compact('feeStructures', 'student_id', 'academic_year_id', 'paidFees'));
    }




public function storeStudentFee(Request $request)
{
    $request->validate([
        'student_id' => 'required|exists:students,id',
        'academic_year_id' => 'required|exists:academic_years,id',
        'fees' => 'required|array',
    ]);

    DB::beginTransaction();
    try {
        // create StudentFee rows (your existing loop) - keep as-is
        foreach ($request->fees as $feeId => $feeData) {
            if (!isset($feeData['months']) || !is_array($feeData['months'])) {
                continue;
            }
            foreach ($feeData['months'] as $month) {
                StudentFee::create([
                    'student_id' => $request->student_id,
                    'academic_year_id' => $request->academic_year_id,
                    'class' => $request->class,
                    'fee_type' => $feeData['fee_type'],
                    'month' => ucfirst($month),
                    'amount' => \App\Models\FeeStructure::find($feeId)->$month ?? 0,
                    'payment_mode' => $request->payment_mode,
                    'bank_name' => $request->bank_name ?? null,
                    'branch' => $request->branch ?? null,
                    'check_no' => $request->check_no ?? null,
                    'remarks' => $request->remarks ?? null,
                    'fee_structure_id' => $feeId,
                ]);
            }
        }

        // compute total from $request->fees (use provided total if exists or compute)
        $total = 0;
        foreach ($request->fees as $f) {
            if (isset($f['total'])) {
                $total += floatval($f['total']);
            } else if (isset($f['months']) && is_array($f['months']) && isset($f['fee_type'])) {
                // safe fallback: sum amounts using fee_structure if available
                // But simpler: if your UI set totals, use that.
            }
        }

        // create receipt DB row
        $receipt = Receipt::create([
            'student_id' => $request->student_id,
            'admission_number' => $request->student_id ? \App\Models\Student::find($request->student_id)->admission_number ?? null : null,
            'created_by' => Auth::id(),
            'fees' => $request->fees, // will be auto-cast to JSON
            'total_amount' => $total,
            'status' => 'generated',
        ]);

        DB::commit();

        // redirect with receipt_id and student id (small URL)
        return redirect()->route('fees.receipt', [
            'id' => $request->student_id,
            'receipt_id' => $receipt->id,
        ])->with('success', 'Fees collected and receipt generated.');

    } catch (\Throwable $e) {
        DB::rollBack();
        Log::error('Failed to store student fees: '.$e->getMessage());
        return redirect()->back()->with('error', 'Failed to collect fees: '.$e->getMessage());
    }
}



    // public function storeStudentFee(Request $request)
    // {

    //     //  dd($request->all());
    //     $request->validate([
    //         'student_id' => 'required|exists:students,id',
    //         'academic_year_id' => 'required|exists:academic_years,id',
    //         'fees' => 'required|array',
    //     ]);

    //     foreach ($request->fees as $feeId => $feeData) {
    //         if (!isset($feeData['months']) || !is_array($feeData['months'])) {
    //             continue;
    //         }

    //         foreach ($feeData['months'] as $month) {
    //             StudentFee::create([
    //                 'student_id' => $request->student_id,
    //                 'academic_year_id' => $request->academic_year_id,
    //                 'class' => $request->class,
    //                 'fee_type' => $feeData['fee_type'],
    //                 'location_size' => $feeData['location_size'] ?? null, // ✅ added
    //                 'month' => ucfirst($month),
    //                 'amount' => FeeStructure::find($feeId)->$month ?? 0,
    //                 'payment_mode' => $request->payment_mode,
    //                 'bank_name' => $request->bank_name ?? null,
    //                 'branch' => $request->branch ?? null,
    //                 'check_no' => $request->check_no ?? null,
    //                 'remarks' => $request->remarks ?? null,
    //                 'fee_structure_id' => $feeId,
    //                 'status' => 'Paid', // default
    //             ]);
    //         }
    //     }

    //     $student = Student::findOrFail($request->student_id);

    //     // Redirect to receipt page
    //     return redirect()->route('fees.receipt', [
    //         'id' => $student->id,
    //         'download' => $student->admission_number,
    //         'fees' => $request->fees,
    //     ]);
    // }


//     public function store(Request $request)
// {
//     $data = $request->validate([
//         'student_id' => 'required|integer|exists:students,id',
//         'academic_year_id' => 'required|integer',
//         'class' => 'nullable|string',
//         'fees' => 'required|array',
//         'payment_mode' => 'nullable|string',
//         'bank_name' => 'nullable|string',
//         'branch' => 'nullable|string',
//         'check_no' => 'nullable|string',
//         'remark' => 'nullable|string',
//         'total_amount' => 'nullable|numeric',
//     ]);

//     $fees = $request->input('fees', []);
//     $studentId = $data['student_id'];

//     DB::beginTransaction();
//     try {
//         $grandTotalCalculated = 0;

//         foreach ($fees as $structureKey => $feeBlock) {
//             // Normalize
//             $feeType = $feeBlock['fee_type'] ?? null;
//             $locationSize = $feeBlock['location_size'] ?? null;
//             $months = isset($feeBlock['months']) && is_array($feeBlock['months']) ? array_values($feeBlock['months']) : [];
//             $amounts = isset($feeBlock['amounts']) && is_array($feeBlock['amounts']) ? array_values($feeBlock['amounts']) : [];
//             $rowTotal = isset($feeBlock['total']) ? floatval($feeBlock['total']) : null;

//             // Clean months: remove empty or invalid 'on' placeholders added by bad client
//             $monthsClean = array_values(array_filter(array_map(function($m){
//                 $m = is_string($m) ? trim(strtolower($m)) : '';
//                 if ($m === '' || $m === 'on') return null;
//                 return $m;
//             }, $months)));

//             // if amounts array exists, sanitize numeric values
//             $amountsClean = array_map(function($a){ return is_numeric($a) ? floatval($a) : 0.0; }, $amounts);

//             // Decide how to interpret:
//             $mCount = count($monthsClean);
//             $aCount = count($amountsClean);

//             if ($mCount === 0) {
//                 // No months provided -> treat as single summary row (use total or sum of amounts)
//                 $amountToUse = ($rowTotal !== null) ? $rowTotal : array_sum($amountsClean);
//                 if ($amountToUse <= 0) {
//                     // nothing to insert for this fee type
//                     continue;
//                 }

//                 // Insert single row with month = null (or 'N/A')
//                 \App\Models\StudentFee::create([
//                     'student_id' => $studentId,
//                     'fee_structure_id' => is_numeric($structureKey) ? intval($structureKey) : null,
//                     'fee_type' => $feeType,
//                     'location_size' => $locationSize,
//                     'month' => null,
//                     'amount' => $amountToUse,
//                     'total' => $amountToUse,
//                     'payment_mode' => $data['payment_mode'] ?? null,
//                     'remark' => $data['remark'] ?? null,
//                 ]);

//                 $grandTotalCalculated += $amountToUse;
//                 continue;
//             }

//             // If number of amounts >= months -> pair 1:1
//             if ($aCount >= $mCount && $aCount > 0) {
//                 for ($i = 0; $i < $mCount; $i++) {
//                     $m = $monthsClean[$i];
//                     $amt = isset($amountsClean[$i]) ? $amountsClean[$i] : 0.0;
//                     if ($amt <= 0) continue; // skip zero amounts if you want
//                     \App\Models\StudentFee::create([
//                         'student_id' => $studentId,
//                         'fee_structure_id' => is_numeric($structureKey) ? intval($structureKey) : null,
//                         'fee_type' => $feeType,
//                         'location_size' => $locationSize,
//                         'month' => $m,
//                         'amount' => $amt,
//                         'total' => $amt,
//                         'payment_mode' => $data['payment_mode'] ?? null,
//                         'remark' => $data['remark'] ?? null,
//                     ]);
//                     $grandTotalCalculated += $amt;
//                 }
//                 continue;
//             }

//             // If amountsCount == 1 and monthsCount > 1:
//             // Common scenario in your dd: user selected same month duplicated, but only one amount exists.
//             // In that case repeat that amount for each month OR (better) use fee['total'] to allocate.
//             if ($aCount === 1 && $mCount >= 1) {
//                 $singleAmt = $amountsClean[0];
//                 // Prefer using rowTotal if present (sum) — else distribute single amount to months
//                 if ($rowTotal !== null && is_numeric($rowTotal)) {
//                     // If rowTotal equals the singleAmt then likely singleAmt is already sum for all months.
//                     // We'll insert a single summary row (month list collapsed) to avoid duplicate rows.
//                     // Insert ONE row with month = comma-separated unique months and amount = rowTotal
//                     $uniqueMonths = array_values(array_unique($monthsClean));
//                     \App\Models\StudentFee::create([
//                         'student_id' => $studentId,
//                         'fee_structure_id' => is_numeric($structureKey) ? intval($structureKey) : null,
//                         'fee_type' => $feeType,
//                         'location_size' => $locationSize,
//                         'month' => implode(',', $uniqueMonths), // or store null and use separate table
//                         'amount' => floatval($rowTotal),
//                         'total' => floatval($rowTotal),
//                         'payment_mode' => $data['payment_mode'] ?? null,
//                         'remark' => $data['remark'] ?? null,
//                     ]);
//                     $grandTotalCalculated += floatval($rowTotal);
//                 } else {
//                     // No rowTotal — repeat singleAmt for each month (if that's desired)
//                     foreach ($monthsClean as $m) {
//                         \App\Models\StudentFee::create([
//                             'student_id' => $studentId,
//                             'fee_structure_id' => is_numeric($structureKey) ? intval($structureKey) : null,
//                             'fee_type' => $feeType,
//                             'location_size' => $locationSize,
//                             'month' => $m,
//                             'amount' => $singleAmt,
//                             'total' => $singleAmt,
//                             'payment_mode' => $data['payment_mode'] ?? null,
//                             'remark' => $data['remark'] ?? null,
//                         ]);
//                         $grandTotalCalculated += $singleAmt;
//                     }
//                 }
//                 continue;
//             }

//             // amountsCount < monthsCount and >1 (partial amounts) -> pair first aCount months, remaining months get 0
//             if ($aCount > 0 && $aCount < $mCount) {
//                 for ($i = 0; $i < $mCount; $i++) {
//                     $m = $monthsClean[$i];
//                     $amt = ($i < $aCount) ? $amountsClean[$i] : 0.0;
//                     \App\Models\StudentFee::create([
//                         'student_id' => $studentId,
//                         'fee_structure_id' => is_numeric($structureKey) ? intval($structureKey) : null,
//                         'fee_type' => $feeType,
//                         'location_size' => $locationSize,
//                         'month' => $m,
//                         'amount' => $amt,
//                         'total' => $amt,
//                         'payment_mode' => $data['payment_mode'] ?? null,
//                         'remark' => $data['remark'] ?? null,
//                     ]);
//                     $grandTotalCalculated += $amt;
//                 }
//                 continue;
//             }

//             // Fallback: if nothing matched insert a summary if rowTotal > 0
//             if ($rowTotal !== null && floatval($rowTotal) > 0) {
//                 \App\Models\StudentFee::create([
//                     'student_id' => $studentId,
//                     'fee_structure_id' => is_numeric($structureKey) ? intval($structureKey) : null,
//                     'fee_type' => $feeType,
//                     'location_size' => $locationSize,
//                     'month' => implode(',', array_unique($monthsClean)),
//                     'amount' => floatval($rowTotal),
//                     'total' => floatval($rowTotal),
//                     'payment_mode' => $data['payment_mode'] ?? null,
//                     'remark' => $data['remark'] ?? null,
//                 ]);
//                 $grandTotalCalculated += floatval($rowTotal);
//             }
//         }

//         DB::commit();

//         // Optionally compare computed total vs posted total
//         $postedTotal = isset($data['total_amount']) ? floatval($data['total_amount']) : null;
//         if ($postedTotal !== null && abs($postedTotal - $grandTotalCalculated) > 0.01) {
//             // log mismatch for later debugging
//             Log::warning("Fee total mismatch for student {$studentId}: posted={$postedTotal}, computed={$grandTotalCalculated}");
//         }

//         return redirect()->route('fees.index')->with('success','Fees recorded successfully.');
//     } catch (\Throwable $e) {
//         DB::rollBack();
//         Log::error('Failed saving fees: '.$e->getMessage());
//         return back()->withInput()->withErrors(['msg' => 'Failed to save fees.']);
//     }
// }

}
