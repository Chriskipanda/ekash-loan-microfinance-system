<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\Member;
use App\Models\Repayment;
use Illuminate\Http\Request;

class RepaymentController extends Controller
{
    /**
     * Display a listing of all repayments with search functionality.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $query = Repayment::with('loan.member')->orderByDesc('created_at');

        if ($search) {
            $query->whereHas('loan.member', function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('phone_number', 'like', "%{$search}%");
            })->orWhereHas('loan', function ($q) use ($search) {
                $q->where('id', 'like', "%{$search}%");
            });
        }

        $repayments = $query->paginate(10);

        return view('repayments.index', compact('repayments', 'search'));
    }

    /**
     * Search members for repayment recording.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function searchMembers(Request $request)
    {
        $search = trim($request->input('query', ''));
        
        if (strlen($search) < 1) {
            return response()->json([]);
        }

        $members = Member::with('loans')
            ->where(function ($q) use ($search) {
                $q->whereRaw('LOWER(full_name) LIKE ?', ["%".strtolower($search)."%"])
                  ->orWhereRaw('LOWER(phone_number) LIKE ?', ["%".strtolower($search)."%"])
                  ->orWhereRaw('LOWER(place_of_duty) LIKE ?', ["%".strtolower($search)."%"])
                  ->orWhereRaw('LOWER(check_number) LIKE ?', ["%".strtolower($search)."%"]);
            })
            ->limit(10)
            ->get()
            ->map(function ($member) {
                return [
                    'id' => $member->id,
                    'name' => $member->full_name,
                    'phone' => $member->phone_number,
                    'loans' => $member->loans()->where('status', 'active')->get()->map(function ($loan) {
                        // Calculate outstanding balance
                        $interest = ($loan->principal * $loan->interest_rate) / 100;
                        $totalAmount = $loan->principal + $interest;
                        $paidAmount = $loan->repayments()->sum('amount');
                        $outstanding = max(0, $totalAmount - $paidAmount);
                        
                        return [
                            'id' => $loan->id,
                            'principal' => $loan->principal,
                            'interest_rate' => $loan->interest_rate,
                            'outstanding' => $outstanding,
                            'total_amount' => $totalAmount,
                            'paid_amount' => $paidAmount,
                        ];
                    }),
                ];
            });

        return response()->json($members);
    }

    /**
     * Display repayments and loans for a specific member.
     *
     * @param  \App\Models\Member  $member
     * @return \Illuminate\View\View
     */
    public function memberRepayments(Member $member)
    {
        // Load member with workstation details
        $member->load('workstation');

        // Get all loans for the member
        $loans = $member->loans()
            ->with('repayments')
            ->get()
            ->map(function ($loan) {
                $interest = ($loan->principal * $loan->interest_rate) / 100;
                $totalAmount = $loan->principal + $interest;
                $paidAmount = $loan->repayments()->sum('amount');
                $outstanding = max(0, $totalAmount - $paidAmount);

                return [
                    'loan' => $loan,
                    'principal' => $loan->principal,
                    'interest' => $interest,
                    'total_amount' => $totalAmount,
                    'paid_amount' => $paidAmount,
                    'outstanding' => $outstanding,
                    'repayments' => $loan->repayments,
                ];
            });

        return view('repayments.member', compact('member', 'loans'));
    }

    /**
     * Store a newly created repayment in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $request->validate([
            'loan_id' => 'required|exists:loans,id',
            'amount' => 'required|numeric|min:0.01',
            'payment_date' => 'required|date',
        ]);

        $loan = Loan::findOrFail($request->loan_id);

        // Calculate outstanding balance
        $interest = ($loan->principal * $loan->interest_rate) / 100;
        $totalAmount = $loan->principal + $interest;
        $paidAmount = $loan->repayments()->sum('amount');
        $outstanding = max(0, $totalAmount - $paidAmount);

        // Validate repayment amount
        if ($request->amount > $outstanding) {
            return back()->with('error', "Repayment amount cannot exceed outstanding balance of TZS " . number_format($outstanding, 2));
        }

        if ($request->amount <= 0) {
            return back()->with('error', 'Repayment amount must be greater than zero.');
        }

        // Create the repayment
        $repayment = Repayment::create($request->all());

        // Check if loan is fully paid
        $newPaidAmount = $paidAmount + $request->amount;
        if ($newPaidAmount >= $totalAmount) {
            $loan->update(['status' => 'completed']);
            return back()->with('success', 'Repayment recorded successfully. Loan marked as completed!');
        }

        return back()->with('success', 'Repayment recorded successfully. Outstanding balance: TZS ' . number_format($outstanding - $request->amount, 2));
    }
}
