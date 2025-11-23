<x-app-layout>
  <x-slot name="header">
    <h2 class="text-xl sm:text-2xl font-semibold text-gray-800">
      Daftar Pelamar — {{ $job->title }}
    </h2>
  </x-slot>

  <div class="card card-pad">
    <div class="overflow-x-auto">

    <p class="text-gray-600 mb-4">
      Kelola pelamar untuk lowongan <strong>{{ $job->title }}</strong>
      di <strong>{{ $job->company }}</strong>.
    </p>

    <div class="flex items-center justify-between mb-4">
        <a href="{{ route('admin.jobs.index') }}"
                    class="text-sm text-gray-600 hover:text-gray-900">
                    ← Kembali ke daftar lowongan
        </a>

        <a href="{{ route('admin.applications.export', $job) }}"
                    class="inline-flex items-center rounded-lg px-3 py-1.5 text-sm bg-slate-900 text-white hover:bg-slate-800">
                    Export ke Excel
        </a>
    </div>

    @if($applications->isEmpty())
      <p class="text-sm text-gray-500 text-center py-8">
        Belum ada pelamar untuk lowongan ini.
      </p>
    @else
      <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
          <thead class="bg-gray-50">
            <tr>
              <th class="px-4 py-3 text-left font-medium text-gray-500 uppercase tracking-wider">
                Nama Pelamar
              </th>
              <th class="px-4 py-3 text-left font-medium text-gray-500 uppercase tracking-wider">
                Email
              </th>
              <th class="px-4 py-3 text-left font-medium text-gray-500 uppercase tracking-wider">
                CV
              </th>
              <th class="px-4 py-3 text-left font-medium text-gray-500 uppercase tracking-wider">
                Status
              </th>
              <th class="px-4 py-3 text-left font-medium text-gray-500 uppercase tracking-wider">
                Aksi
              </th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-200 bg-white">
            @foreach($applications as $app)
              <tr>
                <td class="px-4 py-3">{{ $app->user->name }}</td>
                <td class="px-4 py-3 text-gray-600">{{ $app->user->email }}</td>
                <td class="px-4 py-3">
                  <a href="{{ asset('storage/'.$app->cv) }}" target="_blank"
                     class="inline-flex items-center rounded-md bg-indigo-600 px-3 py-1 text-xs font-semibold text-white hover:bg-indigo-700">
                    Lihat CV
                  </a>
                </td>
                <td class="px-4 py-3">
                  @php
                    $status = $app->status;
                    $cls = match ($status) {
                      'Accepted' => 'bg-green-100 text-green-700',
                      'Rejected' => 'bg-red-100 text-red-700',
                      default    => 'bg-yellow-100 text-yellow-700',
                    };
                  @endphp
                  <span class="inline-flex items-center rounded-full px-2 py-1 text-xs font-medium {{ $cls }}">
                    {{ $status }}
                  </span>
                </td>
                <td class="px-4 py-3">
                  <div class="flex items-center gap-2">
                    {{-- Terima --}}
                    <form method="POST" action="{{ route('admin.applications.update', $app) }}">
                      @csrf @method('PUT')
                      <input type="hidden" name="status" value="Accepted">
                      <button type="submit"
                        class="inline-flex items-center rounded-md bg-green-600 px-3 py-1 text-xs font-semibold text-white hover:bg-green-700">
                        Terima
                      </button>
                    </form>

                    {{-- Tolak --}}
                    <form method="POST" action="{{ route('admin.applications.update', $app) }}">
                      @csrf @method('PUT')
                      <input type="hidden" name="status" value="Rejected">
                      <button type="submit"
                        class="inline-flex items-center rounded-md bg-red-600 px-3 py-1 text-xs font-semibold text-white hover:bg-red-700">
                        Tolak
                      </button>
                    </form>
                  </div>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    @endif
  </div>
</x-app-layout>