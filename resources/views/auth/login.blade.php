<?php

$medical_trivia = [
  [
      "fact" => "Hemoglobin can bind up to four molecules of oxygen, making it essential for oxygen transport in the blood.",
      "image" => "https://upload.wikimedia.org/wikipedia/commons/thumb/3/3d/1GZX_Haemoglobin.png/500px-1GZX_Haemoglobin.png",
      "source" => "Wikipedia",
      "source_url" => "https://en.wikipedia.org/wiki/Hemoglobin"
  ],
  [
      "fact" => "The human brain contains approximately 86 billion neurons.",
      "image" => "https://upload.wikimedia.org/wikipedia/commons/thumb/8/89/Brain_autopsy_lateral_view.jpg/960px-Brain_autopsy_lateral_view.jpg",
      "source" => "Wikipedia",
      "source_url" => "https://en.wikipedia.org/wiki/Human_brain"
  ],
  [
      "fact" => "The liver is the only human organ that can regenerate itself.",
      "image" => "https://upload.wikimedia.org/wikipedia/commons/thumb/6/6f/Human_Hepar.jpg/500px-Human_Hepar.jpg",
      "source" => "Wikipedia",
      "source_url" => "https://en.wikipedia.org/wiki/Liver"
  ],
  [
      "fact" => "The average adult human body contains about 5 liters of blood.",
      "image" => "https://upload.wikimedia.org/wikipedia/commons/thumb/e/e7/Bloodbags.jpg/500px-Bloodbags.jpg",
      "source" => "Wikipedia",
      "source_url" => "https://en.wikipedia.org/wiki/Blood"
  ],
  [
      "fact" => "Laughing 100 times is roughly equivalent to 10 minutes on a rowing machine in terms of cardiovascular workout.",
      "image" => "https://upload.wikimedia.org/wikipedia/commons/thumb/6/6b/Laughing_boy_at_golden_hour.jpg/500px-Laughing_boy_at_golden_hour.jpg",
      "source" => "Mayo Clinic via Wikipedia",
      "source_url" => "https://en.wikipedia.org/wiki/Laughter"
  ],
  [
      "fact" => "The smallest bones in the human body are found in the ear.",
      "image" => "https://upload.wikimedia.org/wikipedia/commons/5/5f/Gray919.png",
      "source" => "Wikipedia",
      "source_url" => "https://en.wikipedia.org/wiki/Ear"
  ],
  [
      "fact" => "Skin is the largest organ of the human body.",
      "image" => "https://upload.wikimedia.org/wikipedia/commons/thumb/d/df/Elephant_skin_%283689577529%29.jpg/960px-Elephant_skin_%283689577529%29.jpg",
      "source" => "Wikipedia",
      "source_url" => "https://en.wikipedia.org/wiki/Human_skin"
  ],
  [
      "fact" => "“Wherever the art of Medicine is loved, there is also a love of Humanity.”",
      "image" => "https://upload.wikimedia.org/wikipedia/commons/7/7c/Hippocrates.jpg",
      "source" => "Hippocrates",
      "source_url" => "https://en.wikipedia.org/wiki/Hippocrates"
  ],
  [
      "fact" => "Sneezes can travel at speeds of up to 100 miles per hour.",
      "image" => "https://upload.wikimedia.org/wikipedia/commons/thumb/7/77/Sneeze.JPG/500px-Sneeze.JPG",
      "source" => "Wikipedia",
      "source_url" => "https://en.wikipedia.org/wiki/Sneeze"
  ]
];
?>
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

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Text:ital@0;1&family=Source+Sans+3:ital,wght@0,200..900;1,200..900&display=swap" rel="stylesheet">


    @vite('resources/assets/css/app.css')

