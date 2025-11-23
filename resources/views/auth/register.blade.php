<x-guest-layout>
  <h1 class="text-xl font-semibold mb-4">Daftar</h1>
  <form method="POST" action="{{ route('register') }}" class="space-y-4">@csrf
    <div>
      <label for="name" class="block text-sm font-medium text-gray-700">Nama</label>
      <input id="name" name="name" type="text" required autofocus
             class="mt-1 block w-full rounded-md border-gray-300 focus:border-gray-900 focus:ring-gray-900">
      @error('name') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
    </div>
    <div>
      <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
      <input id="email" name="email" type="email" required
             class="mt-1 block w-full rounded-md border-gray-300 focus:border-gray-900 focus:ring-gray-900">
      @error('email') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
    </div>
    <div>
      <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
      <input id="password" name="password" type="password" required autocomplete="new-password"
             class="mt-1 block w-full rounded-md border-gray-300 focus:border-gray-900 focus:ring-gray-900">
      @error('password') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
    </div>
    <div>
      <label for="password_confirmation" class="block text-sm font-medium text-gray-700">Konfirmasi Password</label>
      <input id="password_confirmation" name="password_confirmation" type="password" required
             class="mt-1 block w-full rounded-md border-gray-300 focus:border-gray-900 focus:ring-gray-900">
    </div>
    <button class="w-full rounded-md bg-gray-900 px-4 py-2 text-sm font-medium text-white hover:bg-gray-800">Daftar</button>
    <p class="text-sm text-gray-600">Sudah punya akun? <a href="{{ route('login') }}" class="text-gray-900 hover:underline">Masuk</a></p>
  </form>
</x-guest-layout>