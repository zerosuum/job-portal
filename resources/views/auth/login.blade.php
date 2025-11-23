<x-guest-layout>
  <h1 class="text-xl font-semibold mb-4">Masuk</h1>
  <form method="POST" action="{{ route('login') }}" class="space-y-4">@csrf
    <div>
      <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
      <input id="email" name="email" type="email" required autofocus autocomplete="username"
             class="mt-1 block w-full rounded-md border-gray-300 focus:border-gray-900 focus:ring-gray-900">
      @error('email') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
    </div>
    <div>
      <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
      <input id="password" name="password" type="password" required autocomplete="current-password"
             class="mt-1 block w-full rounded-md border-gray-300 focus:border-gray-900 focus:ring-gray-900">
      @error('password') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
    </div>
    <div class="flex items-center justify-between">
      <label class="inline-flex items-center gap-2 text-sm text-gray-700">
        <input type="checkbox" name="remember" class="rounded border-gray-300 text-gray-900 focus:ring-gray-900"> Remember me
      </label>
      @if(Route::has('password.request'))
        <a class="text-sm text-gray-600 hover:text-gray-900" href="{{ route('password.request') }}">Lupa password?</a>
      @endif
    </div>
    <button class="w-full rounded-md bg-gray-900 px-4 py-2 text-sm font-medium text-white hover:bg-gray-800">Log in</button>
    <p class="text-sm text-gray-600">Belum punya akun? <a href="{{ route('register') }}" class="text-gray-900 hover:underline">Daftar</a></p>
  </form>
</x-guest-layout>