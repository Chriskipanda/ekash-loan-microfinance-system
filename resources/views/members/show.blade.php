<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-slate-800 leading-tight">{{ $member->full_name }}</h2>
            <a href="{{ route('members.edit', $member) }}" class="inline-flex items-center px-4 py-2 bg-primary-600 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-primary-500">Edit Member</a>
        </div>
    </x-slot>

    <div class="space-y-8">
        <div class="grid grid-cols-1 xl:grid-cols-3 gap-8">
            <!-- Left Column: Member Details & Docs -->
            <div class="xl:col-span-1 space-y-8">
                <!-- Member Information -->
                <div class="bg-white p-6 rounded-lg shadow-sm">
                    <h3 class="text-lg font-medium text-slate-900">Member Details</h3>
                    <dl class="mt-4 space-y-4">
                        <div class="flex justify-between"><dt class="text-sm text-slate-500">Full Name</dt><dd class="text-sm font-medium text-slate-900">{{ $member->full_name }}</dd></div>
                        <div class="flex justify-between"><dt class="text-sm text-slate-500">Phone</dt><dd class="text-sm font-medium text-slate-900">{{ $member->phone_number ?? 'N/A' }}</dd></div>
                        <div class="flex justify-between"><dt class="text-sm text-slate-500">Check No.</dt><dd class="text-sm font-medium text-slate-900">{{ $member->check_number }}</dd></div>
                        <div class="flex justify-between"><dt class="text-sm text-slate-500">Workstation</dt><dd class="text-sm font-medium text-slate-900">{{ $member->workstation->name ?? 'N/A' }}</dd></div>
                        <div class="flex justify-between"><dt class="text-sm text-slate-500">Region</dt><dd class="text-sm font-medium text-slate-900">{{ $member->region ?? 'N/A' }}</dd></div>
                        <div class="flex justify-between"><dt class="text-sm text-slate-500">District</dt><dd class="text-sm font-medium text-slate-900">{{ $member->district ?? 'N/A' }}</dd></div>
                        <div class="flex justify-between"><dt class="text-sm text-slate-500">Ward</dt><dd class="text-sm font-medium text-slate-900">{{ $member->ward ?? 'N/A' }}</dd></div>
                        <div class="flex justify-between"><dt class="text-sm text-slate-500">Street</dt><dd class="text-sm font-medium text-slate-900">{{ $member->street ?? 'N/A' }}</dd></div>
                    </dl>
                </div>

                <!-- Uploaded Documents -->
                <div class="bg-white p-6 rounded-lg shadow-sm">
                    <h3 class="text-lg font-medium text-slate-900">Uploaded Documents</h3>
                    <ul class="mt-4 space-y-3">
                        <li class="flex items-center justify-between"><span class="text-sm text-slate-600">NIDA</span>
                            @if($member->nida_path)
                                <a href="{{ Storage::url($member->nida_path) }}" target="_blank" class="text-sm text-primary-600 hover:underline">View Document</a>
                            @else
                                <span class="text-sm text-slate-400">Not Provided</span>
                            @endif
                        </li>
                        <li class="flex items-center justify-between"><span class="text-sm text-slate-600">Passport Photo</span>
                             @if($member->photo_path)
                                <a href="{{ Storage::url($member->photo_path) }}" target="_blank" class="text-sm text-primary-600 hover:underline">View Photo</a>
                            @else
                                <span class="text-sm text-slate-400">Not Provided</span>
                            @endif
                        </li>
                        <li class="flex items-center justify-between"><span class="text-sm text-slate-600">Application Form</span>
                             @if($member->application_form_path)
                                <a href="{{ Storage::url($member->application_form_path) }}" target="_blank" class="text-sm text-primary-600 hover:underline">View Document</a>
                            @else
                                <span class="text-sm text-slate-400">Not Provided</span>
                            @endif
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Right Column: Loan History -->
            <div class="xl:col-span-2">
                <div class="bg-white p-6 rounded-lg shadow-sm">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-medium text-slate-900">Loan History</h3>
                        <a href="{{ route('loans.create', ['member_id' => $member->id]) }}" class="inline-flex items-center px-3 py-1.5 bg-primary-600 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-primary-500">Give New Loan</a>
                    </div>
                    <div class="overflow-x-auto">
                        <!-- Loan history table will be inserted here -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
