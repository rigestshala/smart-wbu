<x-layout>
    <div x-data="{ lang: '{{ $lang }}' }" x-init="$watch('lang', (value) => window.location.search = `?lang=${value}`)" class="sm:flex sm:items-center mb-2">
        <div class="sm:flex-auto">
          <h1 class="text-lg font-semibold leading-6 text-gray-900">Survey for @if ($lang == 'sq') {{ $course->name }} @else {{ $course->name_en }}  @endif</h1>
          <p class="text-sm text-gray-700">
            Lecturer: <span class="font-semibold">{{ $course->lecturer->fullname }}</span> 
            @if ($course->assistant)
                Assistant: <span class="font-semibold">{{ $course->assistant->fullname }}</span> 
            @endif
        </p>
        </div>
        <div class="mt-4 sm:ml-16 sm:mt-0 sm:flex-none">
            {{-- <a href="{{ route('survey.questions', ['lang' => (app()->getLocale() === 'en' ? 'sq' : 'en'), $course->id]) }}" class="inline-flex items-center gap-x-1.5 rounded-md bg-slate-500 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-slate-600 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-slate-500">
                @if (app()->getLocale() === 'en')
                    @svg('icons/albanian-flag', '-ml-0.5 h-5 w-5')
                    Shqip
                @else
                    @svg('icons/uk-flag', '-ml-0.5 h-5 w-5')
                    English
                @endif
            </a> --}}

            <div class="space-y-4 flex items-center space-y-0 space-x-6">
                <div class="flex items-center">
                  <input id="shqip" name="notification-method" type="radio" x-model="lang" value="sq" class="focus:ring-indigo-500 hover:cursor-pointer h-4 w-4 text-indigo-600 border-gray-300">
                  <label for="shqip" class="ml-1 block text-sm hover:cursor-pointer font-medium text-gray-700">Shqip</label>
                </div>
                <div class="flex items-center">
                  <input id="english" name="notification-method" type="radio" x-model="lang" value="en" class="focus:ring-indigo-500 hover:cursor-pointer h-4 w-4 text-indigo-600 border-gray-300">
                  <label for="english" class="ml-1 block text-sm hover:cursor-pointer font-medium text-gray-700">English</label>
                </div>
            </div>
        </div>
    </div>
    <form action="{{ route('survey.store', $course->id) }}" method="POST">
        @csrf
        @foreach ($surveyQuestions as $question)
        <div class="bg-white rounded-lg shadow mb-4">
            <div class="p-4">
                <label class="text-base font-semibold text-gray-900">{{ $question->text }}</label>
                <fieldset class="mt-2 grid grid-cols-1 gap-2 sm:grid-cols-2 sm:gap-4 2xl:gap-6 lg:grid-cols-3 2xl:grid-cols-5">
                    <legend class="sr-only">Notification method</legend>
                    <div class="col-span-1 flex rounded-md shadow-sm flex items-center pl-4 border border-gray-200 rounded dark:border-gray-700">
                        <input id="question_{{ $question->id }}_1" required type="radio" value="1" name="{{ $question->id }}" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 hover:cursor-pointer focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600">
                        <label for="question_{{ $question->id }}_1" class="w-full py-3 ml-2 text-sm font-medium text-gray-900 dark:text-gray-300 hover:cursor-pointer">
                            @if ($lang == 'sq') Aspak dakord @else Never agree  @endif
                        </label>
                    </div>
                    <div class="col-span-1 flex rounded-md shadow-sm flex items-center pl-4 border border-gray-200 rounded dark:border-gray-700">
                        <input id="question_{{ $question->id }}_2" required type="radio" value="2" name="{{ $question->id }}" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 hover:cursor-pointer focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600">
                        <label for="question_{{ $question->id }}_2" class="w-full py-3 ml-2 text-sm font-medium text-gray-900 dark:text-gray-300 hover:cursor-pointer">
                            @if ($lang == 'sq') Nuk jam dakord @else Not agree  @endif
                        </label>
                    </div>
                    <div class="col-span-1 flex rounded-md shadow-sm flex items-center pl-4 border border-gray-200 rounded dark:border-gray-700">
                        <input id="question_{{ $question->id }}_3" required type="radio" value="3" name="{{ $question->id }}" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 hover:cursor-pointer focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600">
                        <label for="question_{{ $question->id }}_3" class="w-full py-3 ml-2 text-sm font-medium text-gray-900 dark:text-gray-300 hover:cursor-pointer">
                            @if ($lang == 'sq') I/E pavendosur @else Indecisive  @endif
                        </label>
                    </div>
                    <div class="col-span-1 flex rounded-md shadow-sm flex items-center pl-4 border border-gray-200 rounded dark:border-gray-700">
                        <input id="question_{{ $question->id }}_4" required type="radio" value="4" name="{{ $question->id }}" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 hover:cursor-pointer focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600">
                        <label for="question_{{ $question->id }}_4" class="w-full py-3 ml-2 text-sm font-medium text-gray-900 dark:text-gray-300 hover:cursor-pointer">
                            @if ($lang == 'sq') Jam dakord @else Agree  @endif
                        </label>
                    </div>
                    <div class="col-span-1 flex rounded-md shadow-sm flex items-center pl-4 border border-gray-200 rounded dark:border-gray-700">
                        <input id="question_{{ $question->id }}_5" required type="radio" value="5" name="{{ $question->id }}" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 hover:cursor-pointer focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600">
                        <label for="question_{{ $question->id }}_5" class="w-full py-3 ml-2 text-sm font-medium text-gray-900 dark:text-gray-300 hover:cursor-pointer">
                            @if ($lang == 'sq') Plotësisht dakord @else Completely agree  @endif
                        </label>
                    </div>
                    {{-- <div class="col-span-1 flex rounded-md shadow-sm flex items-center pl-4 border border-gray-200 rounded dark:border-gray-700">
                        <input id="question_{{ $question->id }}_6" required type="radio" value="6" name="{{ $question->id }}" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 hover:cursor-pointer focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600">
                        <label for="question_{{ $question->id }}_6" class="w-full py-3 ml-2 text-sm font-medium text-gray-900 dark:text-gray-300 hover:cursor-pointer">{{  Str::ucfirst( trans('survey_answers.not_available') ) }}</label>
                    </div> --}}
                </fieldset>
            </div>
        </div>
        @endforeach
        <button type="submit" class="block w-full rounded-md bg-lime-600 px-3 py-3 text-center text-sm font-semibold text-white shadow-sm hover:bg-lime-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-lime-600">Submit</button>
    </form>
</x-layout>