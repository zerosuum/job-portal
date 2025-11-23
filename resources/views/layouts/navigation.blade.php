<nav class="navbar bg-white border-b border-gray-200 h-16 flex items-center justify-between px-6">
  {{-- Left Section: Brand + Navigation --}}
  <div class="flex items-center gap-10">
    {{-- Brand --}}
    <a href="{{ route('dashboard') }}" class="font-semibold text-gray-900 text-lg">Laravel</a>

    {{-- Navigation Links --}}
    <div class="flex items-center gap-8">
      <a href="{{ route('dashboard') }}"
         class="{{ request()->routeIs('dashboard') ? 'nav-link-active' : 'nav-link' }}">
        Dashboard
      </a>

      @if(auth()->user() && auth()->user()->role === 'admin')
        <a href="{{ route('admin.jobs.index') }}"
           class="{{ request()->routeIs('admin.jobs.*') ? 'nav-link-active' : 'nav-link' }}">
          Lowongan
        </a>
      @endif
    </div>
  </div>

  {{-- Right Section: Dropdown / Auth --}}
  <div class="flex items-center gap-4">
    @auth
      <x-dropdown align="right" width="48">
        <x-slot name="trigger">
          <button
            class="inline-flex items-center px-3 py-2 text-sm rounded-md text-gray-600 hover:text-gray-900">
            <span class="truncate max-w-[10rem]">{{ Auth::user()->name }}</span>
            <svg class="ms-2 h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
              <path fill-rule="evenodd"
                    d="M5.23 7.21a.75.75 0 011.06.02L10 10.94l3.71-3.71a.75.75 0 111.08 1.04l-4.25 4.25a.75.75 0 01-1.06 0L5.21 8.27a.75.75 0 01.02-1.06z"
                    clip-rule="evenodd" />
            </svg>
          </button>
        </x-slot>

        <x-slot name="content">
          <x-dropdown-link :href="route('profile.edit')">
            {{ __('Profile') }}
          </x-dropdown-link>

          <form method="POST" action="{{ route('logout') }}">
            @csrf
            <x-dropdown-link :href="route('logout')"
              onclick="event.preventDefault(); this.closest('form').submit();">
              {{ __('Log Out') }}
            </x-dropdown-link>
          </form>
        </x-slot>
      </x-dropdown>
    @else
      <a href="{{ route('login') }}"
         class="text-sm text-gray-600 hover:text-gray-900 transition">Login</a>
      <a href="{{ route('register') }}"
         class="rounded-lg px-3 py-1.5 text-sm bg-gray-900 text-white hover:bg-gray-800 transition">
        Register
      </a>
    @endauth
  </div>
</nav>