<x-app-layout>
  <x-slot name="header">
    <h2 class="text-xl sm:text-2xl font-semibold text-gray-800">Lowongan</h2>
  </x-slot>

  <div class="card card-pad">
    <div class="flex items-center justify-between mb-6">
      <h3 class="text-lg font-semibold">Daftar Lowongan</h3>
      <a href="{{ route('admin.jobs.create') }}"
         class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-gray-900 rounded-lg hover:bg-gray-800">
        + Tambah Lowongan
      </a>
    </div>

    @if($jobs->isEmpty())
      <p class="text-sm text-gray-600 text-center py-10">Belum ada lowongan.</p>
    @else
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($jobs as $job)
          <div class="bg-white border border-gray-200 rounded-xl shadow-sm hover:shadow-md transition duration-300 overflow-hidden flex flex-col">
            <div class="w-full bg-gray-50 media-160 overflow-hidden flex items-center justify-center">
              @if($job->logo)
                <img src="{{ asset('storage/'.$job->logo) }}" alt="{{ $job->company }}"
                     class="h-full w-auto object-contain max-w-full">
              @else
                <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 text-gray-400" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                        d="M3 7.5l9-4.5 9 4.5m-18 0l9 4.5m-9-4.5v9l9 4.5m9-13.5v9l-9 4.5m9-13.5l-9 4.5"/>
                </svg>
              @endif
            </div>

            <div class="p-5 flex flex-col flex-grow">
              <h4 class="text-lg font-semibold text-gray-900">{{ $job->title }}</h4>
              <p class="text-sm text-gray-600 mt-1">{{ $job->company }} — {{ $job->location }}</p>

              @if($job->salary)
                <p class="text-sm text-green-600 mt-1 font-medium">
                  Rp{{ number_format($job->salary,0,',','.') }}
                </p>
              @endif

              @if($job->job_type)
                <span class="inline-block mt-2 px-2 py-1 text-xs font-medium rounded-full
                  {{ $job->job_type === 'Full-time'
                        ? 'bg-indigo-100 text-indigo-700'
                        : 'bg-yellow-100 text-yellow-700' }}">
                  {{ $job->job_type }}
                </span>
              @endif

              <p class="text-sm text-gray-700 mt-3 line-clamp-3 flex-grow">
                {{ \Illuminate\Support\Str::limit($job->description, 140, '…') }}
              </p>
              
              <div class="flex items-center justify-between mt-4 pt-3 border-t border-gray-100">
                <div class="flex items-center gap-3">
                  <a href="{{ route('admin.jobs.edit', $job) }}"
                     class="text-sm text-gray-700 hover:text-gray-900 font-medium">
                    Edit
                  </a>

                  <a href="{{ route('admin.applications.index', $job) }}"
                     class="text-sm text-indigo-600 hover:text-indigo-800 font-medium">
                    Pelamar ({{ $job->applications_count }})
                  </a>
                </div>

                <form method="POST" action="{{ route('admin.jobs.destroy',$job) }}"
                      onsubmit="return confirm('Hapus lowongan ini?')">
                  @csrf @method('DELETE')
                  <button type="submit"
                          class="text-sm text-red-600 hover:text-red-800 font-medium">
                    Hapus
                  </button>
                </form>
              </div>
            </div>
          </div>
        @endforeach
      </div>
    @endif
    <div class="flex flex-col sm:flex-row items-center justify-between gap-3 mt-8">
      <form action="{{ route('admin.jobs.import') }}"
            method="POST"
            enctype="multipart/form-data"
            class="flex flex-wrap items-center gap-3">
        @csrf
        <input type="file" name="file" required
               class="text-sm border border-gray-300 rounded-md px-3 py-2">
        <button type="submit"
                class="inline-flex items-center rounded-lg px-4 py-2 text-sm bg-slate-900 text-white hover:bg-slate-800">
          Import Lowongan
        </button>
      </form>

      <a href="{{ route('admin.jobs.import.template') }}"
         class="text-sm text-indigo-600 hover:underline font-medium">
        Download Template Import
      </a>
    </div>
  </div>
</x-app-layout>