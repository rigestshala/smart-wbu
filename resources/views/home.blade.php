<x-layout>
@can('personnel')
<div x-data="{ modalOpen: false }" x-cloak>
  <div class="h-full">
    <div class="flex flex-col min-w-0 flex-1 overflow-hidden">
      <div class="flex-1 relative z-0 flex overflow-hidden">
        <main class="flex-1 relative focus:outline-none xl:order-last shadow-sm border border-gray-200 rounded-lg pb-10 mb-6">
          <article>
            <div>
              {{-- <div>
                <img class="h-32 w-full rounded-t-lg object-cover lg:h-56" src="{{ asset('beder.jpg') }}" alt="">
              </div>
              <div class="h-32 lg:h-56 bg-cover bg-center rounded-t-lg relative" style="background-image: url('{{ asset('beder.jpg') }}')">
                  <!-- Gradient Overlay -->
                <div class="absolute inset-0 z-0">
                  <div class="h-full w-full bg-gradient-to-b from-transparent to- opacity-75 rounded-t-lg"></div>
                </div>
              </div> --}}
              <div class="bg-gradient-to-r from-slate-300 to-slate-200 h-32 w-full rounded-t-lg object-cover lg:h-48"></div>
              <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="-mt-12 sm:-mt-16 sm:flex sm:items-end sm:space-x-5">
                  <div class="flex">
                    @if (Auth::user()->person?->photo)
                      <img @click="modalOpen =!modalOpen" class="h-24 w-24 z-10 object-cover object-top transition-shadow duration-300 ease-in-out hover:shadow-lg hover:shadow-black/30 hover:cursor-pointer rounded-full ring-4 ring-white sm:h-36 sm:w-36" src="https://smart.wbu.edu.al/content/photos/personnel/orig/{{ Auth::user()->person?->photo }}" alt="photo">
                    @else
                      @svg('icons/avatar', 'h-24 w-24 rounded-full ring-4 ring-white sm:h-36 sm:w-36 text-gray-100 bg-blue-200')
                    @endif
                    </div>
                  <div class="mt-6 sm:flex-1 sm:min-w-0 sm:flex sm:items-center sm:justify-end sm:space-x-6 sm:pb-1">
                    <div class="hidden lg:block mt-6 min-w-0 flex-1">
                      <h1 class="text-2xl font-bold text-gray-900 truncate">
                        <span class="hidden xl:inline">{{ ucfirst(__('home.hello')) }} </span>
                        {{ Auth::user()->person?->fullname }}
                      </h1>
                    </div>
                    <div class="sm:hidden mt-6 min-w-0 flex-1">
                      <h1 class="text-2xl font-bold text-gray-900 truncate">{{ ucfirst(__('home.hello')) }} {{ Auth::user()->person?->fullname }}</h1>
                    </div>
                    {{-- 
                    <div class="mt-6 flex flex-col justify-stretch space-y-3 sm:flex-row sm:space-y-0 sm:space-x-4">
                      <button type="button" class="inline-flex justify-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-pink-500">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="-ml-1 mr-2 h-5 w-5 text-gray-400">
                          <path fill-rule="evenodd" d="M7.5 6a4.5 4.5 0 119 0 4.5 4.5 0 01-9 0zM3.751 20.105a8.25 8.25 0 0116.498 0 .75.75 0 01-.437.695A18.683 18.683 0 0112 22.5c-2.786 0-5.433-.608-7.812-1.7a.75.75 0 01-.437-.695z" clip-rule="evenodd" />
                        </svg>                         
                        <span>{{ ucfirst(__('home.my_profile')) }}</span>
                      </button>
                      <button onclick="window.location.href = '/password';" class="inline-flex justify-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-pink-500">
                          <!-- Heroicon name: solid/phone -->
                          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="-ml-1 mr-2 h-5 w-5 text-gray-400">
                            <path fill-rule="evenodd" d="M12 1.5a5.25 5.25 0 00-5.25 5.25v3a3 3 0 00-3 3v6.75a3 3 0 003 3h10.5a3 3 0 003-3v-6.75a3 3 0 00-3-3v-3c0-2.9-2.35-5.25-5.25-5.25zm3.75 8.25v-3a3.75 3.75 0 10-7.5 0v3h7.5z" clip-rule="evenodd" />
                          </svg>
                          <span>{{ ucfirst(__('home.password')) }}</span>
                      </button>
                    </div>
                    --}}
                  </div>
                </div>
                <div class="hidden sm:block lg:hidden mt-6 min-w-0 flex-1">
                  <h1 class="text-2xl font-bold text-gray-900 truncate">{{ ucfirst(__('home.hello')) }}, {{ Auth::user()->person?->fullname }}</h1>
                </div>
              </div>
            </div>
          </article>
        </main>
      </div>
    </div>
    <ul role="list" class="grid grid-cols-1 gap-x-6 gap-y-8 lg:grid-cols-3">
      <li class="overflow-hidden rounded-xl border border-gray-200 shadow-sm lg:col-span-3 xl:col-span-1">
        <div class="flex items-center gap-x-4 border-b border-gray-900/5 bg-gray-50 p-6">
          @svg('icons/user', 'h-12 w-12 flex-none rounded-lg bg-white object-cover p-2 ring-1 text-indigo-700 ring-gray-900/10')
          <div class="text-sm font-medium leading-6 text-gray-900">{{ ucfirst(__('home.personal')) }}</div>
        </div>
        <dl class="-my-3 divide-y divide-gray-100 px-6 py-4 text-sm leading-6">
          <div class="flex justify-between gap-x-4 py-3">
            <dt class="text-gray-500">{{ ucfirst(__('home.identification_number')) }}</dt>
            <dd class="text-gray-700">{{ Auth::user()->person?->id_personal_number || 'N/A' }}</dd>
          </div>
          <div class="flex justify-between gap-x-4 py-3">
            <dt class="text-gray-500">Email</dt>
            <dd class="flex items-start gap-x-2">
              <div class="font-medium text-gray-900">{{ Auth::user()->person?->email }}</div>
            </dd>
          </div>
          @if(Auth::user()->person?->birthdate && false)
          <div class="flex justify-between gap-x-4 py-3">
            <dt class="text-gray-500">{{ ucfirst(__('home.birthdate')) }}</dt>
            <dd class="text-gray-700">{{ \Carbon\Carbon::parse(Auth::user()->person?->birthdate)->format('d M Y') }}</dd>
          </div>
          @endif
          @if(Auth::user()->person?->country && false)
          <div class="flex justify-between gap-x-4 py-3">
            <dt class="text-gray-500">{{ ucfirst(__('home.birthplace')) }}</dt>
            <dd class="flex items-start gap-x-2">
              <div class="font-medium text-gray-900">{{ Auth::user()->person?->country->name }}</div>
            </dd>
          </div>
          @endif
          @if(Auth::user()->person?->internal_phone)
          <div class="flex justify-between gap-x-4 py-3">
            <dt class="text-gray-500">{{ ucfirst(__('home.phone_number')) }}</dt>
            <dd class="text-gray-700">{{ Auth::user()->person?->internal_phone }}</dd>
          </div>
          @endif
          <div class="flex justify-between gap-x-4 py-3">
            <dt class="text-gray-500">{{ ucfirst(__('home.employment_type')) }}</dt>
            <dd class="flex items-start gap-x-2">
              <div class="rounded-md py-1 px-2 text-xs font-medium ring-1 ring-inset text-green-700 bg-green-50 ring-green-600/20">{{ Str::ucfirst(Auth::user()->person?->string_employment_type) }}</div>
            </dd>
          </div>
        </dl>
      </li>
      <li class="overflow-hidden rounded-xl border border-gray-200 shadow-sm lg:col-span-3 xl:col-span-2">
        <div class="flex items-center gap-x-4 border-b border-gray-900/5 bg-gray-50 p-6">
          <svg class="h-12 w-12 flex-none rounded-lg bg-white object-cover ring-1 ring-gray-900/10 p-2 text-orange-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
          </svg>            
          <div class="text-sm font-medium leading-6 text-gray-900">{{ ucfirst(__('home.appointments')) }}</div>
        </div>
        <dl class="-my-3 divide-y divide-gray-100 text-sm leading-6">
          <div>
            <div class="-mx-4 mt-3 overflow-hidden px-6 sm:px-5 lg:px-0 sm:-mx-4 md:mx-0">
              <table class="min-w-full divide-y divide-gray-300">
                <thead class="bg-transparent">
                  <tr>
                    <th scope="col" class="hidden p-3 text-left text-sm font-semibold text-gray-900 sm:pl-6 lg:table-cell">{{ ucfirst(__('home.role')) }}</th>
                    <th scope="col" class="hidden p-3 text-left text-sm font-semibold text-gray-900 lg:table-cell">{{ ucfirst(__('home.position')) }}</th>
                    <th scope="col" class="hidden p-3 text-left text-sm font-semibold text-gray-900 sm:table-cell">{{ ucfirst(__('home.unit')) }}</th>
                    <th scope="col" class="hidden pl-3 py-3.5 text-left text-sm font-semibold text-gray-900 sm:table-cell">{{ ucfirst(__('home.period')) }}</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 bg-transparent">
                  @foreach (Auth::user()->person?->appointments()->active()->orderByDesc('id')->get() as $appointment)
                  <tr>
                    <td class="w-full max-w-0 py-4 pl-4 pr-3 text-sm text-gray-700 sm:w-auto sm:max-w-none sm:pl-6">
                      <span class="sm:hidden"><strong>{{ ucfirst(__('home.role')) }}:</strong></span> {{ ucfirst($appointment->roleType) }}
                      <dl class="font-normal lg:hidden">
                        <dt class="sr-only sm:hidden">Position</dt>
                        <dd class="mt-1 truncate text-gray-700"><strong>{{ ucfirst(__('home.position')) }}:</strong> {{ ucfirst($appointment->role->name) }}</dd>
                        <dt class="sr-only sm:hidden">Unit</dt>
                        <dd class="mt-1 truncate text-gray-700 sm:hidden"><strong>{{ ucfirst(__('home.unit')) }}:</strong> {{ ucfirst($appointment->schoolUnit->name) }}</dd>
                        <dt class="sr-only sm:hidden">Unit</dt>
                        <dd class="mt-1 truncate text-gray-700 sm:hidden"><strong>{{ ucfirst(__('home.period')) }}:</strong> {{ ucfirst($appointment->start_date->format('d M Y')) }} - {{ ucfirst($appointment->end_date->format('d M Y')) }}</dd>
                      </dl>
                    </td>
                    <td class="hidden px-3 py-4 text-sm font-medium text-gray-700 lg:table-cell">{{ ucfirst($appointment->role->name) }}</td>
                    <td class="hidden px-3 py-4 text-sm text-gray-700 sm:table-cell">{{ ucfirst($appointment->schoolUnit->name) }}</td>
                    <td class="hidden pl-3 py-4 text-sm font-medium text-gray-700 sm:table-cell">{{ ucfirst($appointment->start_date->format('d M Y')) }} - {{ ucfirst($appointment->end_date->format('d M Y')) }}</td>
                  </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
          </div>
        </dl>
      </li>
    </ul>
  </div>
  <!-- Modal -->
  <div x-show="modalOpen" class="fixed z-10 inset-0 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
      <div x-cloak @click="modalOpen = false" x-show="modalOpen" 
          x-transition:enter="transition ease-out duration-300 transform"
          x-transition:enter-start="opacity-0" 
          x-transition:enter-end="opacity-100"
          x-transition:leave="transition ease-in duration-200 transform"
          x-transition:leave-start="opacity-100" 
          x-transition:leave-end="opacity-0"
          class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true">
      </div>
      <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
      <div x-cloak x-show="modalOpen" 
          x-transition:enter="transition ease-out duration-300 transform"
          x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
          x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
          x-transition:leave="transition ease-in duration-200 transform"
          x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" 
          x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
          class="relative inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
          <div>
            <img src="https://smart.wbu.edu.al/content/photos/personnel/orig/{{ Auth::user()->person?->photo }}" alt="photo">
          </div>
      </div>
    </div>
  </div>
