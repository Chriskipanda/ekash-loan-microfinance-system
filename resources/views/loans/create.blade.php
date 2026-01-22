<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-3xl font-bold text-secondary-900">Disburse New Loan</h1>
            <p class="text-secondary-500 mt-1">Create and disburse a new loan to a member or create a new member</p>
        </div>
    </x-slot>

    <div class="space-y-6" x-data="{ activeTab: 'existing' }">
            <!-- Validation Errors -->
            @if ($errors->any())
                <x-card bordered class="bg-danger-50 border-danger-200">
                    <div class="flex items-start gap-3">
                        <i data-feather="alert-circle" class="w-5 h-5 text-danger-600 flex-shrink-0 mt-0.5"></i>
                        <div>
                            <h3 class="font-semibold text-danger-900">Validation Errors</h3>
                            <ul class="mt-2 space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li class="text-sm text-danger-700">• {{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </x-card>
            @endif

            <!-- Tab Navigation -->
            <div class="border-b border-secondary-200 flex gap-2">
                <button 
                    @click="activeTab = 'existing'" 
                    :class="activeTab === 'existing' ? 'border-primary-600 text-primary-600' : 'border-transparent text-secondary-600 hover:text-secondary-900'"
                    class="px-4 py-3 border-b-2 font-medium transition-colors"
                >
                    <i data-feather="user-check" class="w-4 h-4 inline mr-2"></i>
                    Existing Member
                </button>
                <button 
                    @click="activeTab = 'new'" 
                    :class="activeTab === 'new' ? 'border-primary-600 text-primary-600' : 'border-transparent text-secondary-600 hover:text-secondary-900'"
                    class="px-4 py-3 border-b-2 font-medium transition-colors"
                >
                    <i data-feather="user-plus" class="w-4 h-4 inline mr-2"></i>
                    New Member
                </button>
            </div>

            <!-- Existing Member Form -->
            <div x-show="activeTab === 'existing'">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <!-- Member Selection & Loan Details -->
                    <div class="lg:col-span-2 space-y-6">
                        <x-card bordered>
                            <form method="POST" action="{{ route('loans.store') }}" class="space-y-6">
                                @csrf
                                <input type="hidden" name="member_type" value="existing">

                                <!-- Member Selection -->
                                <div>
                                    <label class="block text-sm font-medium text-secondary-700 mb-2">
                                        <i data-feather="users" class="w-4 h-4 inline mr-1"></i>
                                        Select Member <span class="text-danger-600">*</span>
                                    </label>
                                    <select 
                                        name="member_id" 
                                        class="w-full px-4 py-2 border border-secondary-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent"
                                        required
                                    >
                                        <option value="">-- Select Member --</option>
                                        @foreach($members ?? [] as $member)
                                            <option value="{{ $member->id }}" {{ old('member_id') == $member->id ? 'selected' : '' }}>
                                                {{ $member->full_name }} ({{ $member->check_number }})
                                            </option>
                                        @endforeach
                                    </select>
                                    @if($errors->has('member_id'))
                                        <p class="mt-1 text-sm text-danger-600">{{ $errors->first('member_id') }}</p>
                                    @endif
                                </div>

                                <!-- Loan Amount & Start Date -->
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-secondary-700 mb-2">
                                            <i data-feather="dollar-sign" class="w-4 h-4 inline mr-1"></i>
                                            Principal Amount <span class="text-danger-600">*</span>
                                        </label>
                                        <input 
                                            type="number"
                                            name="principal" 
                                            placeholder="50000"
                                            value="{{ old('principal') }}"
                                            step="0.01"
                                            min="0"
                                            class="w-full px-4 py-2 border border-secondary-300 rounded-lg focus:ring-2 focus:ring-primary-500"
                                            required
                                        />
                                        @if($errors->has('principal'))
                                            <p class="mt-1 text-sm text-danger-600">{{ $errors->first('principal') }}</p>
                                        @endif
                                    </div>

                                    <div>
                                        <label class="block text-sm font-medium text-secondary-700 mb-2">
                                            <i data-feather="calendar" class="w-4 h-4 inline mr-1"></i>
                                            Start Date <span class="text-danger-600">*</span>
                                        </label>
                                        <input 
                                            type="date"
                                            name="start_date" 
                                            value="{{ old('start_date', now()->format('Y-m-d')) }}"
                                            class="w-full px-4 py-2 border border-secondary-300 rounded-lg focus:ring-2 focus:ring-primary-500"
                                            required
                                        />
                                        @if($errors->has('start_date'))
                                            <p class="mt-1 text-sm text-danger-600">{{ $errors->first('start_date') }}</p>
                                        @endif
                                    </div>
                                </div>

                                <!-- Interest Rate & Place of Duty -->
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-secondary-700 mb-2">
                                            <i data-feather="percent" class="w-4 h-4 inline mr-1"></i>
                                            Interest Rate (%) <span class="text-danger-600">*</span>
                                        </label>
                                        <input 
                                            type="number"
                                            name="interest_rate" 
                                            placeholder="10"
                                            value="{{ old('interest_rate', 10) }}"
                                            step="0.01"
                                            min="0"
                                            class="w-full px-4 py-2 border border-secondary-300 rounded-lg focus:ring-2 focus:ring-primary-500"
                                            required
                                        />
                                        @if($errors->has('interest_rate'))
                                            <p class="mt-1 text-sm text-danger-600">{{ $errors->first('interest_rate') }}</p>
                                        @endif
                                    </div>

                                    <div>
                                        <label class="block text-sm font-medium text-secondary-700 mb-2">
                                            <i data-feather="building" class="w-4 h-4 inline mr-1"></i>
                                            Place of Duty <span class="text-danger-600">*</span>
                                        </label>
                                        <input 
                                            type="text"
                                            name="place_of_duty" 
                                            placeholder="e.g., Main Office, Branch A"
                                            value="{{ old('place_of_duty') }}"
                                            class="w-full px-4 py-2 border border-secondary-300 rounded-lg focus:ring-2 focus:ring-primary-500"
                                            required
                                        />
                                        @if($errors->has('place_of_duty'))
                                            <p class="mt-1 text-sm text-danger-600">{{ $errors->first('place_of_duty') }}</p>
                                        @endif
                                    </div>
                                </div>

                                <!-- Purpose -->
                                <div>
                                    <label class="block text-sm font-medium text-secondary-700 mb-2">
                                        <i data-feather="edit-2" class="w-4 h-4 inline mr-1"></i>
                                        Purpose of Loan
                                    </label>
                                    <textarea 
                                        name="purpose" 
                                        placeholder="e.g., Business expansion, inventory purchase..."
                                        rows="3"
                                        class="w-full px-4 py-2 border border-secondary-300 rounded-lg focus:ring-2 focus:ring-primary-500"
                                    >{{ old('purpose') }}</textarea>
                                </div>

                                <!-- Form Actions -->
                                <div class="flex gap-3 pt-6 border-t border-secondary-200">
                                    <button type="submit" class="px-6 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition-colors font-medium flex items-center gap-2">
                                        <i data-feather="plus-circle" class="w-4 h-4"></i>
                                        Disburse Loan
                                    </button>
                                    <a href="{{ route('loans.index') }}" class="px-6 py-2 border border-secondary-300 rounded-lg hover:bg-secondary-50 transition-colors">
                                        Cancel
                                    </a>
                                </div>
                            </form>
                        </x-card>
                    </div>

                    <!-- Info Panel for Existing Member -->
                    <div class="space-y-6">
                        <x-card title="Loan Calculation" bordered>
                            <div class="space-y-4">
                                <div class="flex justify-between items-center py-2 border-b border-secondary-200">
                                    <span class="text-secondary-600">Principal</span>
                                    <span class="font-medium text-secondary-900">0</span>
                                </div>
                                <div class="flex justify-between items-center py-2 border-b border-secondary-200">
                                    <span class="text-secondary-600">Interest</span>
                                    <span class="font-medium text-secondary-900">0</span>
                                </div>
                                <div class="flex justify-between items-center py-2 border-b border-secondary-200">
                                    <span class="text-secondary-600">Total Amount</span>
                                    <span class="font-bold text-lg text-primary-600">0</span>
                                </div>
                                <div class="flex justify-between items-center py-2">
                                    <span class="text-secondary-600">Monthly Payment</span>
                                    <span class="font-medium text-success-600">0</span>
                                </div>
                            </div>
                        </x-card>

                        <x-card title="Key Information" bordered>
                            <div class="space-y-3">
                                <p class="flex items-start gap-2 text-sm">
                                    <i data-feather="info" class="w-4 h-4 text-primary-600 flex-shrink-0 mt-0.5"></i>
                                    <span>Create members directly while disbursing loans for quick onboarding</span>
                                </p>
                                <p class="flex items-start gap-2 text-sm">
                                    <i data-feather="info" class="w-4 h-4 text-primary-600 flex-shrink-0 mt-0.5"></i>
                                    <span>All member details will be saved to the database</span>
                                </p>
                                <p class="flex items-start gap-2 text-sm">
                                    <i data-feather="info" class="w-4 h-4 text-primary-600 flex-shrink-0 mt-0.5"></i>
                                    <span>Use the existing member tab to disburse to registered members</span>
                                </p>
                            </div>
                        </x-card>
                    </div>
                </div>
            </div>

            <!-- New Member + Loan Form -->
            <div x-show="activeTab === 'new'">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <!-- Member & Loan Information -->
                    <div class="lg:col-span-2 space-y-6">
                        <x-card bordered>
                            <form method="POST" action="{{ route('loans.store') }}" class="space-y-6">
                                @csrf
                                <input type="hidden" name="member_type" value="new">

                        <!-- Member Information -->
                        <div>
                            <h3 class="text-lg font-semibold text-secondary-900 mb-4 flex items-center gap-2">
                                <i data-feather="user-plus" class="w-5 h-5"></i>
                                Member Information
                            </h3>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div class="md:col-span-2">
                                    <label class="block text-sm font-medium text-secondary-700 mb-2">
                                        Full Name <span class="text-danger-600">*</span>
                                    </label>
                                    <input 
                                        type="text"
                                        name="full_name" 
                                        placeholder="John Doe"
                                        value="{{ old('full_name') }}"
                                        class="w-full px-4 py-2 border border-secondary-300 rounded-lg focus:ring-2 focus:ring-primary-500"
                                        required
                                    />
                                    @if($errors->has('full_name'))
                                        <p class="mt-1 text-sm text-danger-600">{{ $errors->first('full_name') }}</p>
                                    @endif
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-secondary-700 mb-2">
                                        Phone Number <span class="text-danger-600">*</span>
                                    </label>
                                    <input 
                                        type="tel"
                                        name="phone_number" 
                                        placeholder="+234..."
                                        value="{{ old('phone_number') }}"
                                        class="w-full px-4 py-2 border border-secondary-300 rounded-lg focus:ring-2 focus:ring-primary-500"
                                        required
                                    />
                                    @if($errors->has('phone_number'))
                                        <p class="mt-1 text-sm text-danger-600">{{ $errors->first('phone_number') }}</p>
                                    @endif
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-secondary-700 mb-2">
                                        Check Number
                                    </label>
                                    <input 
                                        type="text"
                                        name="check_number" 
                                        placeholder="CHK-001"
                                        value="{{ old('check_number') }}"
                                        class="w-full px-4 py-2 border border-secondary-300 rounded-lg focus:ring-2 focus:ring-primary-500"
                                    />
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-secondary-700 mb-2">
                                        Place of Duty <span class="text-danger-600">*</span>
                                    </label>
                                    <input 
                                        type="text"
                                        name="place_of_duty" 
                                        placeholder="e.g., Main Office, Branch A"
                                        value="{{ old('place_of_duty') }}"
                                        class="w-full px-4 py-2 border border-secondary-300 rounded-lg focus:ring-2 focus:ring-primary-500"
                                        required
                                    />
                                    @if($errors->has('place_of_duty'))
                                        <p class="mt-1 text-sm text-danger-600">{{ $errors->first('place_of_duty') }}</p>
                                    @endif
                                </div>
                            </div>

                            <!-- Place of Residence -->
                            <div class="pt-6 border-t border-secondary-200">
                                <h4 class="text-md font-semibold text-secondary-900 mb-4">Place of Residence</h4>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-secondary-700 mb-2">
                                            Region <span class="text-danger-600">*</span>
                                        </label>
                                        <select 
                                            name="region" 
                                            class="w-full px-4 py-2 border border-secondary-300 rounded-lg focus:ring-2 focus:ring-primary-500"
                                            required
                                        >
                                            <option value="">-- Select Region --</option>
                                            <option value="Arusha" {{ old('region') == 'Arusha' ? 'selected' : '' }}>Arusha</option>
                                            <option value="Dar es Salaam" {{ old('region') == 'Dar es Salaam' ? 'selected' : '' }}>Dar es Salaam</option>
                                            <option value="Dodoma" {{ old('region') == 'Dodoma' ? 'selected' : '' }}>Dodoma</option>
                                            <option value="Geita" {{ old('region') == 'Geita' ? 'selected' : '' }}>Geita</option>
                                            <option value="Iringa" {{ old('region') == 'Iringa' ? 'selected' : '' }}>Iringa</option>
                                            <option value="Kagera" {{ old('region') == 'Kagera' ? 'selected' : '' }}>Kagera</option>
                                            <option value="Katavi" {{ old('region') == 'Katavi' ? 'selected' : '' }}>Katavi</option>
                                            <option value="Kigoma" {{ old('region') == 'Kigoma' ? 'selected' : '' }}>Kigoma</option>
                                            <option value="Kilimanjaro" {{ old('region') == 'Kilimanjaro' ? 'selected' : '' }}>Kilimanjaro</option>
                                            <option value="Lindi" {{ old('region') == 'Lindi' ? 'selected' : '' }}>Lindi</option>
                                            <option value="Mbeya" {{ old('region') == 'Mbeya' ? 'selected' : '' }}>Mbeya</option>
                                            <option value="Manyara" {{ old('region') == 'Manyara' ? 'selected' : '' }}>Manyara</option>
                                            <option value="Morogoro" {{ old('region') == 'Morogoro' ? 'selected' : '' }}>Morogoro</option>
                                            <option value="Mtwara" {{ old('region') == 'Mtwara' ? 'selected' : '' }}>Mtwara</option>
                                            <option value="Mwanza" {{ old('region') == 'Mwanza' ? 'selected' : '' }}>Mwanza</option>
                                            <option value="Njombe" {{ old('region') == 'Njombe' ? 'selected' : '' }}>Njombe</option>
                                            <option value="Pwani" {{ old('region') == 'Pwani' ? 'selected' : '' }}>Pwani (Coast)</option>
                                            <option value="Ruvuma" {{ old('region') == 'Ruvuma' ? 'selected' : '' }}>Ruvuma</option>
                                            <option value="Shinyanga" {{ old('region') == 'Shinyanga' ? 'selected' : '' }}>Shinyanga</option>
                                            <option value="Simiyu" {{ old('region') == 'Simiyu' ? 'selected' : '' }}>Simiyu</option>
                                            <option value="Singida" {{ old('region') == 'Singida' ? 'selected' : '' }}>Singida</option>
                                            <option value="Tabora" {{ old('region') == 'Tabora' ? 'selected' : '' }}>Tabora</option>
                                            <option value="Tanga" {{ old('region') == 'Tanga' ? 'selected' : '' }}>Tanga</option>
                                        </select>
                                        @if($errors->has('region'))
                                            <p class="mt-1 text-sm text-danger-600">{{ $errors->first('region') }}</p>
                                        @endif
                                    </div>

                                    <div>
                                        <label class="block text-sm font-medium text-secondary-700 mb-2">
                                            District <span class="text-danger-600">*</span>
                                        </label>
                                        <input 
                                            type="text"
                                            name="district" 
                                            placeholder="e.g., Dar es Salaam City Council"
                                            value="{{ old('district') }}"
                                            class="w-full px-4 py-2 border border-secondary-300 rounded-lg focus:ring-2 focus:ring-primary-500"
                                            required
                                        />
                                        @if($errors->has('district'))
                                            <p class="mt-1 text-sm text-danger-600">{{ $errors->first('district') }}</p>
                                        @endif
                                    </div>

                                    <div>
                                        <label class="block text-sm font-medium text-secondary-700 mb-2">
                                            Ward <span class="text-danger-600">*</span>
                                        </label>
                                        <input 
                                            type="text"
                                            name="ward" 
                                            placeholder="e.g., Chalinze"
                                            value="{{ old('ward') }}"
                                            class="w-full px-4 py-2 border border-secondary-300 rounded-lg focus:ring-2 focus:ring-primary-500"
                                            required
                                        />
                                        @if($errors->has('ward'))
                                            <p class="mt-1 text-sm text-danger-600">{{ $errors->first('ward') }}</p>
                                        @endif
                                    </div>

                                    <div>
                                        <label class="block text-sm font-medium text-secondary-700 mb-2">
                                            Street
                                        </label>
                                        <input 
                                            type="text"
                                            name="street" 
                                            placeholder="e.g., Maktaba Street"
                                            value="{{ old('street') }}"
                                            class="w-full px-4 py-2 border border-secondary-300 rounded-lg focus:ring-2 focus:ring-primary-500"
                                        />
                                        @if($errors->has('street'))
                                            <p class="mt-1 text-sm text-danger-600">{{ $errors->first('street') }}</p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Loan Information -->
                        <div class="pt-6 border-t border-secondary-200">
                            <h3 class="text-lg font-semibold text-secondary-900 mb-4 flex items-center gap-2">
                                <i data-feather="credit-card" class="w-5 h-5"></i>
                                Loan Information
                            </h3>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-secondary-700 mb-2">
                                        Principal Amount <span class="text-danger-600">*</span>
                                    </label>
                                    <input 
                                        type="number"
                                        name="principal" 
                                        placeholder="50000"
                                        value="{{ old('principal') }}"
                                        step="0.01"
                                        min="0"
                                        class="w-full px-4 py-2 border border-secondary-300 rounded-lg focus:ring-2 focus:ring-primary-500"
                                        required
                                    />
                                    @if($errors->has('principal'))
                                        <p class="mt-1 text-sm text-danger-600">{{ $errors->first('principal') }}</p>
                                    @endif
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-secondary-700 mb-2">
                                        Start Date <span class="text-danger-600">*</span>
                                    </label>
                                    <input 
                                        type="date"
                                        name="start_date" 
                                        value="{{ old('start_date', now()->format('Y-m-d')) }}"
                                        class="w-full px-4 py-2 border border-secondary-300 rounded-lg focus:ring-2 focus:ring-primary-500"
                                        required
                                    />
                                    @if($errors->has('start_date'))
                                        <p class="mt-1 text-sm text-danger-600">{{ $errors->first('start_date') }}</p>
                                    @endif
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-secondary-700 mb-2">
                                        Interest Rate (%) <span class="text-danger-600">*</span>
                                    </label>
                                    <input 
                                        type="number"
                                        name="interest_rate" 
                                        placeholder="10"
                                        value="{{ old('interest_rate', 10) }}"
                                        step="0.01"
                                        min="0"
                                        class="w-full px-4 py-2 border border-secondary-300 rounded-lg focus:ring-2 focus:ring-primary-500"
                                        required
                                    />
                                    @if($errors->has('interest_rate'))
                                        <p class="mt-1 text-sm text-danger-600">{{ $errors->first('interest_rate') }}</p>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Form Actions -->
                        <div class="flex gap-3 pt-6 border-t border-secondary-200">
                            <button type="submit" class="px-6 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition-colors font-medium flex items-center gap-2">
                                <i data-feather="plus-circle" class="w-4 h-4"></i>
                                Create Member & Disburse Loan
                            </button>
                            <a href="{{ route('loans.index') }}" class="px-6 py-2 border border-secondary-300 rounded-lg hover:bg-secondary-50 transition-colors">
                                Cancel
                            </a>
                        </div>
                            </form>
                        </x-card>
                    </div>

                    <!-- Info Panel for New Member -->
                    <div class="space-y-6">
                        <x-card title="Loan Calculation" bordered>
                            <div class="space-y-4">
                                <div class="flex justify-between items-center py-2 border-b border-secondary-200">
                                    <span class="text-secondary-600">Principal</span>
                                    <span class="font-medium text-secondary-900">0</span>
                                </div>
                                <div class="flex justify-between items-center py-2 border-b border-secondary-200">
                                    <span class="text-secondary-600">Interest</span>
                                    <span class="font-medium text-secondary-900">0</span>
                                </div>
                                <div class="flex justify-between items-center py-2 border-b border-secondary-200">
                                    <span class="text-secondary-600">Total Amount</span>
                                    <span class="font-bold text-lg text-primary-600">0</span>
                                </div>
                                <div class="flex justify-between items-center py-2">
                                    <span class="text-secondary-600">Monthly Payment</span>
                                    <span class="font-medium text-success-600">0</span>
                                </div>
                            </div>
                        </x-card>

                        <x-card title="Key Information" bordered>
                            <div class="space-y-3">
                                <p class="flex items-start gap-2 text-sm">
                                    <i data-feather="info" class="w-4 h-4 text-primary-600 flex-shrink-0 mt-0.5"></i>
                                    <span>Create members directly while disbursing loans for quick onboarding</span>
                                </p>
                                <p class="flex items-start gap-2 text-sm">
                                    <i data-feather="info" class="w-4 h-4 text-primary-600 flex-shrink-0 mt-0.5"></i>
                                    <span>All member details will be saved to the database</span>
                                </p>
                                <p class="flex items-start gap-2 text-sm">
                                    <i data-feather="info" class="w-4 h-4 text-primary-600 flex-shrink-0 mt-0.5"></i>
                                    <span>Use the existing member tab to disburse to registered members</span>
                                </p>
                            </div>
                        </x-card>
                    </div>
                </div>
            </div>
    </div>

    @push('scripts')
    <script>
        function calculateLoan() {
            // Calculation logic can be added here
        }
        feather.replace();
    </script>
    @endpush
</x-app-layout>
