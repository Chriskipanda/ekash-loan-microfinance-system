<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-secondary-900">Repayments</h1>
                <p class="text-secondary-500 mt-2">View and manage all repayments</p>
            </div>
            <a href="{{ route('loans.index') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition-colors">
                <i data-feather="plus-circle" class="w-5 h-5"></i>
                Record Repayment
            </a>
        </div>
    </x-slot>

    <div class="space-y-6">
        <!-- Search Bar at Top -->
        <div class="bg-white border border-secondary-200 rounded-lg shadow-sm p-4">
            <form action="{{ route('repayments.index') }}" method="GET" class="flex gap-3" id="searchForm">
                <div class="flex-1 relative z-20">
                    <input
                        type="text"
                        name="search"
                        placeholder="Search by member name, phone number, or loan ID..."
                        value="{{ $search }}"
                        class="w-full px-4 py-2.5 border border-secondary-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 text-sm"
                        id="searchInput"
                        autocomplete="off"
                    >
                    <div id="searchResults" class="absolute top-full left-0 right-0 mt-2 bg-white border border-secondary-300 rounded-lg shadow-lg z-40 hidden max-h-80 overflow-y-auto">
                        <!-- Search results will appear here -->
                    </div>
                </div>
                <button type="submit" class="px-6 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition-colors flex-shrink-0 font-medium">
                    <i data-feather="search" class="w-5 h-5"></i>
                </button>
            </form>
        </div>

        <!-- Quick Member Search for Recording -->
        <div class="bg-white border border-secondary-200 rounded-lg shadow-sm p-6">
            <div class="mb-6 pb-4 border-b border-secondary-200">
                <h2 class="text-xl font-bold text-secondary-900">Record New Repayment</h2>
                <p class="text-sm text-secondary-500 mt-1">Search for a member to record repayment</p>
            </div>
            <form id="recordRepaymentForm" action="{{ route('repayments.store') }}" method="POST" class="space-y-4">
                @csrf
                
                <!-- Member Search -->
                <div>
                    <label class="block text-sm font-medium text-secondary-700 mb-2">Search Member</label>
                    <div class="relative z-30">
                        <input
                            type="text"
                            id="memberSearch"
                            placeholder="Type member name or phone number..."
                            class="w-full px-4 py-2 border border-secondary-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500"
                            autocomplete="off"
                        >
                        <div id="memberDropdown" class="absolute top-full left-0 right-0 mt-1 bg-white border border-secondary-300 rounded-lg shadow-lg z-40 hidden max-h-64 overflow-y-auto">
                            <!-- Members will appear here -->
                        </div>
                    </div>
                </div>

                <!-- Selected Member Info -->
                <div id="selectedMemberInfo" class="hidden p-4 bg-primary-50 border border-primary-200 rounded-lg">
                    <p class="text-sm font-medium text-secondary-700 mb-2">Selected Member:</p>
                    <p id="selectedMemberName" class="font-semibold text-primary-900"></p>
                    <p id="selectedMemberPhone" class="text-sm text-secondary-500"></p>
                </div>

                <!-- Active Loans Selection -->
                <div id="loansSection" class="hidden">
                    <label class="block text-sm font-medium text-secondary-700 mb-2">Select Loan</label>
                    <select id="loanSelect" name="loan_id" class="w-full px-4 py-2 border border-secondary-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500">
                        <option value="">-- Select a loan --</option>
                    </select>
                </div>

                <!-- Loan Details -->
                <div id="loanDetails" class="hidden p-4 bg-secondary-50 border border-secondary-200 rounded-lg">
                    <div class="grid grid-cols-3 gap-4">
                        <div>
                            <p class="text-xs text-secondary-500">Principal</p>
                            <p id="loanPrincipal" class="font-semibold text-secondary-900">-</p>
                        </div>
                        <div>
                            <p class="text-xs text-secondary-500">Interest Rate</p>
                            <p id="loanInterestRate" class="font-semibold text-secondary-900">-</p>
                        </div>
                        <div>
                            <p class="text-xs text-secondary-500">Outstanding Balance</p>
                            <p id="loanBalance" class="font-semibold text-warning-600">-</p>
                        </div>
                    </div>
                </div>

                <!-- Repayment Amount -->
                <div>
                    <label class="block text-sm font-medium text-secondary-700 mb-2">Repayment Amount</label>
                    <input
                        type="number"
                        name="amount"
                        step="0.01"
                        class="w-full px-4 py-2 border border-secondary-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500"
                        placeholder="Enter amount"
                        required
                    >
                </div>

                <!-- Payment Date -->
                <div>
                    <label class="block text-sm font-medium text-secondary-700 mb-2">Payment Date</label>
                    <input
                        type="date"
                        name="payment_date"
                        class="w-full px-4 py-2 border border-secondary-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500"
                        value="{{ date('Y-m-d') }}"
                        required
                    >
                </div>

                <!-- Submit Button -->
                <button type="submit" id="submitBtn" class="w-full px-4 py-2 bg-success-600 text-white rounded-lg hover:bg-success-700 transition-colors disabled:opacity-50 disabled:cursor-not-allowed" disabled>
                    <i data-feather="check-circle" class="w-5 h-5 inline mr-2"></i>
                    Record Repayment
                </button>
            </form>
        </div>

        <!-- Repayments Table -->
        <div class="bg-white border border-secondary-200 rounded-lg shadow-sm p-6">
            <div class="mb-6 pb-4 border-b border-secondary-200">
                <h2 class="text-xl font-bold text-secondary-900">Recent Repayments</h2>
            </div>
            @if ($repayments->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-secondary-50 border-b border-secondary-200">
                            <tr>
                                <th class="px-6 py-3 text-left text-sm font-semibold text-secondary-700">Member</th>
                                <th class="px-6 py-3 text-left text-sm font-semibold text-secondary-700">Loan ID</th>
                                <th class="px-6 py-3 text-left text-sm font-semibold text-secondary-700">Amount</th>
                                <th class="px-6 py-3 text-left text-sm font-semibold text-secondary-700">Payment Date</th>
                                <th class="px-6 py-3 text-left text-sm font-semibold text-secondary-700">Recorded Date</th>
                                <th class="px-6 py-3 text-left text-sm font-semibold text-secondary-700">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-secondary-200">
                            @foreach ($repayments as $repayment)
                                <tr class="hover:bg-secondary-50 transition-colors">
                                    <td class="px-6 py-4">
                                        <div>
                                            <p class="font-semibold text-secondary-900">{{ $repayment->loan->member->full_name ?? 'N/A' }}</p>
                                            <p class="text-sm text-secondary-500">{{ $repayment->loan->member->phone_number ?? 'N/A' }}</p>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-secondary-900">#{{ $repayment->loan_id }}</td>
                                    <td class="px-6 py-4 font-semibold text-success-600">TZS {{ number_format($repayment->amount, 2) }}</td>
                                    <td class="px-6 py-4 text-secondary-700">{{ \Carbon\Carbon::parse($repayment->payment_date)->format('d M Y') }}</td>
                                    <td class="px-6 py-4 text-secondary-700">{{ $repayment->created_at->format('d M Y H:i') }}</td>
                                    <td class="px-6 py-4">
                                        <a href="{{ route('repayments.member', $repayment->loan->member_id) }}" class="inline-flex items-center gap-1 text-primary-600 hover:text-primary-800 transition-colors">
                                            <i data-feather="eye" class="w-4 h-4"></i>
                                            View
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="mt-6">
                    {{ $repayments->links() }}
                </div>
            @else
                <div class="text-center py-12">
                    <i data-feather="inbox" class="w-16 h-16 text-secondary-300 mx-auto mb-4"></i>
                    <p class="text-secondary-500">No repayments found @if($search)for "{{ $search }}"@endif</p>
                </div>
            @endif
        </div>
    </div>

    @push('scripts')
    <script>
        const searchInput = document.getElementById('searchInput');
        const searchResults = document.getElementById('searchResults');
        const memberSearchInput = document.getElementById('memberSearch');
        const memberDropdown = document.getElementById('memberDropdown');
        const selectedMemberInfo = document.getElementById('selectedMemberInfo');
        const loansSection = document.getElementById('loansSection');
        const loanSelect = document.getElementById('loanSelect');
        const loanDetails = document.getElementById('loanDetails');
        const submitBtn = document.getElementById('submitBtn');
        let selectedMemberId = null;

        // Top search bar live search with debounce
        let topSearchTimeout;
        searchInput?.addEventListener('input', function() {
            clearTimeout(topSearchTimeout);
            const query = this.value.trim();

            if (query.length < 1) {
                searchResults.classList.add('hidden');
                return;
            }

            topSearchTimeout = setTimeout(() => {
                fetch(`{{ route('repayments.search.members') }}?query=${encodeURIComponent(query)}`)
                    .then(res => res.json())
                    .then(members => {
                        if (members.length === 0) {
                            searchResults.innerHTML = '<div class="px-4 py-2 text-secondary-500 text-sm">No members found matching "' + query + '"</div>';
                            searchResults.classList.remove('hidden');
                            return;
                        }

                        searchResults.innerHTML = members.map(member => `
                            <a href="/repayments/member/${member.id}" class="px-4 py-3 hover:bg-primary-50 cursor-pointer border-b border-secondary-100 transition-colors block">
                                <p class="font-semibold text-secondary-900">${member.name}</p>
                                <p class="text-sm text-secondary-500">${member.phone}</p>
                                <p class="text-xs text-success-600 mt-1">${member.loans.length} active loan(s)</p>
                            </a>
                        `).join('');

                        searchResults.classList.remove('hidden');
                    })
                    .catch(error => {
                        console.error('Search error:', error);
                        searchResults.innerHTML = '<div class="px-4 py-2 text-danger-500 text-sm">Error searching members</div>';
                        searchResults.classList.remove('hidden');
                    });
            }, 200);
        });

        // Close search results when clicking outside
        document.addEventListener('click', function(e) {
            if (!e.target.closest('#searchInput') && !e.target.closest('#searchResults')) {
                searchResults.classList.add('hidden');
            }
        });

        // Member search with debounce
        let memberSearchTimeout;
        memberSearchInput?.addEventListener('input', function() {
            clearTimeout(memberSearchTimeout);
            const query = this.value.trim();

            if (query.length < 1) {
                memberDropdown.classList.add('hidden');
                return;
            }

            memberSearchTimeout = setTimeout(() => {
                fetch(`{{ route('repayments.search.members') }}?query=${encodeURIComponent(query)}`)
                    .then(res => res.json())
                    .then(members => {
                        if (members.length === 0) {
                            memberDropdown.innerHTML = '<div class="px-4 py-2 text-secondary-500 text-sm">No members found matching "' + query + '"</div>';
                            memberDropdown.classList.remove('hidden');
                            return;
                        }

                        memberDropdown.innerHTML = members.map(member => `
                            <a href="/repayments/member/${member.id}" class="px-4 py-3 hover:bg-primary-50 cursor-pointer border-b border-secondary-100 transition-colors block">
                                <p class="font-semibold text-secondary-900">${member.name}</p>
                                <p class="text-sm text-secondary-500">${member.phone}</p>
                                <p class="text-xs text-success-600 mt-1">${member.loans.length} active loan(s)</p>
                            </a>
                        `).join('');

                        memberDropdown.classList.remove('hidden');
                    })
                    .catch(error => {
                        console.error('Search error:', error);
                        memberDropdown.innerHTML = '<div class="px-4 py-2 text-danger-500 text-sm">Error searching members</div>';
                        memberDropdown.classList.remove('hidden');
                    });
            }, 200);
        });

        function selectMember(e) {
            const element = e.currentTarget;
            selectedMemberId = element.dataset.memberId;
            const memberName = element.dataset.memberName;
            const memberPhone = element.dataset.memberPhone;
            const loans = JSON.parse(element.dataset.loans);

            // Update selected member info
            memberSearchInput.value = memberName;
            memberDropdown.classList.add('hidden');
            document.getElementById('selectedMemberName').textContent = memberName;
            document.getElementById('selectedMemberPhone').textContent = memberPhone;
            selectedMemberInfo.classList.remove('hidden');

            // Populate loans dropdown
            if (loans.length > 0) {
                loanSelect.innerHTML = '<option value="">-- Select a loan --</option>' + 
                    loans.map((loan, index) => `
                        <option value="${loan.id}" data-principal="${loan.principal}" data-interest="${loan.interest_rate}" data-outstanding="${loan.outstanding}" data-total="${loan.total_amount}" data-paid="${loan.paid_amount}">
                            Loan #${loan.id} - Principal: TZS ${parseFloat(loan.principal).toLocaleString()} | Outstanding: TZS ${parseFloat(loan.outstanding).toLocaleString()}
                        </option>
                    `).join('');
                loansSection.classList.remove('hidden');
                submitBtn.disabled = true;
            } else {
                alert('This member has no active loans.');
                loansSection.classList.add('hidden');
                loanDetails.classList.add('hidden');
                selectedMemberInfo.classList.add('hidden');
                memberSearchInput.value = '';
                selectedMemberId = null;
            }
        }

        // Loan selection
        loanSelect?.addEventListener('change', function() {
            if (this.value) {
                const option = this.options[this.selectedIndex];
                const principal = option.dataset.principal;
                const interest = option.dataset.interest;
                const outstanding = option.dataset.outstanding;
                const totalAmount = option.dataset.total;
                const paidAmount = option.dataset.paid;

                document.getElementById('loanPrincipal').textContent = 'TZS ' + parseFloat(principal).toLocaleString();
                document.getElementById('loanInterestRate').textContent = interest + '%';
                document.getElementById('loanBalance').textContent = 'TZS ' + parseFloat(outstanding).toLocaleString();
                
                // Update amount placeholder
                const amountInput = document.querySelector('input[name="amount"]');
                amountInput.placeholder = `Max: TZS ${parseFloat(outstanding).toLocaleString()}`;
                amountInput.max = outstanding;
                
                loanDetails.classList.remove('hidden');
                submitBtn.disabled = false;
            } else {
                loanDetails.classList.add('hidden');
                submitBtn.disabled = true;
            }
        });

        // Close dropdown when clicking outside
        document.addEventListener('click', function(e) {
            if (!e.target.closest('#memberSearch') && !e.target.closest('#memberDropdown')) {
                memberDropdown.classList.add('hidden');
            }
        });

        // Initialize feather icons
        if (typeof feather !== 'undefined') {
            feather.replace();
        }
    </script>
    @endpush
</x-app-layout>
