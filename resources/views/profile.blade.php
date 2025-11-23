<x-app-layout>
  <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Profil</h2></x-slot>
  <div class="bg-white shadow-sm sm:rounded-lg p-6 max-w-3xl">
    <p class="mb-2">Nama: <strong>{{ Auth::user()->name }}</strong></p>
    <p class="mb-2">Email: {{ Auth::user()->email }}</p>
    <p class="mb-2">Role: <strong>{{ Auth::user()->role }}</strong></p>
    <p class="text-sm text-gray-500">Halaman ini hanya untuk user login.</p>
  </div>
</x-app-layout>