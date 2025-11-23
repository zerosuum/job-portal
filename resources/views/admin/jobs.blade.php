<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-900 leading-tight">Admin · Jobs</h2>
  </x-slot>

  <div class="py-8">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
      <div class="bg-white shadow-sm sm:rounded-lg p-6">
        <p class="text-gray-700">Hanya admin yang dapat melihat halaman ini.</p>

        <div class="overflow-x-auto mt-4">
          <table class="min-w-full text-sm">
            <thead class="bg-gray-50">
              <tr class="text-gray-900">
                <th class="px-4 py-2 text-left">ID</th>
                <th class="px-4 py-2 text-left">Posisi</th>
                <th class="px-4 py-2 text-left">Lokasi</th>
                <th class="px-4 py-2 text-left">Status</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 text-gray-700">
              <tr>
                <td class="px-4 py-2">1</td>
                <td class="px-4 py-2">Frontend Engineer</td>
                <td class="px-4 py-2">Jakarta</td>
                <td class="px-4 py-2">
                  <span class="px-2 py-1 text-xs bg-emerald-100 text-emerald-700 rounded">Open</span>
                </td>
              </tr>
              <tr>
                <td class="px-4 py-2">2</td>
                <td class="px-4 py-2">Data Engineer</td>
                <td class="px-4 py-2">Bandung</td>
                <td class="px-4 py-2">
                  <span class="px-2 py-1 text-xs bg-gray-100 text-gray-900 rounded">Draft</span>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

      </div>
    </div>
  </div>
</x-app-layout>