<nav class="bg-white dark:bg-gray-900 border-b border-gray-200 dark:border-gray-700">
  <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
    <div class="flex h-14 items-center justify-between">


      <div class="flex items-center gap-6">
        <a href="{{ route('home') }}" class="font-semibold">JobPortal</a>
        <a href="{{ url('/about') }}" class="text-sm text-gray-600 dark:text-gray-300 hover:underline">About</a>

        @auth
          <a href="{{ route('dashboard') }}" class="text-sm text-gray-600 dark:text-gray-300 hover:underline">Dashboard</a>
          <a href="{{ route('profil') }}" class="text-sm text-gray-600 dark:text-gray-300 hover:underline">Profil</a>

          @if(auth()->user()->role === 'admin')
            <a href="{{ route('admin.jobs.index') }}" class="text-sm text-indigo-600 dark:text-indigo-300 font-medium hover:underline">
              Admin: Jobs
            </a>
          @endif
        @endauth
      </div>

      <div class="flex items-center gap-3">
        @guest
          <a href="{{ route('login') }}" class="text-sm text-gray-600 dark:text-gray-300 hover:underline">Login</a>
          <a href="{{ route('register') }}" class="text-sm text-white bg-indigo-600 hover:bg-indigo-700 px-3 py-1.5 rounded">
            Register
          </a>
        @endguest

        @auth
          <span class="hidden sm:inline text-sm text-gray-600 dark:text-gray-300">
            {{ auth()->user()->name }} ({{ auth()->user()->role }})
          </span>
          <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button
              type="submit"
              class="text-sm text-white bg-rose-600 hover:bg-rose-700 px-3 py-1.5 rounded">
              Logout
            </button>
          </form>
        @endauth
      </div>
    </div>
  </div>
</nav>