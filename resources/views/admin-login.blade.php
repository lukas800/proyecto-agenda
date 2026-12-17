@extends('layouts.app')

@section('title', 'Ingresar · Administración · Barbería')

@section('header-actions')
    <a href="{{ route('turnero') }}"
        class="rounded-lg border border-stone-200 bg-white px-4 py-2 text-sm font-semibold text-stone-700 shadow-sm transition hover:bg-stone-50">
        Ver turnero
    </a>
@endsection

@section('content')
    <div class="mx-auto max-w-sm">
        <div class="rounded-2xl border border-stone-200 bg-white p-6 shadow-sm">
            <div class="mb-5 text-center">
                <h1 class="text-xl font-bold tracking-tight">Acceso de administración</h1>
                <p class="mt-1 text-sm text-stone-500">Ingresá con tu usuario y contraseña.</p>
            </div>

            @if ($errors->any())
                <div class="mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-700">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('admin.login.submit') }}" class="space-y-4">
                @csrf
                <div>
                    <label for="admin-username" class="mb-1 block text-sm font-medium text-stone-700">Usuario</label>
                    <input type="text" id="admin-username" name="username" value="{{ old('username') }}" required autocomplete="username" autofocus
                        class="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm outline-none transition focus:border-amber-500 focus:ring-2 focus:ring-amber-200"
                        placeholder="Usuario">
                </div>
                <div>
                    <label for="admin-password" class="mb-1 block text-sm font-medium text-stone-700">Contraseña</label>
                    <input type="password" id="admin-password" name="password" required autocomplete="current-password"
                        class="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm outline-none transition focus:border-amber-500 focus:ring-2 focus:ring-amber-200"
                        placeholder="Contraseña">
                </div>
                <button type="submit"
                    class="w-full rounded-lg bg-stone-900 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-stone-800">
                    Ingresar
                </button>
            </form>
        </div>
    </div>
@endsection
