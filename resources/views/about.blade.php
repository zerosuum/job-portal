<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">Tentang Aplikasi</h2>
  </x-slot>

  <div class="bg-white shadow-sm sm:rounded-lg p-6 max-w-3xl">
    <h1 class="text-2xl font-bold mb-2">Tentang JobPortal</h1>
    <p class="text-gray-600 mb-4">
      JobPortal adalah aplikasi Laravel sederhana untuk mempelajari autentikasi dan role-based access (Admin & User).
    </p>
    <div class="flex gap-3">
      <a href="{{ route('dashboard') }}"
         class="inline-flex items-center rounded-lg px-4 py-2 text-sm border border-gray-200 bg-white hover:bg-gray-50">
         Kembali ke Dashboard
      </a>
      @if(auth()->user()?->role === 'admin')
        <a href="{{ route('admin.jobs.index') }}"
           class="inline-flex items-center rounded-lg px-4 py-2 text-sm bg-gray-900 text-white hover:bg-gray-800">
           Kelola Lowongan
        </a>
      @endif
    </div>
  </div>
</x-app-layout>