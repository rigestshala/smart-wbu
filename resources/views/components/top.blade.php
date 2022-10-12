<div class="hidden md:flex justify-end md:px-5 h-16 bg-red-900">

  <!-- Gift -->
  {{-- <div class="flex items-center space-x-3 hover:bg-gray-100 px-10 cursor-pointer group text-red-900">
    @svg('icons/gift', 'transition-colors transition-transform transform group-hover:-translate-y-1 group-hover:text-red-700 h-5 w-5')
    <div class="flex flex-col">
      <span class="text-xs font-light text-red-800 group-hover:text-gray-600">Special Opportunity</span>
      <span class="font-medium text-red-900 group-hover:text-red-700">Bedër 10 Years!</span>
    </div>
  </div> --}}

  <!-- Language Selector -->
  {{-- <div class="flex relative items-center hover:bg-gray-50 px-10 cursor-pointer group">
    <div class="flex space-x-3 items-center">
      @svg('icons/translate', 'transition-colors transition-transform transform group-hover:-translate-y-1 text-gray-100 group-hover:text-red-900')
      <div class="flex flex-col">
        <span class="text-xs font-light text-gray-50 group-hover:text-red-900">Language</span>
        <span class="font-medium text-gray-100 group-hover:text-red-900">English</span>
      </div>
    </div>
    <ul class="hidden group-hover:block absolute left-0 top-16 bg-gray-50 w-full divide-y p-3 font-light text-center">
      <li class="p-2.5 hover:text-red-900 transition-colors group-hover:text-red-900">English</li>
      <li class="p-2.5 hover:text-red-900 transition-colors group-hover:text-red-900">Shqip</li>
    </ul>
  </div> --}}

  <!-- Hello Message -->
  <div class="flex items-center space-x-3 hover:bg-gray-50 px-10 cursor-pointer group group-hover:text-red-900">
    @svg('icons/user', 'transition-colors transition-transform transform group-hover:-translate-y-1 text-gray-100 group-hover:text-red-900')
    <div class="flex flex-col">
      <span class="text-xs font-light text-gray-50 group-hover:text-red-900">Hello,</span>
      <span class="font-medium text-gray-100 group-hover:text-red-900">{{ Auth::user()->person->first_name }}</span>
    </div>
  </div>

  <!-- Logout -->
  {{-- <a class="ml-5 border-2 border-red-900 my-3 rounded-lg px-5 py-3 flex items-center font-medium space-x-2 text-sm transition-colors text-red-900 hover:bg-red-100 cursor-pointer group"
    href="/logout">
    @svg('icons/unlock', 'transition-transform transform group-hover:scale-125 text-red-900')
    <span class="hidden lg:block">Log out</span>
  </a> --}}

  <a class="ml-5 border-2 border-gray-50 my-3 rounded-lg px-5 py-3 flex items-center font-medium space-x-2 text-sm transition-colors text-gray-100 hover:bg-red-800 cursor-pointer group" href="{{ route('logout') }}"
      onclick="event.preventDefault();
                    document.getElementById('logout-form').submit();">
      @svg('icons/unlock', 'transition-transform transform group-hover:scale-125 text-gray-100')
    <span class="hidden lg:block">{{ __('Log out') }}</span>
  </a>

  <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
      @csrf
  </form>
</div>



