<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\Loan;
use App\Models\Repayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $period = $request->input('period', 'all');
        [$startDate, $endDate] = $this->getDateRangeNew($period);

        // Current period statistics
        $totalMembers = Member::whereDate('created_at', '>=', $startDate->toDateString())
                              ->whereDate('created_at', '<=', $endDate->toDateString())
                              ->count();
        $activeLoans = Loan::where('status', 'active')
                           ->whereDate('created_at', '>=', $startDate->toDateString())
                           ->whereDate('created_at', '<=', $endDate->toDateString())
                           ->count();
        $totalRepaid = Repayment::whereDate('payment_date', '>=', $startDate->toDateString())
                                ->whereDate('payment_date', '<=', $endDate->toDateString())
                                ->sum('amount') ?? 0;
        $totalDisbursed = Loan::whereDate('start_date', '>=', $startDate->toDateString())
                              ->whereDate('start_date', '<=', $endDate->toDateString())
                              ->sum('principal') ?? 0;
        $totalInterest = Loan::whereDate('start_date', '>=', $startDate->toDateString())
                             ->whereDate('start_date', '<=', $endDate->toDateString())
                             ->sum(\DB::raw('principal * interest_rate / 100')) ?? 0;
        $outstanding = ($totalDisbursed + $totalInterest) - $totalRepaid;
        
        // Calculate growth percentage compared to previous period
        $previousStartDate = $this->getPreviousPeriodStart($period, $startDate);
        $previousEndDate = $startDate->clone()->subSecond();
        
        $previousMembers = Member::whereDate('created_at', '>=', $previousStartDate->toDateString())
                                  ->whereDate('created_at', '<=', $previousEndDate->toDateString())
                                  ->count();
        $previousActiveLoans = Loan::where('status', 'active')
                                   ->whereDate('created_at', '>=', $previousStartDate->toDateString())
                                   ->whereDate('created_at', '<=', $previousEndDate->toDateString())
                                   ->count();
        $previousRepaid = Repayment::whereDate('payment_date', '>=', $previousStartDate->toDateString())
                                   ->whereDate('payment_date', '<=', $previousEndDate->toDateString())
                                   ->sum('amount') ?? 0;
        
        // Calculate growth percentages
        $memberGrowth = $previousMembers > 0 ? (($totalMembers - $previousMembers) / $previousMembers * 100) : ($totalMembers > 0 ? 100 : 0);
        $activeLoansGrowth = $previousActiveLoans > 0 ? (($activeLoans - $previousActiveLoans) / $previousActiveLoans * 100) : ($activeLoans > 0 ? 100 : 0);
        $repaidGrowth = $previousRepaid > 0 ? (($totalRepaid - $previousRepaid) / $previousRepaid * 100) : ($totalRepaid > 0 ? 100 : 0);

        // Additional stats for other sections
        $completedLoans = Loan::where('status', 'completed')
                              ->whereDate('created_at', '>=', $startDate->toDateString())
                              ->whereDate('created_at', '<=', $endDate->toDateString())
                              ->count();
        $defaultedLoans = Loan::where('status', 'defaulted')
                              ->whereDate('created_at', '>=', $startDate->toDateString())
                              ->whereDate('created_at', '<=', $endDate->toDateString())
                              ->count();
        $totalLoans = $activeLoans + $completedLoans + $defaultedLoans;
        
        // Legacy date range for charts
        $now = now();
        $legacyDateRange = match($period) {
            'daily' => [now()->startOfDay(), now()->endOfDay()],
            'weekly' => [now()->startOfWeek(), now()->endOfWeek()],
            'monthly' => [now()->startOfMonth(), now()->endOfMonth()],
            default => [now()->subYears(10), now()],
        };

        // Loan status breakdown
        $loanStatusData = [
            'active' => $activeLoans,
            'completed' => $completedLoans,
            'defaulted' => $defaultedLoans,
        ];

        // Monthly growth data
        $monthlyGrowth = Member::whereBetween('created_at', $legacyDateRange)
            ->selectRaw('DATE_FORMAT(created_at, "%b") as month, COUNT(*) as count')
            ->groupByRaw('DATE_FORMAT(created_at, "%b")')
            ->orderByRaw('MONTH(created_at)')
            ->pluck('count', 'month')
            ->toArray();

        // Repayment trends
        $repaymentTrends = Repayment::whereBetween('created_at', $legacyDateRange)
            ->selectRaw('DATE_FORMAT(created_at, "%b") as month, SUM(amount) as total')
            ->groupByRaw('DATE_FORMAT(created_at, "%b")')
            ->orderByRaw('MONTH(created_at)')
            ->pluck('total', 'month')
            ->toArray();

        // Cash flow data
        $cashFlowData = [
            'labels' => array_keys($monthlyGrowth),
            'lentData' => array_values($monthlyGrowth),
            'collectedData' => array_values($repaymentTrends),
        ];

        // Top workstations by total disbursed
        $topWorkstations = DB::table('loans')
            ->join('members', 'loans.member_id', '=', 'members.id')
            ->join('workstations', 'members.workstation_id', '=', 'workstations.id')
            ->whereBetween('loans.created_at', $legacyDateRange)
            ->selectRaw('workstations.name, SUM(loans.principal) as total')
            ->groupBy('workstations.id', 'workstations.name')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        $workstationLabels = $topWorkstations->pluck('name')->toArray();
        $workstationData = $topWorkstations->pluck('total')->toArray();

        // Default rate calculation
        $defaultedCount = $defaultedLoans;
        $nonDefaultedCount = $totalLoans - $defaultedLoans;

        // Recent loans
        $recentLoans = Loan::with('member')
            ->latest('created_at')
            ->limit(5)
            ->get();

        // Recent repayments
        $recentRepayments = Repayment::with('loan.member')
            ->latest('created_at')
            ->limit(5)
            ->get();

        return view('dashboard', [
            'period' => $period,
            'totalMembers' => $totalMembers,
            'activeLoans' => $activeLoans,
            'totalLoans' => $totalLoans,
            'totalDisbursed' => $totalDisbursed,
            'totalInterest' => $totalInterest,
            'totalRepaid' => $totalRepaid,
            'outstanding' => $outstanding,
            'outstandingAmount' => $outstanding,
            'completedLoans' => $completedLoans,
            'defaultedLoans' => $defaultedLoans,
            'loanStatusData' => $loanStatusData,
            'cashFlowData' => $cashFlowData,
            'monthlyGrowth' => $monthlyGrowth,
            'repaymentTrends' => $repaymentTrends,
            'workstationLabels' => $workstationLabels,
            'workstationData' => $workstationData,
            'defaultedCount' => $defaultedCount,
            'nonDefaultedCount' => $nonDefaultedCount,
            'recentLoans' => $recentLoans,
            'recentRepayments' => $recentRepayments,
            'memberGrowth' => $memberGrowth,
            'activeLoansGrowth' => $activeLoansGrowth,
            'repaidGrowth' => $repaidGrowth,
        ]);
    }

    private function getDateRangeNew(string $period): array
    {
        $now = Carbon::now();
        switch ($period) {
            case 'daily': 
                return [$now->clone()->startOfDay(), $now->clone()->endOfDay()];
            case 'weekly': 
                return [$now->clone()->startOfWeek(), $now->clone()->endOfWeek()];
            case 'monthly': 
                return [$now->clone()->startOfMonth(), $now->clone()->endOfMonth()];
            default: 
                return [Carbon::create(2000, 1, 1)->startOfDay(), $now->clone()->endOfDay()];
        }
    }

    private function getPreviousPeriodStart(string $period, Carbon $currentStart): Carbon
    {
        switch ($period) {
            case 'daily':
                return $currentStart->clone()->subDay();
            case 'weekly':
                return $currentStart->clone()->subWeek();
            case 'monthly':
                return $currentStart->clone()->subMonth();
            default:
                return Carbon::create(2000, 1, 1);
        }
    }
}
