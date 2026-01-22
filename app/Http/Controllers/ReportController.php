<?php

namespace App\Http\Controllers;

use App\Models\Workstation;
use App\Models\Loan;
use App\Models\Repayment;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Carbon;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $period = $request->input('period', 'all');
        [$startDate, $endDate] = $this->getDateRange($period);

        // Current period statistics
        $totalMembers = \App\Models\Member::whereDate('created_at', '>=', $startDate->toDateString())
                                          ->whereDate('created_at', '<=', $endDate->toDateString())
                                          ->count();
        $totalLoans = Loan::whereDate('created_at', '>=', $startDate->toDateString())
                          ->whereDate('created_at', '<=', $endDate->toDateString())
                          ->count();
        $totalDisbursed = Loan::whereDate('start_date', '>=', $startDate->toDateString())
                              ->whereDate('start_date', '<=', $endDate->toDateString())
                              ->sum('principal') ?? 0;
        $totalRepaid = Repayment::whereDate('payment_date', '>=', $startDate->toDateString())
                                ->whereDate('payment_date', '<=', $endDate->toDateString())
                                ->sum('amount') ?? 0;
        $activeLoans = Loan::where('status', 'active')
                           ->whereDate('created_at', '>=', $startDate->toDateString())
                           ->whereDate('created_at', '<=', $endDate->toDateString())
                           ->count();
        $completedLoans = Loan::where('status', 'completed')
                              ->whereDate('created_at', '>=', $startDate->toDateString())
                              ->whereDate('created_at', '<=', $endDate->toDateString())
                              ->count();
        $defaultedLoans = Loan::where('status', 'defaulted')
                              ->whereDate('created_at', '>=', $startDate->toDateString())
                              ->whereDate('created_at', '<=', $endDate->toDateString())
                              ->count();
        
        // Calculate portfolio metrics for period
        $totalInterest = Loan::whereDate('start_date', '>=', $startDate->toDateString())
                             ->whereDate('start_date', '<=', $endDate->toDateString())
                             ->sum(\DB::raw('principal * interest_rate / 100')) ?? 0;
        $outstanding = ($totalDisbursed + $totalInterest) - $totalRepaid;
        
        // Calculate growth percentage compared to previous period
        $previousStartDate = $this->getPreviousPeriodStart($period, $startDate);
        $previousEndDate = $startDate->clone()->subSecond();
        
        $previousMembers = \App\Models\Member::whereDate('created_at', '>=', $previousStartDate->toDateString())
                                              ->whereDate('created_at', '<=', $previousEndDate->toDateString())
                                              ->count();
        $previousLoans = Loan::whereDate('created_at', '>=', $previousStartDate->toDateString())
                             ->whereDate('created_at', '<=', $previousEndDate->toDateString())
                             ->count();
        $previousRepaid = Repayment::whereDate('payment_date', '>=', $previousStartDate->toDateString())
                                   ->whereDate('payment_date', '<=', $previousEndDate->toDateString())
                                   ->sum('amount') ?? 0;
        $previousActiveLoans = Loan::where('status', 'active')
                                   ->whereDate('created_at', '>=', $previousStartDate->toDateString())
                                   ->whereDate('created_at', '<=', $previousEndDate->toDateString())
                                   ->count();
        
        // Calculate growth percentages
        $memberGrowth = $previousMembers > 0 ? (($totalMembers - $previousMembers) / $previousMembers * 100) : ($totalMembers > 0 ? 100 : 0);
        $loanGrowth = $previousLoans > 0 ? (($totalLoans - $previousLoans) / $previousLoans * 100) : ($totalLoans > 0 ? 100 : 0);
        $repaidGrowth = $previousRepaid > 0 ? (($totalRepaid - $previousRepaid) / $previousRepaid * 100) : ($totalRepaid > 0 ? 100 : 0);
        $activeLoansGrowth = $previousActiveLoans > 0 ? (($activeLoans - $previousActiveLoans) / $previousActiveLoans * 100) : ($activeLoans > 0 ? 100 : 0);

        // Recent loans
        $recentLoans = Loan::with('member')->latest()->take(10)->get();
        
        // Recent repayments
        $recentRepayments = Repayment::with('loan.member')->latest('payment_date')->take(10)->get();

        return view('reports.index', compact(
            'totalMembers',
            'totalLoans',
            'totalDisbursed',
            'totalRepaid',
            'activeLoans',
            'completedLoans',
            'defaultedLoans',
            'totalInterest',
            'outstanding',
            'recentLoans',
            'recentRepayments',
            'period',
            'memberGrowth',
            'loanGrowth',
            'repaidGrowth',
            'activeLoansGrowth'
        ));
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

    public function workstationReport(Request $request)
    {
        $period = $request->input('period', 'all');
        [$startDate, $endDate] = $this->getDateRange($period);

        $workstationReports = Workstation::withCount('members as total_members')
            ->withSum(['loans as total_loan_amount' => function ($query) use ($startDate, $endDate) {
                $query->whereDate('start_date', '>=', $startDate->toDateString())
                      ->whereDate('start_date', '<=', $endDate->toDateString());
            }], 'principal')
            ->get();

        $title = 'Workstation Report' . ($period !== 'all' ? ' - ' . ucfirst($period) : ' - All Time');

        if ($request->has('export')) {
            if ($request->get('export') === 'pdf') {
                $pdf = Pdf::loadView('reports.pdf.workstation', ['workstationReports' => $workstationReports, 'title' => $title]);
                return $pdf->download('workstation-report-' . date('Y-m-d') . '.pdf');
            }
            if ($request->get('export') === 'csv') {
                return $this->streamWorkstationCsv($workstationReports);
            }
        }

        return view('reports.workstation', ['workstationReports' => $workstationReports, 'period' => $period, 'title' => $title]);
    }

    public function repaymentReport(Request $request)
    {
        $period = $request->input('period', 'all');
        [$startDate, $endDate] = $this->getDateRange($period);

        $repayments = Repayment::with('loan.member')
            ->whereDate('payment_date', '>=', $startDate->toDateString())
            ->whereDate('payment_date', '<=', $endDate->toDateString())
            ->latest('payment_date')
            ->get();

        $title = 'Repayment Report' . ($period !== 'all' ? ' - ' . ucfirst($period) : ' - All Time');

        if ($request->has('export')) {
            if ($request->get('export') === 'pdf') {
                $pdf = Pdf::loadView('reports.pdf.repayment', ['repayments' => $repayments, 'title' => $title]);
                return $pdf->download('repayment-report-' . date('Y-m-d') . '.pdf');
            }
            if ($request->get('export') === 'csv') {
                return $this->streamRepaymentCsv($repayments);
            }
        }

        return view('reports.repayment', ['repayments' => $repayments, 'period' => $period, 'title' => $title]);
    }

    public function loanDisbursalReport(Request $request)
    {
        $period = $request->input('period', 'all');
        [$startDate, $endDate] = $this->getDateRange($period);

        $loans = Loan::with('member.workstation')
            ->whereDate('start_date', '>=', $startDate->toDateString())
            ->whereDate('start_date', '<=', $endDate->toDateString())
            ->latest('start_date')
            ->get();

        $title = 'Loan Disbursal Report' . ($period !== 'all' ? ' - ' . ucfirst($period) : ' - All Time');

        if ($request->has('export')) {
            if ($request->get('export') === 'pdf') {
                $pdf = Pdf::loadView('reports.pdf.loan_disbursal', ['loans' => $loans, 'title' => $title]);
                return $pdf->download('loan-disbursal-report-' . date('Y-m-d') . '.pdf');
            }
            if ($request->get('export') === 'csv') {
                return $this->streamLoanDisbursalCsv($loans);
            }
        }

        return view('reports.loan_disbursal', ['loans' => $loans, 'period' => $period, 'title' => $title]);
    }

    private function getDateRange(string $period): array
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

    private function streamWorkstationCsv($data): StreamedResponse
    {
        $fileName = 'workstation-report-' . date('Y-m-d') . '.csv';
        $headers = ['Content-Type' => 'text/csv', 'Content-Disposition' => 'attachment; filename="' . $fileName . '"'];
        $callback = function () use ($data) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Workstation', 'Total Members', 'Total Loan Amount (TZS)']);
            foreach ($data as $report) {
                fputcsv($file, [$report->name, $report->total_members, number_format($report->total_loan_amount ?? 0, 2)]);
            }
            fclose($file);
        };
        return new StreamedResponse($callback, 200, $headers);
    }

    private function streamRepaymentCsv($data): StreamedResponse
    {
        $fileName = 'repayment-report-' . date('Y-m-d') . '.csv';
        $headers = ['Content-Type' => 'text/csv', 'Content-Disposition' => 'attachment; filename="' . $fileName . '"'];
        $callback = function () use ($data) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Payment Date', 'Member Name', 'Loan ID', 'Amount (TZS)']);
            foreach ($data as $repayment) {
                fputcsv($file, [$repayment->payment_date, $repayment->loan->member->full_name ?? 'N/A', $repayment->loan_id, number_format($repayment->amount, 2)]);
            }
            fclose($file);
        };
        return new StreamedResponse($callback, 200, $headers);
    }

    private function streamLoanDisbursalCsv($data): StreamedResponse
    {
        $fileName = 'loan-disbursal-report-' . date('Y-m-d') . '.csv';
        $headers = ['Content-Type' => 'text/csv', 'Content-Disposition' => 'attachment; filename="' . $fileName . '"'];
        $callback = function () use ($data) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Disbursal Date', 'Member Name', 'Workstation', 'Principal Amount (TZS)']);
            foreach ($data as $loan) {
                fputcsv($file, [$loan->start_date, $loan->member->full_name ?? 'N/A', $loan->member->workstation->name ?? 'N/A', number_format($loan->principal, 2)]);
            }
            fclose($file);
        };
        return new StreamedResponse($callback, 200, $headers);
    }
}
