<div class="p-5 mb-6 border border-gray-200 rounded-2xl dark:border-gray-800 lg:p-6">
    <div class="flex flex-col gap-6 lg:flex-row lg:items-start lg:justify-between">
        <div>
            <h4 class="text-lg font-semibold text-gray-800 dark:text-white/90 lg:mb-6">
                Informasi Akun
            </h4>

            <div class="grid grid-cols-1 gap-4 lg:grid-cols-2 lg:gap-7 2xl:gap-x-32">
                <div>
                    <p class="mb-2 text-xs leading-normal text-gray-500 dark:text-gray-400">Nama</p>
                    <p class="text-sm font-medium text-gray-800 dark:text-white/90">{{ auth()->user()->name ?? '-' }}</p>
                </div>

                <div>
                    <p class="mb-2 text-xs leading-normal text-gray-500 dark:text-gray-400">Email</p>
                    <p class="text-sm font-medium text-gray-800 dark:text-white/90">{{ auth()->user()->email ?? '-' }}</p>
                </div>

                <div>
                    <p class="mb-2 text-xs leading-normal text-gray-500 dark:text-gray-400">Role</p>
                    <p class="text-sm font-medium text-gray-800 dark:text-white/90">
                        <span class="inline-flex items-center rounded-full bg-brand-500/10 px-2.5 py-0.5 text-xs font-medium text-brand-500">
                            {{ ucfirst(auth()->user()->role ?? 'guest') }}
                        </span>
                    </p>
                </div>

                <div>
                    <p class="mb-2 text-xs leading-normal text-gray-500 dark:text-gray-400">Terdaftar</p>
                    <p class="text-sm font-medium text-gray-800 dark:text-white/90">
                        {{ auth()->user()->created_at ? auth()->user()->created_at->format('d M Y') : '-' }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
