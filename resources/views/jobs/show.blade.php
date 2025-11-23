<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $job->title }}</h2>
  </x-slot>

  <div class="bg-white shadow-sm sm:rounded-lg p-6">
    <div class="mb-6 flex items-start justify-between">
      <p class="text-gray-600">{{ $job->company }} — {{ $job->location }}</p>

      <div class="flex items-center gap-2">
        @if(auth()->user()->role === 'admin')
          <a href="{{ route('admin.jobs.edit',$job) }}"
             class="rounded-lg px-3 py-1.5 text-sm border border-gray-200 bg-white hover:bg-gray-50">
            Edit
          </a>
          <form method="POST" action="{{ route('admin.jobs.destroy',$job) }}"
                onsubmit="return confirm('Hapus lowongan ini?')">
            @csrf
            @method('DELETE')
            <button class="rounded-lg px-3 py-1.5 text-sm bg-red-600 text-white hover:bg-red-500">
              Hapus
            </button>
          </form>
        @endif

        @php
          $backRoute = auth()->user()->role === 'admin'
            ? 'admin.jobs.index'
            : 'jobs.index';
        @endphp

        <a href="{{ route($backRoute) }}"
           class="rounded-lg px-3 py-1.5 text-sm border border-gray-200 bg-white hover:bg-gray-50">
          Kembali
        </a>
      </div>
    </div>

    <div class="prose max-w-none">
      <p class="whitespace-pre-line">{{ $job->description }}</p>
    </div>
  </div>

  @if (auth()->check() && auth()->user()->role !== 'admin')
  <form action="{{ route('apply.store', $job->id) }}"
        method="POST"
        enctype="multipart/form-data"
        class="mt-6 bg-white shadow-sm sm:rounded-lg p-6 max-w-xl space-y-3">
    @csrf
    <div>
      <label for="cv" class="text-sm font-medium text-gray-700">
        Upload CV (PDF, max 2MB)
      </label>
      <input type="file" name="cv" accept="application/pdf" required
             class="mt-1 border border-gray-300 rounded-md px-3 py-2 text-sm w-full">
    </div>
    <button type="submit"
            class="bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold px-4 py-2 rounded-md">
      Lamar Sekarang
    </button>
  </form>
@endif
</x-app-layout>