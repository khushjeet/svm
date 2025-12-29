<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sclass;
use App\Models\AcademicYear;
use App\Models\FeeStructure;
use App\Models\StudentFee;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ManageFeeController extends Controller
{
    public function index(Request $request)
    {
        $classes = Sclass::all();
        $academicYears = AcademicYear::all();
        $feeTypes = FeeStructure::select('fee_type')->distinct()->get();

        // Filters
        $class = $request->input('class');
        $academicYear = $request->input('academic_year');
        $month = $request->input('month');
        $feeType = $request->input('fee_type');
        $dateType = $request->input('date_type');
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        $query = StudentFee::join('fee_structures', 'student_fees.fee_structure_id', '=', 'fee_structures.id')
            ->join('sclasses', 'fee_structures.sclass_id', '=', 'sclasses.id');

        // Filters
        if ($class) {
            $query->where('sclasses.class_name_in_number', $class);
        }

        if ($academicYear) {
            $query->where('student_fees.academic_year_id', $academicYear);
        }

        if ($month) {
            $query->whereMonth('student_fees.created_at', $month);
        }

        if ($feeType) {
            $query->where('fee_structures.fee_type', 'LIKE', "%$feeType%");
        }

        // Date Filters
        if ($dateType) {
            switch ($dateType) {
                case 'today':
                    $query->whereDate('student_fees.created_at', now());
                    break;
                case 'this_week':
                    $query->whereBetween('student_fees.created_at', [now()->startOfWeek(), now()->endOfWeek()]);
                    break;
                case 'this_month':
                    $query->whereMonth('student_fees.created_at', now()->month);
                    break;
                case 'this_year':
                    $query->whereYear('student_fees.created_at', now()->year);
                    break;
                case 'last_month':
                    $query->whereMonth('student_fees.created_at', now()->subMonth()->month);
                    break;
                case 'last_year':
                    $query->whereYear('student_fees.created_at', now()->subYear()->year);
                    break;
                case 'custom':
                    if ($startDate && $endDate) {
                        $query->whereBetween('student_fees.created_at', [$startDate, $endDate]);
                    }
                    break;
            }
        }

        // Total Amount
        $totalAmount = (clone $query)->sum('student_fees.amount');

        // Monthly Fee Grouping for Graph
        $feeByMonth = (clone $query)
            ->selectRaw('MONTH(student_fees.created_at) as month, SUM(student_fees.amount) as total')
            ->groupByRaw('MONTH(student_fees.created_at)')
            ->orderByRaw('MONTH(student_fees.created_at)')
            ->get();

        $months = [];
        $amounts = [];

        foreach ($feeByMonth as $item) {
            $months[] = date('F', mktime(0, 0, 0, $item->month, 10));
            $amounts[] = $item->total;
        }

        return view('admin.fee_structures.fee_collection', [
            'classes' => $classes,
            'academicYears' => $academicYears,
            'feeTypes' => $feeTypes,
            'months' => $months,
            'amounts' => $amounts,
            'totalAmount' => $totalAmount,
        ]);
    }
}
