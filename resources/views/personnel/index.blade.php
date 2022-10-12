<x-layout title="Personnel">
<x-slot:action>
    <x-primary-button x-data="{}"
                        class="flex gap-2"
                        @click="window.location = '{{ route('personnel.create') }}'">
        @svg('icons/user-plus', 'h-6 w-6') Add Personnel
    </x-primary-button>
</x-slot:action>
<div class="px-4 sm:px-0">
    <div class="flex flex-col">
      <div class="-my-2 -mx-4 overflow-x-auto sm:-mx-6 lg:-mx-8">
        <div class="inline-block min-w-full py-2 align-middle md:px-6 lg:px-8">
          <div class="overflow-hidden shadow ring-1 ring-black ring-opacity-5 md:rounded-lg">
            <table class="min-w-full divide-y divide-gray-300">
              <thead class="bg-gray-50">
                <tr>
                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Role</th>
                  <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-6">Name</th>
                  <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Phone</th>
                  <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Status</th>
                  <th scope="col" class="relative py-3.5 pl-3 pr-4 sm:pr-6">
                    <span class="sr-only">Edit</span>
                  </th>
                </tr>
              </thead>
              <tbody class="divide-y divide-gray-200 bg-white">
                @foreach($personnel as $p)
                    <tr>
                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">{{ $p->title }}</td>
                    <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm sm:pl-6">
                        <div class="flex items-center">
                        <div class="h-10 w-10 flex-shrink-0">
                            @if ( $p->photo)
                            <img src="https://bis.beder.edu.al/content/photos/personnel/mid/{{ $p->photo }}" class="h-10 w-10 rounded-full" alt="">  
                            @else
                                <span class="inline-block h-10 w-10 rounded-full overflow-hidden bg-gray-100">
                                   @svg('icons/avatar','h-full w-full text-blue-300')
                                </span>
                            @endif
                        </div>
                        <div class="ml-4">
                            <div class="font-medium text-gray-900">{{ $p->fullname }}</div>
                            <div class="text-gray-500">{{ $p->email }}</div>
                        </div>
                        </div>
                    </td>
                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                        <div class="text-gray-900">+355 698 986 152</div>
                    </td>
                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                        @if ($p->employment_type)
                            <span class="inline-flex rounded-full bg-green-100 px-2 text-xs font-semibold leading-5 text-green-800">Full Time</span>
                        @else
                            <span class="inline-flex rounded-full bg-yellow-100 px-2 text-xs font-semibold leading-5 text-yellow-800">Part Time</span>
                        @endif
                    </td>
                    <td class="relative whitespace-nowrap py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-6">
                        <a href="{{ route('personnel.show', $p->id) }}" class="text-indigo-600 hover:text-indigo-900">Edit</a>
                    </td>
                    </tr>
                @endforeach
  
                <!-- More people... -->
              </tbody>
            </table>
            <div class="p-5">
                {{ $personnel->links() }}
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  
</x-layout>
