<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-slate-800 leading-tight tracking-tight">
            {{ __('Account Settings') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-slate-50/30 min-h-screen">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-8">
            <!-- Profile Header & User Details -->
            <div class="p-6 sm:p-10 bg-white shadow-sm sm:rounded-2xl border border-slate-100 transition-all">
                <div class="max-w-2xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <!-- Password Security -->
            <div class="p-6 sm:p-10 bg-white shadow-sm sm:rounded-2xl border border-slate-100 transition-all">
                <div class="max-w-2xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <!-- Danger Zone -->
            <div class="p-6 sm:p-10 bg-rose-50/50 shadow-sm sm:rounded-2xl border border-rose-100/50 transition-all relative overflow-hidden">
                <div class="absolute top-0 left-0 w-1 h-full bg-rose-500"></div>
                <div class="max-w-2xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
