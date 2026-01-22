<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-3xl font-bold text-secondary-900">Create New Member</h1>
            <p class="text-secondary-500 mt-1">Add a new member to the system</p>
        </div>
    </x-slot>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Form -->
        <div class="lg:col-span-2">
            <x-card bordered>
                <form method="POST" action="{{ route('members.store') }}" class="space-y-6">
                    @csrf

                    <!-- Personal Information -->
                    <div>
                        <h3 class="text-lg font-semibold text-secondary-900 mb-4">Personal Information</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <x-form-group label="First Name" required error="{{ $errors->first('first_name') }}">
                                <x-input 
                                    type="text"
                                    name="first_name" 
                                    placeholder="Enter first name"
                                    value="{{ old('first_name') }}"
                                    :error="$errors->has('first_name')"
                                />
                            </x-form-group>

                            <x-form-group label="Last Name" required error="{{ $errors->first('last_name') }}">
                                <x-input 
                                    type="text"
                                    name="last_name" 
                                    placeholder="Enter last name"
                                    value="{{ old('last_name') }}"
                                    :error="$errors->has('last_name')"
                                />
                            </x-form-group>
                        </div>
                    </div>

                    <!-- Contact Information -->
                    <div>
                        <h3 class="text-lg font-semibold text-secondary-900 mb-4">Contact Information</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <x-form-group label="Phone Number" required error="{{ $errors->first('phone') }}">
                                <x-input 
                                    type="tel"
                                    name="phone" 
                                    placeholder="+234..."
                                    value="{{ old('phone') }}"
                                    :error="$errors->has('phone')"
                                />
                            </x-form-group>

                            <x-form-group label="Email Address" error="{{ $errors->first('email') }}">
                                <x-input 
                                    type="email"
                                    name="email" 
                                    placeholder="email@example.com"
                                    value="{{ old('email') }}"
                                    :error="$errors->has('email')"
                                />
                            </x-form-group>
                        </div>
                    </div>

                    <!-- Address Information -->
                    <div>
                        <h3 class="text-lg font-semibold text-secondary-900 mb-4">Address Information</h3>
                        <x-form-group label="Home Address" required error="{{ $errors->first('home_address') }}">
                            <x-textarea 
                                name="home_address" 
                                placeholder="Enter home address"
                                :error="$errors->has('home_address')"
                                rows="3"
                            >{{ old('home_address') }}</x-textarea>
                        </x-form-group>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                            <x-form-group label="LGA" error="{{ $errors->first('lga') }}">
                                <x-input 
                                    type="text"
                                    name="lga" 
                                    placeholder="Local Government Area"
                                    value="{{ old('lga') }}"
                                    :error="$errors->has('lga')"
                                />
                            </x-form-group>

                            <x-form-group label="State" error="{{ $errors->first('state') }}">
                                <x-input 
                                    type="text"
                                    name="state" 
                                    placeholder="State"
                                    value="{{ old('state') }}"
                                    :error="$errors->has('state')"
                                />
                            </x-form-group>
                        </div>
                    </div>

                    <!-- Business Information -->
                    <div>
                        <h3 class="text-lg font-semibold text-secondary-900 mb-4">Business Information</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <x-form-group label="Business Type" error="{{ $errors->first('business_type') }}">
                                <x-input 
                                    type="text"
                                    name="business_type" 
                                    placeholder="Type of business"
                                    value="{{ old('business_type') }}"
                                    :error="$errors->has('business_type')"
                                />
                            </x-form-group>

                            <x-form-group label="Annual Income" error="{{ $errors->first('annual_income') }}">
                                <x-input 
                                    type="number"
                                    name="annual_income" 
                                    placeholder="Annual income"
                                    value="{{ old('annual_income') }}"
                                    :error="$errors->has('annual_income')"
                                />
                            </x-form-group>
                        </div>
                    </div>

                    <!-- Form Actions -->
                    <div class="flex gap-3 pt-6 border-t border-secondary-200">
                        <x-button type="submit" variant="primary">
                            <i data-feather="check" class="w-4 h-4"></i>
                            Create Member
                        </x-button>
                        <a href="{{ route('members.index') }}" class="px-4 py-2 border border-secondary-300 rounded-lg hover:bg-secondary-50 transition-colors">
                            Cancel
                        </a>
                    </div>
                </form>
            </x-card>
        </div>

        <!-- Info Panel -->
        <div class="space-y-6">
            <x-card title="Required Fields" bordered>
                <div class="space-y-3">
                    <div class="flex items-start gap-3">
                        <i data-feather="check-circle" class="w-5 h-5 text-success-600 flex-shrink-0 mt-0.5"></i>
                        <div>
                            <p class="font-medium text-secondary-900">First & Last Name</p>
                            <p class="text-sm text-secondary-500">Member's full name</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <i data-feather="check-circle" class="w-5 h-5 text-success-600 flex-shrink-0 mt-0.5"></i>
                        <div>
                            <p class="font-medium text-secondary-900">Phone Number</p>
                            <p class="text-sm text-secondary-500">Contact number</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <i data-feather="check-circle" class="w-5 h-5 text-success-600 flex-shrink-0 mt-0.5"></i>
                        <div>
                            <p class="font-medium text-secondary-900">Home Address</p>
                            <p class="text-sm text-secondary-500">Residential address</p>
                        </div>
                    </div>
                </div>
            </x-card>

            <x-card title="Helpful Tips" bordered>
                <div class="space-y-3 text-sm">
                    <p class="flex items-start gap-2">
                        <i data-feather="info" class="w-4 h-4 text-info-600 flex-shrink-0 mt-0.5"></i>
                        <span>Ensure all contact information is verified before adding</span>
                    </p>
                    <p class="flex items-start gap-2">
                        <i data-feather="info" class="w-4 h-4 text-info-600 flex-shrink-0 mt-0.5"></i>
                        <span>Phone number should be unique in the system</span>
                    </p>
                </div>
            </x-card>
        </div>
    </div>

    @push('scripts')
    <script>
        feather.replace();
    </script>
    @endpush
</x-app-layout>
