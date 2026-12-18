@extends('layouts.app')

@section('content')
    <main class="flex min-h-screen items-center justify-center px-4 py-10">
        <div class="w-full max-w-md">
            <a href="/" class="mb-6 block text-center text-3xl font-bold tracking-tight">Nia</a>

            <div class="rounded-xl bg-white p-8 shadow-sm ring-1 ring-gray-200">
                <h1 class="mb-6 text-xl font-semibold">@yield('heading')</h1>

                @yield('auth_content')
            </div>

            <div class="mt-4 text-center text-sm text-gray-600">
                @yield('auth_footer')
            </div>
        </div>
    </main>
@endsection
