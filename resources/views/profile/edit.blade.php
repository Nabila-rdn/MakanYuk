<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Pengaturan Profil MakanYuk') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Bagian Informasi Profil & Biodata -->
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg border-l-4 border-success">
                <div class="max-w-xl">
                    @include('profile.update-profile-information-form')
                </div>
            </div>

            <!-- Bagian Ganti Password -->
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.update-password-form')
                </div>
            </div>

            <!-- Bagian Hapus Akun -->
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg border-l-4 border-danger">
                <div class="max-w-xl">
                    @include('profile.delete-user-form')
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