</div>
@endcan
@can('student')
<div x-data="{ modalOpen: false }" x-cloak>
  <div class="h-full">
    @if (!Auth::user()->active && Auth::user()->suspendedMessage)
      <div class="flex items-center p-4 mb-4 text-sm text-yellow-800 border border-yellow-300 rounded-lg bg-yellow-50 _dark:bg-gray-800 _dark:text-yellow-300 _dark:border-yellow-800" role="alert">
        <svg class="flex-shrink-0 inline w-4 h-4 me-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
          <path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5ZM9.5 4a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3ZM12 15H8a1 1 0 0 1 0-2h1v-3H8a1 1 0 0 1 0-2h2a1 1 0 0 1 1 1v4h1a1 1 0 0 1 0 2Z"/>
        </svg>
        <span class="sr-only">Info</span>
        <div>
          <span class="font-medium">Message from Finance Office:</span> <i> "{{ ucfirst(Auth::user()->suspendedMessage->text) }}."</i>
        </div>
      </div>
    @endif
    <div class="flex flex-col min-w-0 flex-1 overflow-hidden">
      <div class="flex-1 relative z-0 flex overflow-hidden">
        <main class="flex-1 relative focus:outline-none xl:order-last shadow-sm border border-gray-200 rounded-lg pb-8 mb-6">
          <article>
            <div>
              <div>
                  <div class="bg-gradient-to-r from-slate-300 to-slate-200 h-32 w-full rounded-t-lg object-cover lg:h-48"></div>
              </div>
              <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="-mt-12 sm:-mt-16 sm:flex sm:items-end sm:space-x-5">
                  <div class="flex">
                    @if (Auth::user()->person?->photo)
                      <img @click="modalOpen =!modalOpen" class="h-24 w-24 z-10 object-cover object-top transition-shadow duration-300 ease-in-out hover:shadow-lg hover:shadow-black/30 hover:cursor-pointer rounded-full ring-4 ring-white sm:h-36 sm:w-36" src="https://smart.wbu.edu.al/content/photos/students/orig/{{ Auth::user()->person?->photo }}" alt="">
                    @else
                      @svg('icons/avatar', 'h-24 w-24 rounded-full ring-4 ring-white sm:h-36 sm:w-36 text-gray-100 bg-blue-200')
                    @endif
                  </div>
                  <div class="mt-6 sm:flex-1 sm:min-w-0 sm:flex sm:items-center sm:justify-end sm:space-x-6 sm:pb-1">
                    <div class="hidden lg:block mt-6 min-w-0 flex-1">
                      <h1 class="text-2xl font-bold text-gray-900 truncate">{{ Auth::user()->person?->fullname }}</h1>
                    </div>
                    <div class="grid grid-cols-2 gap-2 sm:gap-4 sm:grid-cols-2 pt-5">
                      @if (Auth::user()->person?->status == 'ongoing')
                      <div class="flex-1 min-w-0">
                        <a href="{{ route('student.courses') }}" class="inline-flex justify-center w-full px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-pink-500">
                          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="-ml-1 mr-2 h-5 w-5 text-gray-400">
                            <path d="M11.25 4.533A9.707 9.707 0 0 0 6 3a9.735 9.735 0 0 0-3.25.555.75.75 0 0 0-.5.707v14.25a.75.75 0 0 0 1 .707A8.237 8.237 0 0 1 6 18.75c1.995 0 3.823.707 5.25 1.886V4.533ZM12.75 20.636A8.214 8.214 0 0 1 18 18.75c.966 0 1.89.166 2.75.47a.75.75 0 0 0 1-.708V4.262a.75.75 0 0 0-.5-.707A9.735 9.735 0 0 0 18 3a9.707 9.707 0 0 0-5.25 1.533v16.103Z" />
                          </svg> 
                          <p class="text-sm font-medium text-gray-900">{{ ucfirst(trans('home.courses')) }}</p>
                        </a>
                      </div>
                      @else
                      <div class="flex-1 min-w-0">
                        <a href="#" class="inline-flex justify-center w-full px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-pink-500">
                          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="-ml-1 mr-2 h-5 w-5 text-gray-400">
                            <path fill-rule="evenodd" d="M7.502 6h7.128A3.375 3.375 0 0 1 18 9.375v9.375a3 3 0 0 0 3-3V6.108c0-1.505-1.125-2.811-2.664-2.94a48.972 48.972 0 0 0-.673-.05A3 3 0 0 0 15 1.5h-1.5a3 3 0 0 0-2.663 1.618c-.225.015-.45.032-.673.05C8.662 3.295 7.554 4.542 7.502 6ZM13.5 3A1.5 1.5 0 0 0 12 4.5h4.5A1.5 1.5 0 0 0 15 3h-1.5Z" clip-rule="evenodd" />
                            <path fill-rule="evenodd" d="M3 9.375C3 8.339 3.84 7.5 4.875 7.5h9.75c1.036 0 1.875.84 1.875 1.875v11.25c0 1.035-.84 1.875-1.875 1.875h-9.75A1.875 1.875 0 0 1 3 20.625V9.375ZM6 12a.75.75 0 0 1 .75-.75h.008a.75.75 0 0 1 .75.75v.008a.75.75 0 0 1-.75.75H6.75a.75.75 0 0 1-.75-.75V12Zm2.25 0a.75.75 0 0 1 .75-.75h3.75a.75.75 0 0 1 0 1.5H9a.75.75 0 0 1-.75-.75ZM6 15a.75.75 0 0 1 .75-.75h.008a.75.75 0 0 1 .75.75v.008a.75.75 0 0 1-.75.75H6.75a.75.75 0 0 1-.75-.75V15Zm2.25 0a.75.75 0 0 1 .75-.75h3.75a.75.75 0 0 1 0 1.5H9a.75.75 0 0 1-.75-.75ZM6 18a.75.75 0 0 1 .75-.75h.008a.75.75 0 0 1 .75.75v.008a.75.75 0 0 1-.75.75H6.75a.75.75 0 0 1-.75-.75V18Zm2.25 0a.75.75 0 0 1 .75-.75h3.75a.75.75 0 0 1 0 1.5H9a.75.75 0 0 1-.75-.75Z" clip-rule="evenodd" />
                          </svg> 
                          <p class="text-sm font-medium text-gray-900">{{ ucfirst(trans('home.curriculum')) }}</p>
                        </a>
                      </div>
                      @endif
                      <div class="flex-1 min-w-0">
                        <a href="{{ route('finance.student.transcript', Auth::user()->person?->id) }}" class="inline-flex justify-center w-full px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-pink-500">
                          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="-ml-1 mr-2 h-5 w-5 text-gray-400">
                            <path fill-rule="evenodd" d="M9.315 7.584C12.195 3.883 16.695 1.5 21.75 1.5a.75.75 0 0 1 .75.75c0 5.056-2.383 9.555-6.084 12.436A6.75 6.75 0 0 1 9.75 22.5a.75.75 0 0 1-.75-.75v-4.131A15.838 15.838 0 0 1 6.382 15H2.25a.75.75 0 0 1-.75-.75 6.75 6.75 0 0 1 7.815-6.666ZM15 6.75a2.25 2.25 0 1 0 0 4.5 2.25 2.25 0 0 0 0-4.5Z" clip-rule="evenodd" />
                            <path d="M5.26 17.242a.75.75 0 1 0-.897-1.203 5.243 5.243 0 0 0-2.05 5.022.75.75 0 0 0 .625.627 5.243 5.243 0 0 0 5.022-2.051.75.75 0 1 0-1.202-.897 3.744 3.744 0 0 1-3.008 1.51c0-1.23.592-2.323 1.51-3.008Z" />
                          </svg>                          
                          <p class="text-sm font-medium text-gray-900">{{ ucfirst(trans('home.transcript')) }}</p>
                        </a>
                      </div>
                      {{-- @if (Auth::user()->person?->status == 'ongoing')
                      <div class="flex-1 min-w-0 sm:hidden">
                        <a href="#" class="inline-flex justify-center w-full px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-pink-500">
                          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="-ml-1 mr-2 h-5 w-5 text-gray-400">
                            <path fill-rule="evenodd" d="M7.502 6h7.128A3.375 3.375 0 0 1 18 9.375v9.375a3 3 0 0 0 3-3V6.108c0-1.505-1.125-2.811-2.664-2.94a48.972 48.972 0 0 0-.673-.05A3 3 0 0 0 15 1.5h-1.5a3 3 0 0 0-2.663 1.618c-.225.015-.45.032-.673.05C8.662 3.295 7.554 4.542 7.502 6ZM13.5 3A1.5 1.5 0 0 0 12 4.5h4.5A1.5 1.5 0 0 0 15 3h-1.5Z" clip-rule="evenodd" />
                            <path fill-rule="evenodd" d="M3 9.375C3 8.339 3.84 7.5 4.875 7.5h9.75c1.036 0 1.875.84 1.875 1.875v11.25c0 1.035-.84 1.875-1.875 1.875h-9.75A1.875 1.875 0 0 1 3 20.625V9.375ZM6 12a.75.75 0 0 1 .75-.75h.008a.75.75 0 0 1 .75.75v.008a.75.75 0 0 1-.75.75H6.75a.75.75 0 0 1-.75-.75V12Zm2.25 0a.75.75 0 0 1 .75-.75h3.75a.75.75 0 0 1 0 1.5H9a.75.75 0 0 1-.75-.75ZM6 15a.75.75 0 0 1 .75-.75h.008a.75.75 0 0 1 .75.75v.008a.75.75 0 0 1-.75.75H6.75a.75.75 0 0 1-.75-.75V15Zm2.25 0a.75.75 0 0 1 .75-.75h3.75a.75.75 0 0 1 0 1.5H9a.75.75 0 0 1-.75-.75ZM6 18a.75.75 0 0 1 .75-.75h.008a.75.75 0 0 1 .75.75v.008a.75.75 0 0 1-.75.75H6.75a.75.75 0 0 1-.75-.75V18Zm2.25 0a.75.75 0 0 1 .75-.75h3.75a.75.75 0 0 1 0 1.5H9a.75.75 0 0 1-.75-.75Z" clip-rule="evenodd" />
                          </svg> 
                          <p class="text-sm font-medium text-gray-900">{{ ucfirst(trans('home.curriculum')) }}</p>
                        </a>
                      </div>
                      <div class="flex-1 min-w-0 sm:hidden">
                        <a href="#" class="inline-flex justify-center w-full px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-pink-500">
                          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="-ml-1 mr-2 h-5 w-5 text-gray-400">
                            <path d="M4.5 3.75a3 3 0 0 0-3 3v.75h21v-.75a3 3 0 0 0-3-3h-15Z" />
                            <path fill-rule="evenodd" d="M22.5 9.75h-21v7.5a3 3 0 0 0 3 3h15a3 3 0 0 0 3-3v-7.5Zm-18 3.75a.75.75 0 0 1 .75-.75h6a.75.75 0 0 1 0 1.5h-6a.75.75 0 0 1-.75-.75Zm.75 2.25a.75.75 0 0 0 0 1.5h3a.75.75 0 0 0 0-1.5h-3Z" clip-rule="evenodd" />
                          </svg>                          
                          <p class="text-sm font-medium text-gray-900">{{ ucfirst(trans('home.finance')) }}</p>
                        </a>
                      </div>
                      @endif --}}
                    </div>
                  </div>
                </div>
                <div class="hidden sm:block lg:hidden mt-6 min-w-0 flex-1">
                    <h1 class="text-2xl font-bold text-gray-900 truncate">{{ Auth::user()->person?->fullname }}</h1>
                </div>
              </div>
            </div>
          </article>
        </main>
      </div>
    </div>
  </div>

  <ul role="list" class="grid grid-cols-1 gap-x-6 gap-y-6 lg:grid-cols-2">
    <li class="overflow-hidden rounded-xl border border-gray-200 shadow-sm lg:col-span-3 xl:col-span-1">
      <div class="flex items-center gap-x-4 border-b border-gray-900/5 bg-gray-50 py-4 px-6">
        @svg('icons/user', 'h-12 w-12 flex-none rounded-lg bg-white object-cover p-2 ring-1 text-indigo-700 ring-gray-900/10')
        <div class="text-sm font-medium leading-6 text-gray-900">{{ ucfirst(__('home.personal')) }}</div>
      </div>
      <dl class="-my-3 divide-y divide-gray-100 py-4 text-sm leading-6">
        <div class="flex justify-between gap-x-4 py-3 px-6">
          <dt class="text-gray-500">{{ ucfirst(trans('home.full_name')) }}</dt>
          <dd class="flex items-start gap-x-2">
            <div class="font-medium text-gray-900">{{ Auth::user()->person?->full_name }}</div>
          </dd>
        </div>
        <div class="flex justify-between gap-x-4 py-3 px-6">
          <dt class="text-gray-500">Email</dt>
          <dd class="flex items-start gap-x-2">
            <div class="font-medium text-gray-900">{{ Auth::user()->person?->email }}</div>
          </dd>
        </div>
        <div class="flex justify-between gap-x-4 py-3 px-6">
          <dt class="text-gray-500">{{ ucfirst(trans('home.student_id')) }}</dt>
          <dd class="text-gray-700">{{ Auth::user()->person?->number }}</dd>
        </div>

        @can('student')
        <div class="flex justify-between gap-x-4 py-3 px-6 bg-gray-200">
          <dt class="font-medium text-gray-900">{{ __('Student Exam Code') }}</dt>
          <dd class="font-medium text-gray-900">{{ Auth::user()->person?->examCode->code }}</dd>
        </div>
        @endcan

        @if (!is_null(Auth::user()->person?->matriculation_number))
          <div class="flex justify-between gap-x-4 py-3 px-6">
            <dt class="text-gray-500">{{ ucfirst(trans('home.matriculation_number')) }}</dt>
            <dd class="text-gray-700">{{ Auth::user()->person?->matriculation_number }}</dd>
          </div>
        @else
          <div class="flex justify-between gap-x-4 py-3 px-6">
            <dt class="text-gray-500">{{ ucfirst(trans('home.gender')) }}</dt>
            <dd class="text-gray-700">{{ ucfirst(Auth::user()->person?->translated_gender) }}</dd>
          </div>
        @endif
	@if(false)
        <div class="flex justify-between gap-x-4 py-3 px-6">
          <dt class="text-gray-500">{{ ucfirst(__('home.birthdate')) }}</dt>
          <dd class="text-gray-700">{{ \Carbon\Carbon::parse(Auth::user()->person?->birthdate)->format('d M Y') }}</dd>
        </div>
	@endif
        <div class="flex justify-between gap-x-4 py-3 px-6">
          <dt class="text-gray-500">{{ ucfirst(__('home.birthplace')) }}</dt>
          <dd class="flex items-start gap-x-2">
            <div class="text-gray-700">{{ Auth::user()->person?->birthplaceCountry->name }}</div>
          </dd>
        </div>
        <div class="flex justify-between gap-x-4 py-3 px-6">
          <dt class="text-gray-500">{{ ucfirst(__('home.identification_number')) }}</dt>
          <dd class="text-gray-700">{{ Auth::user()->person?->id_personal_number }}</dd>
        </div>
      </dl>
    </li>
    <li class="overflow-hidden rounded-xl border border-gray-200 shadow-sm lg:col-span-3 xl:col-span-1">
      <div class="flex items-center gap-x-4 border-b border-gray-900/5 bg-gray-50 py-4 px-6">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-12 w-12 flex-none rounded-lg text-orange-500 bg-white object-cover p-2 ring-1 ring-gray-900/10">
          <path d="M11.7 2.805a.75.75 0 0 1 .6 0A60.65 60.65 0 0 1 22.83 8.72a.75.75 0 0 1-.231 1.337 49.948 49.948 0 0 0-9.902 3.912l-.003.002c-.114.06-.227.119-.34.18a.75.75 0 0 1-.707 0A50.88 50.88 0 0 0 7.5 12.173v-.224c0-.131.067-.248.172-.311a54.615 54.615 0 0 1 4.653-2.52.75.75 0 0 0-.65-1.352 56.123 56.123 0 0 0-4.78 2.589 1.858 1.858 0 0 0-.859 1.228 49.803 49.803 0 0 0-4.634-1.527.75.75 0 0 1-.231-1.337A60.653 60.653 0 0 1 11.7 2.805Z" />
          <path d="M13.06 15.473a48.45 48.45 0 0 1 7.666-3.282c.134 1.414.22 2.843.255 4.284a.75.75 0 0 1-.46.711 47.87 47.87 0 0 0-8.105 4.342.75.75 0 0 1-.832 0 47.87 47.87 0 0 0-8.104-4.342.75.75 0 0 1-.461-.71c.035-1.442.121-2.87.255-4.286.921.304 1.83.634 2.726.99v1.27a1.5 1.5 0 0 0-.14 2.508c-.09.38-.222.753-.397 1.11.452.213.901.434 1.346.66a6.727 6.727 0 0 0 .551-1.607 1.5 1.5 0 0 0 .14-2.67v-.645a48.549 48.549 0 0 1 3.44 1.667 2.25 2.25 0 0 0 2.12 0Z" />
          <path d="M4.462 19.462c.42-.419.753-.89 1-1.395.453.214.902.435 1.347.662a6.742 6.742 0 0 1-1.286 1.794.75.75 0 0 1-1.06-1.06Z" />
        </svg>        
        <div class="text-sm font-medium leading-6 text-gray-900">{{ ucfirst(__('home.academic')) }}</div>
      </div>
      <dl class="-my-3 divide-y divide-gray-100 px-6 py-4 text-sm leading-6">
        <div class="sm:flex justify-between gap-x-4 py-3">
          <dt class="text-gray-500">{{ ucfirst(trans('home.study_program')) }}</dt>
          <dd class="font-medium text-gray-900">{{ Auth::user()->person?->studyProgram->truncated_name }}</dd>
        </div>
        <div class="sm:flex justify-between gap-x-4 py-3">
          <dt class="text-gray-500">{{ ucfirst(trans('home.department')) }}</dt>
          <dd class="flex items-start gap-x-2">
            <div class="text-gray-700">{{ Auth::user()->person?->studyProgram->department->translated_name }}</div>
          </dd>
        </div>
        <div class="sm:flex justify-between gap-x-4 py-3">
          <dt class="text-gray-500">{{ ucfirst(trans('home.faculty')) }}</dt>
          <dd class="text-gray-700">{{ Auth::user()->person?->studyProgram->department->faculty->name }}</dd>
        </div>
        <div class="sm:flex justify-between gap-x-4 py-3">
          <dt class="text-gray-500">{{ ucfirst(trans('home.program_type')) }}</dt>
          <dd class="text-gray-700">{{ ucfirst(Auth::user()->person?->studyProgram->type) }}</dd>
        </div>
        <div class="sm:flex justify-between gap-x-4 py-3">
          <dt class="text-gray-500">{{ ucfirst(trans('home.enrollment_date')) }}</dt>
          <dd class="flex items-start gap-x-2">
            <div class="text-gray-700">{{ \Carbon\Carbon::parse(Auth::user()->person?->reg_date)->format('d M Y') }}</div>
          </dd>
        </div>
        <div class="sm:flex justify-between gap-x-4 py-3">
          <dt class="text-gray-500">{{ ucfirst(trans('home.general_status')) }}</dt>
          <dd class="text-gray-700">
            <div class="rounded-md inline-flex py-1 px-2 text-xs font-medium ring-1 ring-inset text-green-700 bg-green-50 ring-green-600/20">{{ Str::ucfirst(Auth::user()->person?->status) }}</div>
          </dd>
        </div>
        <div class="sm:flex justify-between gap-x-4 py-3">
          <dt class="text-gray-500">{{ ucfirst(trans('home.academic_advisor')) }}</dt>
          <dd class="flex items-start gap-x-2">
            <div class="font-medium text-gray-900">{{ Auth::user()->person?->advisor?->personnel->full_name }}</div>
          </dd>
        </div>
      </dl>
    </li>
  </ul>

  <!-- Modal -->
  <div x-show="modalOpen" class="fixed z-10 inset-0 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
      <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
      <div x-cloak @click="modalOpen = false" x-show="modalOpen" 
          x-transition:enter="transition ease-out duration-300 transform"
          x-transition:enter-start="opacity-0" 
          x-transition:enter-end="opacity-100"
          x-transition:leave="transition ease-in duration-200 transform"
          x-transition:leave-start="opacity-100" 
          x-transition:leave-end="opacity-0"
          class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true">
      </div>
      <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
      <div x-cloak x-show="modalOpen" 
          x-transition:enter="transition ease-out duration-300 transform"
          x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
          x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
          x-transition:leave="transition ease-in duration-200 transform"
          x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" 
          x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
          class="relative inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
          <div>
            <img src="https://smart.wbu.edu.al/content/photos/students/orig/{{ Auth::user()->person?->photo }}" alt="">
          </div>
      </div>
      </div>
  </div>
</div>
@endcan
</x-layout>
