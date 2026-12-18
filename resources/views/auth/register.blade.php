@extends('layouts.auth')

@section('title', 'Créer un compte')
@section('heading', 'Créer un compte')

@section('auth_content')
    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <div>
            <label for="name" class="mb-1 block text-sm font-medium">Pseudo</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}"
                   autocomplete="username" required autofocus
                   class="w-full rounded-lg border px-3 py-2 @error('name') border-red-500 @else border-gray-300 @enderror">
            @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="email" class="mb-1 block text-sm font-medium">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}"
                   autocomplete="email" required
                   class="w-full rounded-lg border px-3 py-2 @error('email') border-red-500 @else border-gray-300 @enderror">
            @error('email') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="password" class="mb-1 block text-sm font-medium">Mot de passe</label>
            <input id="password" type="password" name="password"
                   autocomplete="new-password" required
                   class="w-full rounded-lg border px-3 py-2 @error('password') border-red-500 @else border-gray-300 @enderror">
            @error('password') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="password_confirmation" class="mb-1 block text-sm font-medium">Confirmation du mot de passe</label>
            <input id="password_confirmation" type="password" name="password_confirmation"
                   autocomplete="new-password" required
                   class="w-full rounded-lg border border-gray-300 px-3 py-2">
        </div>

        <button type="submit"
                class="w-full rounded-lg bg-gray-900 px-4 py-2 font-medium text-white hover:bg-gray-700">
            S'inscrire
        </button>
    </form>
@endsection

@section('auth_footer')
    @if (Route::has('login'))
        Déjà un compte ? <a href="{{ route('login') }}" class="font-medium underline">Se connecter</a>
    @endif
@endsection
