<x-app-layout>
  <x-slot name="header">
    <h2 class="text-xl sm:text-2xl font-semibold text-gray-800">
      Riwayat Lamaran
    </h2>
  </x-slot>

  <div class="card card-pad">
    <p class="text-sm text-gray-600 mb-4">
      Berikut adalah daftar lamaran yang pernah kamu kirim melalui JobPortal.
    </p>

    @if($applications->isEmpty())
      <p class="text-sm text-gray-500 text-center py-10">
        Kamu belum pernah melamar lowongan apa pun.
      </p>
    @else
      <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
          <thead class="bg-gray-50">
            <tr>
              <th class="px-4 py-3 text-left font-medium text-gray-500 uppercase tracking-wider">
                Lowongan
              </th>
              <th class="px-4 py-3 text-left font-medium text-gray-500 uppercase tracking-wider">
                Perusahaan
              </th>
              <th class="px-4 py-3 text-left font-medium text-gray-500 uppercase tracking-wider">
                Lokasi
              </th>
              <th class="px-4 py-3 text-left font-medium text-gray-500 uppercase tracking-wider">
                Tanggal Lamar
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
              @php
                $job = $app->job;
                $status = $app->status;
                $badgeClass = match ($status) {
                  'Accepted' => 'bg-green-100 text-green-700',
                  'Rejected' => 'bg-red-100 text-red-700',
                  default    => 'bg-yellow-100 text-yellow-700',
                };
              @endphp

              <tr>
                <td class="px-4 py-3 font-medium text-gray-900">
                  {{ $job->title }}
                </td>
                <td class="px-4 py-3 text-gray-700">
                  {{ $job->company }}
                </td>
                <td class="px-4 py-3 text-gray-600">
                  {{ $job->location }}
                </td>
                <td class="px-4 py-3 text-gray-600">
                  {{ $app->created_at->format('d M Y') }}
                </td>
                <td class="px-4 py-3">
                  <span class="inline-flex items-center rounded-full px-2 py-1 text-xs font-medium {{ $badgeClass }}">
                    {{ $status }}
                  </span>
                </td>
                <td class="px-4 py-3">
                  <a href="{{ route('jobs.show', $job) }}"
                     class="inline-flex items-center rounded-md bg-indigo-600 px-3 py-1 text-xs font-semibold text-white hover:bg-indigo-700">
                    Lihat Lowongan
                  </a>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    @endif
  </div>
</x-app-layout>