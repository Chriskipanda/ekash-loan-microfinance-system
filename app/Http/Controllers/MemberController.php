<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\Workstation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        $query = Member::with('workstation', 'loans');
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where('full_name', 'like', "%{$search}%")
                  ->orWhere('check_number', 'like', "%{$search}%")
                  ->orWhere('phone_number', 'like', "%{$search}%");
        }
        
        // Apply sorting
        $sort = $request->input('sort', 'latest');
        if ($sort === 'oldest') {
            $query->oldest();
        } elseif ($sort === 'name-asc') {
            $query->orderBy('full_name', 'asc');
        } elseif ($sort === 'name-desc') {
            $query->orderBy('full_name', 'desc');
        } else {
            $query->latest();
        }
        
        $members = $query->paginate(15)->withQueryString();
        
        // Analytics data
        $totalMembers = Member::count();
        $activeMembers = Member::whereHas('loans', function ($q) {
            $q->where('status', 'active');
        })->count();
        $totalLoans = \DB::table('loans')->sum('principal') ?? 0;
        
        return view('members.index', compact('members', 'totalMembers', 'activeMembers', 'totalLoans'));
    }

    public function create()
    {
        $workstations = Workstation::orderBy('name')->get();
        return view('members.create', compact('workstations'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->validationRules());
        $member = Member::create($validated);

        $validated['nida_path'] = $this->handleFileUpload($request, 'nida_path', null, $member->id);
        $validated['photo_path'] = $this->handleFileUpload($request, 'photo_path', null, $member->id);
        $validated['application_form_path'] = $this->handleFileUpload($request, 'application_form_path', null, $member->id);

        $member->update($validated);

        return redirect()->route('members.index')->with('success', 'Member created successfully.');
    }

    public function show(Member $member)
    {
        $member->load('workstation', 'loans.repayments');
        return view('members.show-new', compact('member'));
    }

    public function edit(Member $member)
    {
        $member->load('workstation', 'loans');
        $workstations = Workstation::orderBy('name')->get();
        
        // Check if all loans are completed
        $allLoansCompleted = $member->loans->count() > 0 && $member->loans->every(fn($loan) => $loan->status === 'completed');
        
        return view('members.edit', compact('member', 'workstations', 'allLoansCompleted'));
    }

    public function update(Request $request, Member $member)
    {
        $validated = $request->validate($this->validationRules($member->id));

        if ($request->hasFile('nida_path')) {
            $validated['nida_path'] = $this->handleFileUpload($request, 'nida_path', $member->nida_path, $member->id);
        }
        if ($request->hasFile('photo_path')) {
            $validated['photo_path'] = $this->handleFileUpload($request, 'photo_path', $member->photo_path, $member->id);
        }
        if ($request->hasFile('application_form_path')) {
            $validated['application_form_path'] = $this->handleFileUpload($request, 'application_form_path', $member->application_form_path, $member->id);
        }

        $member->update($validated);

        return redirect()->route('members.show', $member)->with('success', 'Member updated successfully.');
    }

    public function destroy(Member $member)
    {
        // Check if member has active or defaulted loans
        $activeLoans = $member->loans()->whereIn('status', ['active', 'defaulted'])->count();
        
        if ($activeLoans > 0) {
            return redirect()->route('members.show', $member)
                ->with('error', 'Cannot delete member with active or defaulted loans. All loans must be completed first.');
        }
        
        Storage::disk('public')->deleteDirectory('member_attachments/' . $member->id);
        $member->delete();
        return redirect()->route('members.index')->with('success', 'Member deleted successfully.');
    }

    private function validationRules($memberId = null): array
    {
        $rules = [
            'full_name' => 'required|string|max:255',
            'check_number' => 'required|string|max:255|unique:members,check_number',
            'phone_number' => 'nullable|string|max:255',
            'workstation_id' => 'required|exists:workstations,id',
            'region' => 'nullable|string|max:255',
            'district' => 'nullable|string|max:255',
            'ward' => 'nullable|string|max:255',
            'street' => 'nullable|string|max:255',
            'nida_path' => 'nullable|file|mimes:jpeg,png,jpg,pdf|max:2048',
            'photo_path' => 'nullable|image|max:2048',
            'application_form_path' => 'nullable|file|mimes:jpeg,png,jpg,pdf|max:2048',
        ];

        if ($memberId) {
            $rules['check_number'] .= ',' . $memberId;
        }

        return $rules;
    }

    private function handleFileUpload(Request $request, string $fileName, ?string $existingPath = null, int $memberId): ?string
    {
        if (!$request->hasFile($fileName)) {
            return $existingPath;
        }

        if ($existingPath) {
            Storage::disk('public')->delete($existingPath);
        }

        $file = $request->file($fileName);
        return $file->store("member_attachments/{$memberId}", 'public');
    }
}
