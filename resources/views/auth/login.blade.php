@php
  $medical_quotes = [
      [
          "quote" => "The good physician treats the disease; the great physician treats the patient who has the disease.",
          "author" => "William Osler"
      ],
      [
          "quote" => "To cure sometimes, to relieve often, to comfort always.",
          "author" => "Hippocrates"
      ],
      [
          "quote" => "Wherever the art of Medicine is loved, there is also a love of Humanity.",
          "author" => "Hippocrates"
      ],
      [
          "quote" => "Listen to your patient – he is telling you the diagnosis.",
          "author" => "William Osler"
      ],
      [
          "quote" => "Kindness is the most important word in medicine.",
          "author" => "Unknown (Surgeon at retirement)"
      ],
      [
          "quote" => "Medicine is not only a science; it is also an art.",
          "author" => "Paracelsus"
      ],
      [
          "quote" => "Medicine is a science of uncertainty and an art of probability.",
          "author" => "William Osler"
      ],
      [
          "quote" => "The art of medicine consists in amusing the patient while nature cures the disease.",
          "author" => "Voltaire"
      ],
      [
          "quote" => "Let food be thy medicine and medicine be thy food.",
          "author" => "Hippocrates"
      ],
      [
          "quote" => "Walking is man’s best medicine.",
          "author" => "Hippocrates"
      ],
      [
          "quote" => "The greatest medicine of all is teaching people how not to need it.",
          "author" => "Hippocrates"
      ],
      [
          "quote" => "Healing is a matter of time, but it is sometimes also a matter of opportunity.",
          "author" => "Hippocrates"
      ],
      [
          "quote" => "Life is short, the art long.",
          "author" => "Hippocrates"
      ],
      [
          "quote" => "Half of what you learn in medical school is dead wrong.",
          "author" => "David L. Sackett"
      ],
      [
          "quote" => "In the last analysis, we see only what we are ready to see… we eliminate and ignore everything that is not part of our prejudices.",
          "author" => "Jean-Martin Charcot"
      ],
      [
          "quote" => "Symptoms… are in reality nothing but a cry from suffering organs.",
          "author" => "Jean-Martin Charcot"
      ],
      [
          "quote" => "Physician, heal thyself.",
          "author" => "Biblical Proverb (Luke 4:23)"
      ],
      [
          "quote" => "Medicines cure diseases, but only doctors can cure patients.",
          "author" => "Carl Jung"
      ],
      [
          "quote" => "Words are, of course, the most powerful drug used by mankind.",
          "author" => "Rudyard Kipling"
      ],
      [
          "quote" => "What you do in response to the ocean of suffering… may seem insignificant, but it is very important that you do it.",
          "author" => "Mahatma Gandhi"
      ]
  ];
@endphp
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" class="h-full bg-white">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name') }}</title>


    <link rel="icon" href="https://wbu.edu.al/assets/favicon/favicon.ico" type="image/x-icon" />
    <link rel="apple-touch-icon" sizes="180x180" href="https://wbu.edu.al/assets/favicon/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="https://wbu.edu.al/assets/favicon/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="https://wbu.edu.al/assets/favicon/favicon-16x16.png">

    @vite('resources/assets/css/app.css')

</head>
<body class="h-full">
  <div class="flex min-h-full">
    <div class="flex flex-1 flex-col justify-center px-4 py-12 sm:px-6 lg:flex-none lg:px-20 xl:px-24">
      <div class="mx-auto w-full max-w-sm lg:w-96">
        <div>
          @svg('icons/logo-h', 'h-24 w-auto text-primary')
          <h2 class="mt-8 text-2xl font-bold leading-9 tracking-tight text-gray-900">WBU Information System</h2>
          {{-- <p class="mt-2 text-sm leading-6 text-gray-500">
            Not a member?
            <a href="#" class="font-semibold text-indigo-600 hover:text-indigo-500">Start a 14 day free trial</a>
          </p> --}}
        </div>

        <div class="mt-10">
          <a href="{{ route('redirectGoogleAuth') }}" class="flex w-full shadow-md items-center justify-center gap-3 rounded-md bg-primary hover:brightness-90 px-3 py-1.5 text-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
            @svg('icons/google-mono', 'h-5 w-5 fill-white')
            <span class="text-sm font-semibold leading-6">Continue with WBU mail</span>
          </a>
        </div>

        @if(session()->has('error'))
          <div class="flex justify-between p-4 border border-red-500 bg-red-300 rounded-lg text-red-700 font-medium mt-4"
              x-data="{show: true}"
              x-init="setTimeout( ()=> {show = false}, 10000)"
              x-transition.leave.fade
              x-transition.enter.fade
              x-show="show">
              <div>
                  <small>{{ Session::get('error') }}</small>
              </div>
              <div @click="() => show = false">
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 cursor-pointer" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                  </svg>
              </div>
          </div>
        @endif
      </div>

      <footer class="flex justify-center text-xs leading-6 rounded-md bg-gray-100 py-2 mt-10">
        <p class="text-gray-500">&copy; Western Balkans University <span id="year">{{ date('Y') }}</span></p>
      </footer>
    </div>
    <div class="relative hidden w-0 flex-1 lg:block">
      <img class="absolute inset-0 h-full w-full object-cover brightness-90 hue-rotate-50 saturate-150" src="{{ asset('wbu.jpg') }}" alt="">
      <div class="absolute top-10 left-10 white-space-pre-line text-left mt-10 text-xs flex flex-col bg-gray-100/80 p-2 rounded-md max-w-md mx-auto w-full">
            <div class="italic text-gray-700">{{ Arr::random($medical_quotes)['quote'] }}</div>
            <small class="text-gray-500 self-end">&mdash; {{ Arr::random($medical_quotes)['author'] }}</small>
      </div>
      
    </div>
  </div>


  <script src="{{ asset('js/app.js') }}"></script>
  <script>
    document.getElementById("year").innerHTML = new Date().getFullYear();
  </script>
</body>
</html>
