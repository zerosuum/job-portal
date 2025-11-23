<x-app-layout>
  <x-slot name="header">
    <h2 class="text-xl sm:text-2xl font-semibold text-gray-800">Lowongan</h2>
  </x-slot>

  <div class="card card-pad">
    <h3 class="text-lg font-semibold mb-4">Daftar Lowongan</h3>

    @if($jobs->isEmpty())
      <p class="text-sm text-gray-600 text-center py-10">
        Belum ada lowongan tersedia.
      </p>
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
                <a href="{{ route('jobs.show', $job) }}"
                   class="text-sm font-medium text-indigo-600 hover:text-indigo-800">
                  Detail & Lamar
                </a>
              </div>
            </div>
          </div>
        @endforeach
      </div>
    @endif
  </div>
</x-app-layout>