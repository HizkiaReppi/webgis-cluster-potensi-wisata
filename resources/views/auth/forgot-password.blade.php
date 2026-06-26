@extends('layouts.auth')

@section('content')
<div class="max-w-md w-full mx-auto space-y-8">
    <div>
        <h2 class="text-center text-3xl font-extrabold text-gray-900 dark:text-white">
            Lupa Password
        </h2>
        <p class="mt-2 text-center text-sm text-gray-600 dark:text-gray-400">
            Masukkan email Anda untuk receive link reset password
        </p>
    </div>

        <form class="mt-8 space-y-6" action="{{ route('password.email') }}" method="POST">
            @csrf

            @if(session('status'))
                <div class="rounded-md bg-green-50 p-4 dark:bg-green-500/10">
                    <p class="text-sm text-green-800 dark:text-green-400">{{ session('status') }}</p>
                </div>
            @endif

            @if($errors->any())
                <div class="rounded-md bg-red-50 p-4 dark:bg-red-500/10">
                    <p class="text-sm text-red-800 dark:text-red-400">{{ $errors->first() }}</p>
                </div>
            @endif

            <div>
                <label for="email" class="sr-only">Email</label>
                <input id="email" name="email" type="email" autocomplete="email" required
                       value="{{ old('email') }}"
                       class="appearance-none rounded-md relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 focus:outline-none focus:ring-brand-500 focus:border-brand-500 focus:z-10 sm:text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-white"
                       placeholder="Email address">
            </div>

            <div>
                <button type="submit" class="group relative w-full flex justify-center py-2 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-brand-600 hover:bg-brand-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-500">
                    Kirim Link Reset Password
                </button>
            </div>

            <div class="text-center">
                <a href="{{ route('login') }}" class="font-medium text-brand-600 hover:text-brand-500 dark:text-brand-400">
                    Kembali ke Login
                </a>
            </div>
        </form>
</div>
@endsection