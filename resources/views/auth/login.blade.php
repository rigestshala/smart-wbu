<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" class="h-full bg-white">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name') }}</title>

    <link rel="shortcut icon" href="/favicon.png" type="image/x-icon">
    <link href="{{ mix('css/app.css') }}" rel="stylesheet">

</head>
<body class="h-full">
  {{-- <section class="h-screen">
    <div class="w-full h-full">
      <div class="flex justify-center items-center flex-wrap h-full text-gray-800 bg-gray-50">
        <div class="md:w-6/12 lg:w-8/12">
          <div style="background-image: url({{ asset('beder.jpg') }})" class='w-full h-screen hidden md:block brightness-75 hue-rotate-50 saturate-150 bg-cover bg-center'></div>
        </div>
        <div class="md:w-6/12 lg:w-4/12 shadow-2xl">
          <div class="relative h-screen">
            <div class="py-4">
              <img src="{{ asset('logo-beder.png') }}" class="w-1/2 mx-auto" alt="logo">
            </div>
            <div class="px-6 md:px-12">
              <div class="py-12">
                <div class="flex items-center before:flex-1 pb-6 before:border-t before:border-gray-200 before:mt-0.5 after:flex-1 after:border-t after:border-gray-200 after:mt-0.5">
                  <h1 class="uppercase text-center text-red-900 font-bold text-5xl px-2 border-x select-none">Bis</h1>
                </div>
                <h1 class="text-center text-red-900 font-bold text-2xl md:text-3xl italic select-none">Bedër Information System</h1>
              </div>
              @if(session()->has('error'))
                    <div class="flex justify-between p-4 border border-red-500 bg-red-300 rounded-lg text-red-700 font-medium mb-4"
                        x-data="{show: true}"
                        x-init="setTimeout( ()=> {show = false}, 10000)"
                        x-transition.leave.fade
                        x-transition.enter.fade
                        x-show="show">
                        <div>
                            <span>{{ Session::get('error') }}</span>
                        </div>
                        <div @click="() => show = false">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 cursor-pointer" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </div>
                    </div>
                @endif
              <a
                href="{{ route('redirectGoogleAuth') }}"
                class="px-7 py-3 text-white font-medium text-sm leading-snug uppercase rounded shadow-md bg-red-900 hover:bg-red-800 hover:shadow-lg focus:shadow-lg focus:outline-none focus:ring-0 active:shadow-lg transition duration-150 ease-in-out w-full flex justify-center items-center"
                role="button"
                data-mdb-ripple="true"
                data-mdb-ripple-color="light"
              >
                Continue with Bedër Mail
              </a>
              <div class="flex items-center my-4 before:flex-1 before:border-t before:border-slate-900 before:mt-0.5 after:flex-1 after:border-t after:border-slate-900 after:mt-0.5">
                <p class="text-center font-bold text-slate-900 mx-4 mb-0">OR</p>
              </div>
                <form action="{{ route('login') }}" method="POST">
                  @csrf

                  <div class="mb-6">
                    <input
                      type="email"
                      name="email" value="{{ old('email') }}" required autocomplete="email"
                      class="form-control block w-full px-4 py-2 text-xl font-normal text-gray-700 bg-white bg-clip-padding border border-solid border-gray-300 rounded transition ease-in-out m-0 focus:text-gray-700 focus:bg-white focus:border-blue-600 focus:outline-none"
                      placeholder="Email address"
                    />
                    @error('email')
                      <small class="font-bold text-red-500">
                        {{ $message }}
                      </small>
                    @enderror
                  </div>
        
                  <div class="mb-6">
                    <input
                      type="password"
                      name="password"
                      class="form-control block w-full px-4 py-2 text-xl font-normal text-gray-700 bg-white bg-clip-padding border border-solid border-gray-300 rounded transition ease-in-out m-0 focus:text-gray-700 focus:bg-white focus:border-blue-600 focus:outline-none"
                      placeholder="Password"
                    />
                    @error('password')
                      <small class="font-bold text-red-500">
                        {{ $message }}
                      </small>
                    @enderror
                  </div>
        
                  <div class="flex justify-between items-center mb-6">
                    <div class="form-group form-check">
                      <input
                        type="checkbox"
                        name="remember"
                        id="remember"
                        class="form-check-input appearance-none h-4 w-4 border border-gray-300 rounded-sm bg-white checked:bg-blue-600 checked:border-blue-600 focus:outline-none transition duration-200 mt-1 align-top bg-no-repeat bg-center bg-contain float-left mr-2 cursor-pointer"
                        id="exampleCheck3"
                        {{ old('remember') ? 'checked' : '' }}
                      />
                      <label class="form-check-label inline-block text-gray-800" for="remember">{{ __('Remember Me') }}</label>
                    </div>
                  </div>
        
                  <button
                    type="submit"
                    class="inline-block px-7 py-3 bg-slate-900 text-white font-medium text-sm leading-snug uppercase rounded shadow-md hover:bg-slate-800 hover:shadow-lg focus:bg-slate-900 focus:shadow-lg focus:outline-none focus:ring-0 active:bg-slate-800 active:shadow-lg transition duration-150 ease-in-out w-full"
                    data-mdb-ripple="true"
                    data-mdb-ripple-color="light"
                  >
                  {{ __('Login') }}
                  </button>
                </form>
            </div>
            <div class="absolute hidden xl:block inset-x-0 bottom-0 bg-red-900 py-6">
                <p class="mx-auto text-gray-50 text-center text-sm">Copyright © University College Bedër 2011-<span id="year"></span></p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section> --}}