</head>
<body class="h-full sans">
  @if(false)
    <div class="bg-amber-300 p-4 flex justify-between notice" style="          position:sticky; top:0; z-index: 100;      background-color: rgb(252 211 77);">
        <div class="flex gap-4 items-center">
            <span class="font-bold">Notice!</span>
            <span>The course Add &amp; Drop period for Bachelor and Integrated Programs (Medicine, Dentistry, and Pharmacy) will take place between <strong>23-24 October</strong>.</span>
        </div>
    </div>
    @endif
  <div class="flex min-h-full">
    <div class="flex flex-1 flex-col items-center justify-center px-4 pt-12 pb-4 sm:px-6 lg:flex-none lg:px-20 xl:px-24">
      <div class="grow mx-auto w-full max-w-sm lg:w-96 flex flex-col justify-center">
        <div>
          <img src="{{ asset('images/smart-logo.png') }}" alt="Smart Logo" class="h-12 w-auto text-gray-100">
          {{-- <h2 class="mt-8 text-2xl font-bold leading-9 tracking-tight text-gray-900">WBU Information System</h2> --}}
        </div>

        <div class="mt-10 flex flex-col gap-4">
          <a href="{{ route('redirectGoogleAuth') }}" class="flex w-full shadow-md items-center justify-center gap-3 rounded-md bg-primary hover:bg-primary-dark transition-colors duration-300 ease-in-out px-3 py-3 text-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
            @svg('icons/google-mono', 'h-5 w-5 fill-white')
            <span class="text-base font-semibold leading-6">Continue with WBU mail</span>
          </a>

          <div class="flex text-xs justify-end items-center gap-2">
            <div class="leading-6 flex items-center gap-1">Experiencing issues logging in? <a href="mailto:smart@wbu.edu.al" class="text-primary hover:text-primary-dark transition-colors duration-300 ease-in-out font-semibold flex items-center gap-1">
              <span>Contact Support</span>
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-3 w-3">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 0 0 3 8.25v10.5A2.25 2.25 0 0 0 5.25 21h10.5A2.25 2.25 0 0 0 18 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" />
              </svg></a>
            </div>
          </div>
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

      <footer class="flex max-w-sm w-full mx-auto justify-center text-xs leading-6 rounded-md _bg-gray-100 py-2 mt-10">
        <p class="text-gray-500">&copy; Western Balkans University <span id="year">{{ date('Y') }}</span></p>
      </footer>
    </div>
    <div class="relative hidden w-0 flex-1 xl:block">
      <div class="absolute bg-gradient-to-r from-primary-darker/90 to-50% to-primary/60  h-full w-full z-20"></div>
      <img class="absolute inset-0 h-full w-full object-cover brightness-90 hue-rotate-50 saturate-150" src="{{ asset('wbu.jpg') }}" alt="">
      <div class="drop-shadow-[2px_4px_2px_rgba(0,0,0,0.3)] z-30 _bg-white/50 flex absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 white-space-pre-line text-left mt-10 text-xs items-center gap-8 p-4 rounded-2xl max-w-2xl mx-auto w-full z-10">
        @php $currentTrivia = Arr::random($medical_trivia); @endphp
        <div class="shrink-0 rounded-full overflow-hidden bg-white border-2 border-gray-200">
          <img class="h-24 w-24 object-cover object-center shadow-lg" src="{{ $currentTrivia['image'] }}" alt="">
        </div>
        <div class="flex flex-col gap-2">
          <div class="text-2xl text-white _text-gray-900 font-semibold font-serif">{{ $currentTrivia['fact'] }}</div>
          <a href="{{ $currentTrivia['source_url'] }}" target="_blank" class="text-white drop-shadow-xl _text-blue-800 font-bold hover:underline self-end flex items-center gap-1">
              <span>&mdash; {{ $currentTrivia['source'] }}</span> 
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-3 w-3">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 0 0 3 8.25v10.5A2.25 2.25 0 0 0 5.25 21h10.5A2.25 2.25 0 0 0 18 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" />
              </svg>
          </a>
        </div>
      </div>
      
    </div>
  </div>


  <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
