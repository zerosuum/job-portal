<x-guest-layout>
  <div class="max-w-3xl mx-auto">
    <h1 class="text-4xl font-bold text-gray-900">Selamat datang di JobPortal</h1>
    <p class="mt-3 text-gray-600">Platform sederhana untuk belajar autentikasi dan role-based access.</p>

    <div class="mt-8 flex flex-wrap gap-3">
      @guest
        <a href="{{ route('login') }}" class="inline-flex items-center rounded-lg bg-gray-900 px-5 py-2.5 text-sm font-medium text-white hover:bg-gray-800">Login</a>
        <a href="{{ route('register') }}" class="inline-flex items-center rounded-lg border border-gray-200 bg-white px-5 py-2.5 text-sm font-medium text-gray-800 hover:bg-gray-50">Register</a>
      @else
        <a href="{{ route('dashboard') }}" class="inline-flex items-center rounded-lg bg-gray-900 px-5 py-2.5 text-sm font-medium text-white hover:bg-gray-800">Buka Dashboard</a>
      @endguest
      <a href="{{ route('about') }}" class="inline-flex items-center rounded-lg border border-gray-200 bg-gray-100 px-5 py-2.5 text-sm font-medium text-gray-800 hover:bg-gray-200">Tentang</a>
    </div>
  </div>
</x-guest-layout>