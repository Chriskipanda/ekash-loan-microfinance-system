<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\Member;
use App\Models\Repayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LoanController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        // Build query with relationships and sums
        $query = Loan::with('member')->withSum('repayments', 'amount');

        // Portfolio-wide statistics
        $totalLoans = Loan::count();
        $activeLoans = Loan::where('status', 'active')->count();
        $completedLoans = Loan::where('status', 'completed')->count();
        $defaultedLoans = Loan::where('status', 'defaulted')->count();

        // Financial metrics
        $totalAmount = Loan::sum('principal');
        $totalRepaid = Repayment::sum('amount');
        $outstanding = $totalAmount + (Loan::sum(\DB::raw('principal * interest_rate / 100'))) - $totalRepaid;

        // Apply search filter
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('member', function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('phone_number', 'like', "%{$search}%");
            });
        }

        // Apply status filter
        if ($request->filled('status') && in_array($request->status, ['active', 'completed', 'defaulted'])) {
            $query->where('status', $request->status);
        }

        // Apply amount range filter
        if ($request->filled('min_amount')) {
            $query->where('principal', '>=', $request->min_amount);
        }

        if ($request->filled('max_amount')) {
            $query->where('principal', '<=', $request->max_amount);
        }

        // Apply sorting
        $sort = $request->get('sort', 'latest');
        switch ($sort) {
            case 'oldest':
                $query->oldest();
                break;
            case 'highest':
                $query->orderByDesc('principal');
                break;
            case 'lowest':
                $query->orderBy('principal');
                break;
            case 'latest':
            default:
                $query->latest();
        }

        $loans = $query->paginate(15)->withQueryString();

        return view('loans.index-new', [
            'loans' => $loans,
            'totalLoans' => $totalLoans,
            'activeLoans' => $activeLoans,
            'completedLoans' => $completedLoans,
            'defaultedLoans' => $defaultedLoans,
            'totalAmount' => $totalAmount,
            'totalRepaid' => $totalRepaid,
            'outstanding' => $outstanding,
        ]);
    }

    /**
     * Show the form for creating a new loan.
     *
     * @return \Illuminate\View\View
     */
    public function create(Request $request)
    {
        $members = Member::orderBy('full_name')->get();
        $selectedMember = $request->get('member_id');
        return view('loans.create', compact('members', 'selectedMember'));
    }

    /**
     * Store a newly created loan in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $memberType = $request->input('member_type', 'existing');

        if ($memberType === 'new') {
            // Validate new member fields
            $request->validate([
                'full_name' => 'required|string|max:255',
                'phone_number' => 'required|string|max:20',
                'place_of_duty' => 'required|string|max:255',
                'region' => 'required|string|max:255',
                'district' => 'required|string|max:255',
                'ward' => 'required|string|max:255',
                'street' => 'nullable|string|max:255',
                'principal' => 'required|numeric|min:0',
                'interest_rate' => 'required|numeric|min:0',
                'start_date' => 'required|date',
                'purpose' => 'nullable|string|max:1000',
            ]);

            // Create the member
            $member = Member::create([
                'full_name' => $request->input('full_name'),
                'phone_number' => $request->input('phone_number'),
                'place_of_duty' => $request->input('place_of_duty'),
                'region' => $request->input('region'),
                'district' => $request->input('district'),
                'ward' => $request->input('ward'),
                'street' => $request->input('street'),
                'check_number' => $request->input('check_number') ?? 'CHK-' . uniqid(),
            ]);

            // Create the loan for the new member
            Loan::create([
                'member_id' => $member->id,
                'principal' => $request->input('principal'),
                'interest_rate' => $request->input('interest_rate'),
                'start_date' => $request->input('start_date'),
                'status' => 'active',
                'purpose' => $request->input('purpose'),
            ]);

            return redirect()->route('loans.index')->with('success', 'Member and loan created successfully.');
        } else {
            // Validate existing member loan
            $request->validate([
                'member_id' => 'required|exists:members,id',
                'place_of_duty' => 'required|string|max:255',
                'principal' => 'required|numeric|min:0',
                'interest_rate' => 'required|numeric|min:0',
                'start_date' => 'required|date',
                'purpose' => 'nullable|string|max:1000',
            ]);

            // Create loan for existing member
            Loan::create([
                'member_id' => $request->input('member_id'),
                'principal' => $request->input('principal'),
                'interest_rate' => $request->input('interest_rate'),
                'start_date' => $request->input('start_date'),
                'status' => 'active',
                'purpose' => $request->input('purpose'),
            ]);

            return redirect()->route('loans.index')->with('success', 'Loan created successfully.');
        }
    }

    /**
     * Show the form for editing the specified loan.
     *
     * @param  \App\Models\Loan  $loan
     * @return \Illuminate\View\View
     */
    public function edit(Loan $loan)
    {
        $loan->load('member', 'repayments');
        return view('loans.edit', compact('loan'));
    }

    /**
     * Update the specified loan in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Loan  $loan
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, Loan $loan)
    {
        $request->validate([
            'principal' => 'required|numeric|min:0',
            'interest_rate' => 'required|numeric|min:0',
            'start_date' => 'required|date',
            'status' => 'required|in:active,completed,defaulted',
            'purpose' => 'nullable|string|max:1000',
        ]);

        $loan->update($request->only(['principal', 'interest_rate', 'start_date', 'status', 'purpose']));

        return redirect()->route('repayments.member', $loan->member_id)->with('success', 'Loan updated successfully.');
    }

    /**
     * Remove the specified loan from storage.
     *
     * @param  \App\Models\Loan  $loan
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Loan $loan)
    {
        // Only allow deletion if loan has no repayments
        if ($loan->repayments()->count() > 0) {
            return back()->with('error', 'Cannot delete loan with repayments.');
        }

        $memberId = $loan->member_id;
        $loan->delete();

        return redirect()->route('repayments.member', $memberId)->with('success', 'Loan deleted successfully.');
    }

    // Note: show, edit, update, destroy methods would be added here for full resource management
    // For now, focusing on the comprehensive index page as requested.
}
