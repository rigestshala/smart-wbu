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
  <section class="h-screen">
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
  </section>


{{-- <div class="min-h-full flex relative">
  <div class="flex-1 flex flex-col justify-center py-12 px-4 sm:px-6 lg:flex-none lg:px-20 xl:px-24">
    <div class="mx-auto w-full max-w-sm lg:w-96">
      <div>
        <img src="{{ asset('logo-beder.png') }}" class="h-12 w-auto" alt="logo">
        <h2 class="mt-6 text-3xl font-extrabold text-gray-900">Sign in to your account</h2>
        <p class="mt-2 text-sm text-gray-600">
          Or
          <a href="#" class="font-medium text-indigo-600 hover:text-indigo-500"> start your 14-day free trial </a>
        </p>
      </div>

      <div class="mt-8">
        <div>
          <div>
            <p class="text-sm font-medium text-gray-700">Sign in with</p>

            <div class="mt-1">
              <button type="submit" class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-red-900 hover:bg-red-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-600">Sign in with Bedër mail</button>
            </div>
          </div>

          <div class="mt-6 relative">
            <div class="absolute inset-0 flex items-center" aria-hidden="true">
              <div class="w-full border-t border-gray-300"></div>
            </div>
            <div class="relative flex justify-center text-sm">
              <span class="px-2 bg-white text-gray-500"> Or continue with </span>
            </div>
          </div>
        </div>

        <div class="mt-6">
          <form action="#" method="POST" class="space-y-6">
            <div>
              <label for="email" class="block text-sm font-medium text-gray-700"> Email address </label>
              <div class="mt-1">
                <input id="email" name="email" type="email" autocomplete="email" required class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
              </div>
            </div>

            <div class="space-y-1">
              <label for="password" class="block text-sm font-medium text-gray-700"> Password </label>
              <div class="mt-1">
                <input id="password" name="password" type="password" autocomplete="current-password" required class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
              </div>
            </div>

            <div class="flex items-center justify-between">
              <div class="flex items-center">
                <input id="remember-me" name="remember-me" type="checkbox" class="h-4 w-4 text-slate-900 focus:ring-slate-800 border-gray-300 rounded">
                <label for="remember-me" class="ml-2 block text-sm text-gray-900"> Remember me </label>
              </div>
              <div></div>
            </div>

            <div>
              <button type="submit" class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-slate-900 hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-slate-500">Sign in</button>
            </div>
          </form>
        </div>
      </div>
    </div>
    <div class="mt-12 border-t border-gray-200 py-8 absolute inset-x-0 bottom-0">
      <p class="text-sm sm:text-base text-gray-400 text-left pl-16 sm:pl-6 lg:pl-20 xl:pl-24">Copyright &copy; University College Bedër 2011-<span id="year"></span>.</p>
    </div>
  </div>
  <div class="hidden lg:block relative w-0 flex-1">
    <img class="absolute inset-0 h-full w-full object-cover" src="https://images.unsplash.com/photo-1505904267569-f02eaeb45a4c?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=crop&w=1908&q=80" alt="">
  </div>
</div>  --}}


  <script src="{{ asset('js/app.js') }}"></script>
  <script>
    document.getElementById("year").innerHTML = new Date().getFullYear();
  </script>
</body>
</html>
