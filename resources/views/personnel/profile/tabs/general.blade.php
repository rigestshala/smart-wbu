<x-card>
    <div>
        <h2 class="text-lg font-semibold leading-6 text-gray-900 px-3 pt-2">General information</h2>
        <p class="mb-1 max-w-2xl text-sm leading-6 text-gray-600 px-3">Here you can update general info.</p>
  
        <div class="mt-2 space-y-4 border-b border-gray-900/10 pb-12 sm:space-y-0 sm:divide-y sm:divide-gray-900/10 sm:border-t sm:pb-0">

            <!--first name-->
            <div class="sm:grid sm:grid-cols-3 sm:items-start sm:gap-4 sm:py-3 px-4">
                <label for="first-name" class="block text-sm font-medium leading-6 text-gray-900 sm:pt-1.5">First Name <span class="text-red-500 font-bold">*</span></label>
                <div class="sm:col-span-2">
                    <input type="text" name="first_name" value="{{ old('first_name', $personnel->first_name) }}" id="first-name" autocomplete="off" placeholder="first name" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:max-w-xs sm:text-sm sm:leading-6">
                    @error('first_name')
                        <span class="text-xs text-red-500 font-bold">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <!--last name-->
            <div class="sm:grid sm:grid-cols-3 sm:items-start sm:gap-4 sm:py-3 px-4">
                <label for="last-name" class="block text-sm font-medium leading-6 text-gray-900 sm:pt-1.5">Last Name <span class="text-red-500 font-bold">*</span></label>
                <div class="sm:col-span-2">
                    <input type="text" name="last_name" value="{{ old('last_name', $personnel->last_name) }}" id="last-name" autocomplete="off" placeholder="last name" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:max-w-xs sm:text-sm sm:leading-6">
                    @error('last_name')
                        <span class="text-xs text-red-500 font-bold">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <!--title-->
            <div class="sm:grid sm:grid-cols-3 sm:items-start sm:gap-4 sm:py-3 px-4">
                <label for="title" class="block text-sm font-medium leading-6 text-gray-900 sm:pt-1.5">Title <span class="text-red-500 font-bold">*</span></label>
                <div class="sm:col-span-2">
                    <select id="title" name="title" autocomplete="off" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:max-w-xs sm:text-sm sm:leading-6">
                        <option disabled selected>select title</option>
                        @foreach ($titleOptions as $title)
                            <option value="{{ $title }}" {{ $personnel->title === $title ? 'selected' : '' }} {{ old('title') == $title ? 'selected' : '' }}>{{ $title }}</option>
                        @endforeach
                    </select>
                    @error('title')
                        <span class="text-xs text-red-500 font-bold">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <!--birthdate-->
            <div class="sm:grid sm:grid-cols-3 sm:items-start sm:gap-4 sm:py-3 px-4">
                <label for="birthdate" class="block text-sm font-medium leading-6 text-gray-900 sm:pt-1.5">Birthdate <span class="text-red-500 font-bold">*</span></label>
                <div class="sm:col-span-2">
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                            @svg('icons/calendar-icon', 'w-5 h-5 text-gray-500 dark:text-gray-400')
                        </div>
                        <input datepicker datepicker-format="yyyy-mm-dd" value="{{ old('birthdate', $personnel->birthdate) }}" type="text" name="birthdate" id="birthdate" autocomplete="off" placeholder="birthdate" class="pl-10 block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:max-w-xs sm:text-sm sm:leading-6" placeholder="Select date">
                    </div>
                    @error('birthdate')
                        <span class="text-xs text-red-500 font-bold">{{ $message }}</span>
                    @enderror
                </div>
            </div>
            
            <!--office no-->
            <div class="sm:grid sm:grid-cols-3 sm:items-start sm:gap-4 sm:py-3 px-4">
                <label for="office-number" class="block text-sm font-medium leading-6 text-gray-900 sm:pt-1.5">Office</label>
                <div class="sm:col-span-2">
                    <input type="text" name="office_number" value="{{ old('office_number', $personnel->office_number) }}" id="office-number" autocomplete="off" placeholder="Ex: Godina A, Kati 3" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:max-w-xs sm:text-sm sm:leading-6">
                    @error('office_number')
                        <span class="text-xs text-red-500 font-bold">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="sm:grid sm:grid-cols-3 sm:items-start sm:gap-4 sm:py-3 px-4">
                <label for="bio" class="block text-sm font-medium leading-6 text-gray-900 sm:pt-1.5"> Biography Albanian </label>
                <div class="mt-1 sm:mt-0 sm:col-span-2">
                  <textarea id="bio" name="bio" rows="3" class="shadow-sm block w-full focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm border border-gray-300 rounded-md"></textarea>
                  {{-- <p class="mt-2 text-sm text-gray-500">Write a few sentences about yourself in albanian.</p> --}}
                </div>
            </div>

            <div class="sm:grid sm:grid-cols-3 sm:items-start sm:gap-4 sm:py-3 px-4">
                <label for="bio_en" class="block text-sm font-medium leading-6 text-gray-900 sm:pt-1.5"> Biography English </label>
                <div class="mt-1 sm:mt-0 sm:col-span-2">
                  <textarea id="bio_en" name="bio_en" rows="3" class="shadow-sm block w-full focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm border border-gray-300 rounded-md"></textarea>
                  {{-- <p class="mt-2 text-sm text-gray-500">Write a few sentences about yourself in english.</p> --}}
                </div>
            </div>

        </div>
      </div>
</x-card>
