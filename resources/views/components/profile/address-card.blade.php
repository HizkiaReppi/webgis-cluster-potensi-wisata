<div class="p-5 border border-gray-200 rounded-2xl dark:border-gray-800 lg:p-6">
    <div class="flex flex-col gap-6 lg:flex-row lg:items-start lg:justify-between">
        <div>
            <h4 class="text-lg font-semibold text-gray-800 dark:text-white/90 lg:mb-6">Aktivitas</h4>

            <div class="grid grid-cols-1 gap-4 lg:grid-cols-2 lg:gap-7 2xl:gap-x-32">
                <div>
                    <p class="mb-2 text-xs leading-normal text-gray-500 dark:text-gray-400">Login Terakhir</p>
                    <p class="text-sm font-medium text-gray-800 dark:text-white/90">
                        {{ auth()->user()->last_login_at ? auth()->user()->last_login_at->format('d M Y, H:i') : '-' }}
                    </p>
                </div>

                <div>
                    <p class="mb-2 text-xs leading-normal text-gray-500 dark:text-gray-400">IP Address</p>
                    <p class="text-sm font-medium text-gray-800 dark:text-white/90">
                        {{ auth()->user()->last_login_ip ?? '-' }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
