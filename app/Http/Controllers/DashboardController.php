<?php

namespace App\Http\Controllers;

use App\Models\FeeStructure;
use App\Models\Sclass;
use App\Models\Student;
use App\Models\StudentFee;
use App\Models\Expense;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class DashboardController extends Controller
{
    public function dashboard()
    {
        $startDate = '2025-04-01';
        $endDate = now()->format('Y-m-d');

        $totalFee = $this->calculateTotalFee($startDate, $endDate);
        $paidFee = $this->calculatePaidFee($startDate, $endDate);
        $unpaidFee = $totalFee - $paidFee;
        $percentageIncrease = $totalFee > 0 ? ($paidFee / $totalFee) * 100 : 0;

        // Total students
        $currentTotal = Student::count();
        $twentyDaysAgo = Carbon::now()->subDays(20);
        $pastTotal = Student::where('created_at', '<=', $twentyDaysAgo)->count();
        $studentIncreasePercent = $pastTotal > 0 ? (($currentTotal - $pastTotal) / $pastTotal) * 100 : 0;

        // New students in last 25 days
        $pastDate = Carbon::now()->subDays(25);
        $newStudents = Student::where('created_at', '>=', $pastDate)->count();
        $oldStudents = Student::where('created_at', '<', $pastDate)->count();
        $newStudentIncrease = $oldStudents > 0 ? ($newStudents / $oldStudents) * 100 : 0;

        // Total class
        $totalSclass = Sclass::count();

        // Expenses in last 30 days
        $expenseFromDate = Carbon::now()->subDays(30)->startOfDay();
        $expenseToDate = Carbon::now()->endOfDay();
        $totalExpenses = Expense::whereBetween('created_at', [$expenseFromDate, $expenseToDate])->sum('amount');

        // Remaining = Paid - Expenses
        $remainingAmount = $paidFee - $totalExpenses;

        // Fee growth in last 30 days
        $thirtyDaysAgo = Carbon::now()->subDays(30);
        $recentFees = StudentFee::where('created_at', '>=', $thirtyDaysAgo)->sum('amount');
        $oldFees = StudentFee::where('created_at', '<', $thirtyDaysAgo)->sum('amount');
        $recentFeePercent = $oldFees > 0 ? ($recentFees / $oldFees) * 100 : 0;

        return view('dashboard', compact(
            'totalFee',
            'paidFee',
            'unpaidFee',
            'percentageIncrease',
            'currentTotal',
            'studentIncreasePercent',
            'newStudents',
            'newStudentIncrease',
            'totalSclass',
            'totalExpenses',
            'expenseFromDate',
            'expenseToDate',
            'remainingAmount',
            'recentFeePercent'
        ));
    }

    public function calculateTotalFee($startDate, $endDate, $feeType = null)
    {
        $start = Carbon::parse($startDate)->startOfMonth();
        $end = Carbon::parse($endDate)->endOfMonth();

        $students = Student::with('sclass')->get();
        $totalFee = 0;

        $monthMap = [
            1 => 'january', 2 => 'february', 3 => 'march',
            4 => 'april', 5 => 'may', 6 => 'june',
            7 => 'july', 8 => 'august', 9 => 'september',
            10 => 'october', 11 => 'november', 12 => 'december',
        ];

        $feeStructures = FeeStructure::when($feeType, fn ($q) => $q->where('fee_types', $feeType))
            ->get()
            ->keyBy('sclass_id');

        foreach ($students as $student) {
            if ($student->is_exempted ?? false) continue;

            $classModel = $student->sclass;
            if (!$classModel) {
                Log::warning("❌ Student {$student->id} has no class.");
                continue;
            }

            $feeRecord = $feeStructures[$classModel->id] ?? null;
            if (!$feeRecord) {
                Log::warning("❌ No fee record for class ID {$classModel->id}");
                continue;
            }

            $joinDate = Carbon::parse($student->admission_date)->startOfMonth();
            $effectiveStart = $joinDate->greaterThan($start) ? $joinDate : $start;

            $monthPointer = $effectiveStart->copy();
            $studentFee = 0;

            while ($monthPointer <= $end) {
                $monthName = $monthMap[(int) $monthPointer->format('n')];
                $monthlyFee = (float) ($feeRecord->$monthName ?? 0);
                $studentFee += $monthlyFee;
                $monthPointer->addMonth();
            }

            $totalFee += $studentFee;
        }

        return $totalFee;
    }

    public function calculatePaidFee($startDate = null, $endDate = null): float
    {
        $query = StudentFee::where('status', 'Paid');

        if ($startDate && $endDate) {
            $query->whereBetween('created_at', [
                Carbon::parse($startDate)->startOfDay(),
                Carbon::parse($endDate)->endOfDay()
            ]);
        }

        return (float) $query->sum('amount');
    }

    public function getPaidFeeHistoryChartData()
    {
        $data = StudentFee::selectRaw('DATE(created_at) as date, COUNT(id) as count')
            ->where('status', 'Paid')
            ->whereBetween('created_at', [Carbon::now()->subDays(30), Carbon::now()])
            ->groupBy('date')
            ->orderBy('date', 'ASC')
            ->get();

        return response()->json($data);
    }
}
