<x-app-layout>
    <x-slot name="header">
        <h2 class="font-extrabold text-2xl text-slate-800 leading-tight bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">
            {{ __('Profile') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="p-4 sm:p-8 bg-white/80 backdrop-blur-md border border-white/50 overflow-hidden shadow-xl rounded-2xl">
                <div class="max-w-xl text-slate-750">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white/80 backdrop-blur-md border border-white/50 overflow-hidden shadow-xl rounded-2xl">
                <div class="max-w-xl text-slate-750">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white/80 backdrop-blur-md border border-white/50 overflow-hidden shadow-xl rounded-2xl">
                <div class="max-w-xl text-slate-750">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