<div class="flex min-h-full">
  <div class="flex flex-1 flex-col justify-center px-4 py-12 sm:px-6 lg:flex-none lg:px-20 xl:px-24">
    <div class="mx-auto w-full max-w-sm lg:w-96">
      <div>
        @svg('icons/logo-h', 'h-12 w-auto text-red-900')
        <h2 class="mt-8 text-2xl font-bold leading-9 tracking-tight text-gray-900">Bedër Information System</h2>
        {{-- <p class="mt-2 text-sm leading-6 text-gray-500">
          Not a member?
          <a href="#" class="font-semibold text-indigo-600 hover:text-indigo-500">Start a 14 day free trial</a>
        </p> --}}
      </div>

      <div class="mt-10">
        <a href="{{ route('redirectGoogleAuth') }}" class="flex w-full shadow-md items-center justify-center gap-3 rounded-md bg-red-800 hover:bg-red-700 px-3 py-1.5 text-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#1D9BF0]">
          @svg('icons/google', 'h-5 w-5')
          <span class="text-sm font-semibold leading-6">Continue with Bedër mail</span>
        </a>
        {{-- <div class="relative mt-10">
          <div class="absolute inset-0 flex items-center" aria-hidden="true">
            <div class="w-full border-t border-gray-200"></div>
          </div>
          <div class="relative flex justify-center text-sm font-medium leading-6">
            <span class="bg-white px-6 text-gray-900">Or continue with</span>
          </div>
        </div> --}}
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
      @if (false)
      <div class="mt-5">
        <div>
          <form action="{{ route('login') }}" method="POST" class="space-y-6">
            @csrf
            <div>
              <label for="email" class="block text-sm font-medium leading-6 text-gray-900">Email address</label>
              <div class="mt-2">
                <input id="email" name="email" type="email" autocomplete="email" value="{{ old('email') }}" required class="block w-full rounded-md border-0 py-1.5 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
                @error('email')
                  <small class="font-bold text-red-500">
                    {{ $message }}
                  </small>
                @enderror
              </div>
            </div>

            <div>
              <label for="password" class="block text-sm font-medium leading-6 text-gray-900">Password</label>
              <div class="mt-2">
                <input id="password" name="password" type="password" autocomplete="current-password" required class="block w-full rounded-md border-0 py-1.5 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
                @error('password')
                  <small class="font-bold text-red-500">
                    {{ $message }}
                  </small>
                @enderror
              </div>
            </div>

            <div  x-data="{show: false}"  x-cloak>
              <div class="flex items-center justify-between">
                <div class="flex items-center">
                  <input id="remember-me" name="remember" {{ old('remember') ? 'checked' : '' }} type="checkbox" class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-600">
                  <label for="remember-me" class="ml-3 block text-sm leading-6 text-gray-700">Remember me</label>
                </div>

                <div class="text-sm leading-6">
                  {{-- <button type="button" x-on:click="show=true" class="font-semibold text-indigo-600 hover:text-indigo-500">Forgot password?</button> --}}
                  <a href="{{ route('password.request') }}" class="font-semibold text-indigo-600 hover:text-indigo-500">Forgot password?</a>
                </div>
              </div>
              <div x-init="setTimeout( ()=> {show = false}, 10000)"
                x-transition.leave.fade
                x-transition.enter.fade
                x-show="show" class="flex p-4 my-4 text-sm text-yellow-800 border border-yellow-300 rounded-lg bg-yellow-50 dark:bg-gray-800 dark:text-yellow-300 dark:border-yellow-800" role="alert">
                <ul class="list-disc pl-2.5">
                  <li>Please sign in with your <span class="font-medium">Bedër email</span> and reset the password.</li>
                  <li>If you have forgotten your Bedër email password, please contact the IT office.</li>
                </ul>
              </div>
            </div>
            <div>
              <button type="submit" class="flex w-full shadow-md justify-center rounded-md bg-slate-900 px-3 py-1.5 text-sm font-semibold leading-6 text-white shadow-sm hover:bg-slate-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-slate-800">Sign in</button>
            </div>
          </form>
        </div>
      </div>
      @endif
    </div>
    <footer class="flex justify-center text-xs leading-6 rounded-md bg-gray-100 py-2 mt-10">
      <p class="text-gray-500">&copy; Bedër University College 2011-<span id="year"></span>.</p>
    </footer>
  </div>
  <div class="relative hidden w-0 flex-1 lg:block">
    {{-- <img class="absolute inset-0 h-full w-full object-cover" src="https://images.unsplash.com/photo-1496917756835-20cb06e75b4e?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=crop&w=1908&q=80" alt=""> --}}
    <img class="absolute inset-0 h-full w-full object-cover" src="{{ asset('beder.jpg') }}" alt="">
  </div>
</div>


<script src="{{ asset('js/app.js') }}"></script>
<script>
  document.getElementById("year").innerHTML = new Date().getFullYear();
</script>
</body>
</html>
