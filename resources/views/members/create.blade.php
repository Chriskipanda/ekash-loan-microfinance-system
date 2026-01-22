<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-slate-800 leading-tight">
            {{ __('Onboard New Member') }}
        </h2>
    </x-slot>

    <form x-data="{ isSubmitting: false }" @submit="isSubmitting = true" method="POST" action="{{ route('members.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="space-y-8">

            <!-- Member Info Card -->
            <div class="bg-white p-6 rounded-lg shadow-sm"> <!-- ... card content ... --> </div>

            <!-- Address Info Card -->
            <div class="bg-white p-6 rounded-lg shadow-sm"> <!-- ... card content ... --> </div>

            <!-- Document Upload Card -->
            <div class="bg-white p-6 rounded-lg shadow-sm"> <!-- ... card content ... --> </div>

            <!-- Action Bar -->
            <div class="bg-white sticky bottom-0 p-4 border-t border-slate-200 shadow-t-sm">
                <div class="flex justify-end">
                    <a href="{{ route('members.index') }}" class="px-4 py-2 text-sm font-medium text-slate-700 bg-white border border-slate-300 rounded-lg hover:bg-slate-50">Cancel</a>
                    <button type="submit" :disabled="isSubmitting" class="ml-3 inline-flex items-center px-4 py-2 bg-primary-600 border border-transparent rounded-lg font-semibold text-sm text-white hover:bg-primary-700 disabled:opacity-50 disabled:cursor-not-allowed">
                        <span x-show="isSubmitting" class="animate-spin -ml-1 mr-3 h-5 w-5 text-white">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                        </span>
                        <span x-show="!isSubmitting">Save Member</span>
                        <span x-show="isSubmitting">Saving...</span>
                    </button>
                </div>
            </div>
        </div>
    </form>
</x-app-layout>
