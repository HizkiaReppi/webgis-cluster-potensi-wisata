@props([
    'id' => 'confirmModal',
    'title' => 'Konfirmasi',
    'message' => 'Apakah Anda yakin ingin melanjutkan?',
    'confirmText' => 'Ya, Lanjutkan',
    'cancelText' => 'Batal',
    'type' => 'warning', // warning, danger, info, success
    'icon' => null,
])

@php
$typeStyles = [
    'warning' => [
        'bg' => 'bg-amber-500',
        'light' => 'bg-amber-100 dark:bg-amber-900/20',
        'text' => 'text-amber-600 dark:text-amber-400',
        'border' => 'border-amber-200 dark:border-amber-800',
    ],
    'danger' => [
        'bg' => 'bg-red-500',
        'light' => 'bg-red-100 dark:bg-red-900/20',
        'text' => 'text-red-600 dark:text-red-400',
        'border' => 'border-red-200 dark:border-red-800',
    ],
    'info' => [
        'bg' => 'bg-blue-500',
        'light' => 'bg-blue-100 dark:bg-blue-900/20',
        'text' => 'text-blue-600 dark:text-blue-400',
        'border' => 'border-blue-200 dark:border-blue-800',
    ],
    'success' => [
        'bg' => 'bg-green-500',
        'light' => 'bg-green-100 dark:bg-green-900/20',
        'text' => 'text-green-600 dark:text-green-400',
        'border' => 'border-green-200 dark:border-green-800',
    ],
];

$style = $typeStyles[$type] ?? $typeStyles['warning'];
@endphp

<div
    x-data="{ show: false }"
    x-on:open-confirm.window="$event.detail.id === '{{ $id }}' && (show = true)"
    x-on:close-confirm.window="$event.detail.id === '{{ $id }}' && (show = false)"
    x-on:keydown.escape.window="show = false"
>
    <!-- Modal Backdrop -->
    <div
        x-show="show"
        x-transition:enter="ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-sm"
        @click="show = false"
    >
        <!-- Modal Content -->
        <div
            x-show="show"
            x-transition:enter="ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="ease-in duration-150"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95"
            class="w-full max-w-md bg-white dark:bg-gray-800 rounded-2xl shadow-2xl overflow-hidden"
            @click.stop
        >
            <!-- Icon Header -->
            <div class="relative px-6 pt-8 pb-4 text-center">
                <div class="absolute inset-0 bg-gradient-to-b from-{{ explode('-', $type)[0] }}-50/50 to-transparent dark:from-{{ explode('-', $type)[0] }}-900/10"></div>
                <div class="relative">
                    @if($icon)
                        {!! $icon !!}
                    @else
                        @if($type === 'danger')
                            <div class="w-16 h-16 mx-auto bg-red-100 dark:bg-red-900/30 rounded-full flex items-center justify-center mb-4">
                                <svg class="w-8 h-8 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                                </svg>
                            </div>
                        @elseif($type === 'warning')
                            <div class="w-16 h-16 mx-auto bg-amber-100 dark:bg-amber-900/30 rounded-full flex items-center justify-center mb-4">
                                <svg class="w-8 h-8 text-amber-600 dark:text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                        @elseif($type === 'success')
                            <div class="w-16 h-16 mx-auto bg-green-100 dark:bg-green-900/30 rounded-full flex items-center justify-center mb-4">
                                <svg class="w-8 h-8 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                        @else
                            <div class="w-16 h-16 mx-auto bg-blue-100 dark:bg-blue-900/30 rounded-full flex items-center justify-center mb-4">
                                <svg class="w-8 h-8 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                        @endif
                    @endif
                </div>
            </div>

            <!-- Content -->
            <div class="px-6 pb-6 text-center">
                <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2">{{ $title }}</h3>
                <p class="text-gray-600 dark:text-gray-400">{{ $message }}</p>

                @if(isset($slot) && $slot->isNotEmpty())
                    <div class="mt-4 p-4 bg-gray-50 dark:bg-gray-700/50 rounded-xl border border-gray-200 dark:border-gray-700 text-left text-sm text-gray-600 dark:text-gray-300">
                        {{ $slot }}
                    </div>
                @endif
            </div>

            <!-- Actions -->
            <div class="px-6 pb-6 flex gap-3">
                <button
                    type="button"
                    @click="show = false"
                    class="flex-1 px-4 py-2.5 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-xl hover:bg-gray-200 dark:hover:bg-gray-600 transition-colors font-medium"
                >
                    {{ $cancelText }}
                </button>
                <button
                    type="button"
                    x-on:click="
                        show = false;
                        $dispatch('confirm-{{ Str::slug($id, '-') }}', { id: '{{ $id }}' });
                    "
                    class="flex-1 px-4 py-2.5 {{ $style['bg'] }} text-white rounded-xl hover:opacity-90 transition-opacity font-medium shadow-lg"
                >
                    {{ $confirmText }}
                </button>
            </div>
        </div>
    </div>
</div>