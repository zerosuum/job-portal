<x-app-layout>
  <x-slot name="header">
    <h2 class="text-xl sm:text-2xl font-semibold text-gray-800">Dashboard</h2>
  </x-slot>

  <div class="space-y-6">
    <div class="card card-pad">
      <p>
        Hai, <strong>{{ auth()->user()->name }}</strong>
        (Role: {{ ucfirst(auth()->user()->role) }})
      </p>
      <p class="text-sm text-gray-500 mt-1">
        Email: {{ auth()->user()->email }}
      </p>
    </div>

    <div class="card card-pad">
      <h3 class="text-lg font-semibold mb-4">Quick Actions</h3>
      <div class="flex flex-wrap gap-3">
        <a href="{{ route('about') }}"
           class="inline-flex items-center justify-center rounded-lg px-4 py-2 text-sm font-medium bg-white border border-gray-200 text-gray-800 hover:bg-gray-50">
          Tentang Aplikasi
        </a>

        @if(auth()->user()->role === 'admin')
          <a href="{{ route('admin.jobs.index') }}"
             class="inline-flex items-center justify-center rounded-lg px-4 py-2 text-sm font-medium bg-gray-900 text-white hover:bg-gray-800">
            Kelola Lowongan
          </a>
          <a href="{{ route('admin.jobs.create') }}"
             class="inline-flex items-center justify-center rounded-lg px-4 py-2 text-sm font-medium bg-gray-900 text-white hover:bg-gray-800">
            + Tambah Lowongan
          </a>
        @else
          <a href="{{ route('jobs.index') }}"
             class="inline-flex items-center justify-center rounded-lg px-4 py-2 text-sm font-medium bg-gray-900 text-white hover:bg-gray-800">
            Lihat Lowongan
          </a>

          <a href="{{ route('applications.mine') }}"
            class="inline-flex items-center justify-center rounded-lg px-4 py-2 text-sm font-medium bg-white border border-gray-200 text-gray-800 hover:bg-gray-50">
            Riwayat Lamaran
          </a>
        @endif
      </div>
    </div>
    @if(auth()->user()->role === 'admin')
<div class="card card-pad">
  <h3 class="font-semibold mb-2">Notifikasi Terbaru</h3>

  @forelse($notifications as $notif)
    <div class="p-2 border-b border-gray-200">
        <p class="text-sm text-gray-700">
            {{ $notif->data['message'] ?? 'Notifikasi baru' }}
        </p>
        <p class="text-xs text-gray-500">
            {{ $notif->created_at->diffForHumans() }}
        </p>
    </div>
  @empty
    <p class="text-sm text-gray-500">Belum ada notifikasi.</p>
  @endforelse
</div>
@endif

  </div>
</x-app-layout>