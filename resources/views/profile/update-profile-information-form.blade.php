<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900">{{ __('Informasi Pribadi') }}</h2>
        <p class="mt-1 text-sm text-gray-600">{{ __("Update biodatamu agar pesanan MakanYuk makin personal, sayang.") }}</p>
    </header>

    <form method="post" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        <!-- Nama (Users Table) -->
        <div>
            <x-input-label for="name" :value="__('Nama Lengkap')" />
            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $user->name)" required autofocus />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <!-- Email (Users Table) -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $user->email)" required />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />
        </div>

        <div class="border-t border-gray-100 pt-4 mt-4">
            <h3 class="text-sm font-bold text-success uppercase tracking-widest mb-4">Biodata Tambahan</h3>

            <!-- Jenis Kelamin (Profil Table) -->
            <div class="mb-4">
                <x-input-label for="jenis_kelamin" :value="__('Jenis Kelamin')" />
                <select id="jenis_kelamin" name="jenis_kelamin" class="mt-1 block w-full border-gray-300 focus:border-success focus:ring-success rounded-md shadow-sm">
                    <option value="">Pilih...</option>
                    <option value="Laki-laki" {{ old('jenis_kelamin', optional($user->profil)->jenis_kelamin) == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                    <option value="Perempuan" {{ old('jenis_kelamin', optional($user->profil)->jenis_kelamin) == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                </select>
            </div>

            <!-- Tanggal Lahir (Profil Table) -->
            <div class="mb-4">
                <x-input-label for="tanggal_lahir" :value="__('Tanggal Lahir')" />
                <x-text-input id="tanggal_lahir" name="tanggal_lahir" type="date" class="mt-1 block w-full" :value="old('tanggal_lahir', optional($user->profil)->tanggal_lahir)" />
            </div>

            <!-- Bio (Profil Table) -->
            <div class="mb-4">
                <x-input-label for="bio" :value="__('Bio / Catatan')" />
                <textarea id="bio" name="bio" class="mt-1 block w-full border-gray-300 focus:border-success focus:ring-success rounded-md shadow-sm" rows="3">{{ old('bio', optional($user->profil)->bio) }}</textarea>
            </div>

            <!-- Foto (Profil Table) -->
            <div class="mb-4">
                <x-input-label for="foto" :value="__('Foto Profil')" />
                @if(optional($user->profil)->foto)
                    <img src="{{ asset('storage/profil/' . $user->profil->foto) }}" class="h-20 w-20 rounded-full object-cover my-2 border">
                @endif
                <input id="foto" name="foto" type="file" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-success file:text-white hover:file:bg-success-dark" />
            </div>
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button class="bg-success hover:bg-success-dark">{{ __('Simpan') }}</x-primary-button>
            @if (session('status') === 'profile-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)" class="text-sm text-gray-600">{{ __('Tersimpan, sayang! ❤️') }}</p>
            @endif
        </div>
    </form>
</section>
