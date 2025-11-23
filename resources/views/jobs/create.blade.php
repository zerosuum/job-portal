<x-app-layout>
  <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Tambah Lowongan</h2></x-slot>
  <div class="max-w-3xl">
    <div class="bg-white shadow-sm sm:rounded-lg p-6">
      <form method="POST" action="{{ route('admin.jobs.store') }}" enctype="multipart/form-data" class="space-y-4">
        @csrf
        <x-input-label for="title" value="Judul" /><x-text-input id="title" name="title" class="block w-full" :value="old('title')" required /><x-input-error :messages="$errors->get('title')" class="mt-1" />
        <x-input-label for="company" value="Perusahaan" /><x-text-input id="company" name="company" class="block w-full" :value="old('company')" required /><x-input-error :messages="$errors->get('company')" class="mt-1" />
        <x-input-label for="location" value="Lokasi" /><x-text-input id="location" name="location" class="block w-full" :value="old('location')" required /><x-input-error :messages="$errors->get('location')" class="mt-1" />
        <x-input-label for="salary" value="Gaji (angka)" /><x-text-input id="salary" name="salary" type="number" class="block w-full" :value="old('salary')" /><x-input-error :messages="$errors->get('salary')" class="mt-1" />
        <div>
          <x-input-label for="job_type" value="Tipe Pekerjaan" />
          <select id="job_type" name="job_type" class="mt-1 block w-full rounded-md border-gray-300 focus:border-gray-900 focus:ring-gray-900">
            <option value="Full-time" @selected(old('job_type')==='Full-time')>Full-time</option>
            <option value="Part-time" @selected(old('job_type')==='Part-time')>Part-time</option>
          </select>
          <x-input-error :messages="$errors->get('job_type')" class="mt-1" />
        </div>
        <x-input-label for="logo" value="Logo (jpg/png)" /><input id="logo" name="logo" type="file" accept="image/*" class="mt-1 block w-full"><x-input-error :messages="$errors->get('logo')" class="mt-1" />
        <x-input-label for="description" value="Deskripsi" /><textarea id="description" name="description" rows="6" class="mt-1 block w-full rounded-md border-gray-300 focus:border-gray-900 focus:ring-gray-900" required>{{ old('description') }}</textarea><x-input-error :messages="$errors->get('description')" class="mt-1" />
        <div class="flex items-center gap-3 pt-2">
          <x-primary-button>Simpan</x-primary-button>
          <a href="{{ route('admin.jobs.index') }}" class="rounded-lg px-4 py-2 text-sm border border-gray-200 bg-white hover:bg-gray-50">Batal</a>
        </div>
      </form>
    </div>
  </div>
</x-app-layout>