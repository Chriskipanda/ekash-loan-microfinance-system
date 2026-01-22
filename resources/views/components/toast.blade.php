<div
    x-data="{
        show: false,
        message: '',
        type: 'success',
        timeout: null,
        showToast(detail) {
            this.message = detail.message;
            this.type = detail.type || 'success';
            this.show = true;
            clearTimeout(this.timeout);
            this.timeout = setTimeout(() => this.show = false, 5000);
        }
    }"
    x-show="show"
    x-on:show-toast.window="showToast($event.detail)"
    x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="opacity-0 transform translate-y-2"
    x-transition:enter-end="opacity-100 transform translate-y-0"
    x-transition:leave="transition ease-in duration-200"
    x-transition:leave-start="opacity-100 transform translate-y-0"
    x-transition:leave-end="opacity-0 transform translate-y-2"
    class="fixed bottom-6 right-6 z-50 p-4 rounded-lg shadow-lg flex items-center gap-3 max-w-md"
    :class="{
        'bg-success-600 text-white border-l-4 border-success-700': type === 'success',
        'bg-danger-600 text-white border-l-4 border-danger-700': type === 'error',
        'bg-warning-600 text-white border-l-4 border-warning-700': type === 'warning',
        'bg-info-600 text-white border-l-4 border-info-700': type === 'info'
    }"
    style="display: none;"
>
    <div class="flex-shrink-0">
        <i x-show="type === 'success'" data-feather="check-circle" class="w-5 h-5"></i>
        <i x-show="type === 'error'" data-feather="alert-circle" class="w-5 h-5"></i>
        <i x-show="type === 'warning'" data-feather="alert-triangle" class="w-5 h-5"></i>
        <i x-show="type === 'info'" data-feather="info" class="w-5 h-5"></i>
    </div>
    <div class="text-sm font-medium" x-text="message"></div>
    <button @click="show = false" class="ml-auto -mr-2 p-1 hover:opacity-75 transition-opacity">
        <i data-feather="x" class="w-4 h-4"></i>
    </button>
</div>
