<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name') }}</title>

    <link rel="shortcut icon" href="/favicon.png" type="image/x-icon">
    <link href="{{ mix('css/app.css') }}" rel="stylesheet">

</head>
<body>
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
         
            @if( session('error') )
              {{  session('error') }}
            @endif
            <div class="px-6 md:px-12">
              <div class="py-12">
                <div class="flex items-center before:flex-1 pb-6 before:border-t before:border-gray-200 before:mt-0.5 after:flex-1 after:border-t after:border-gray-200 after:mt-0.5">
                  <h1 class="uppercase text-center text-red-900 font-bold text-5xl px-2 border-x select-none">Bis</h1>
                </div>
                <h1 class="text-center text-red-900 font-bold text-3xl italic select-none">Bedër Information System</h1>
              </div>
              <a
                class="px-7 py-3 text-white font-medium text-sm leading-snug uppercase rounded shadow-md bg-red-900 hover:bg-red-800 hover:shadow-lg focus:shadow-lg focus:outline-none focus:ring-0 active:shadow-lg transition duration-150 ease-in-out w-full flex justify-center items-center"
                href="#!"
                role="button"
                data-mdb-ripple="true"
                data-mdb-ripple-color="light"
              >
                Continue with Bedër Mail
            </a>
            <div class="flex items-center my-4 before:flex-1 before:border-t before:border-slate-900 before:mt-0.5 after:flex-1 after:border-t after:border-slate-900 after:mt-0.5">
              <p class="text-center font-bold text-slate-900 mx-4 mb-0">OR</p>
            </div>
                <form action="#" method="POST">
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
                        class="form-check-input appearance-none h-4 w-4 border border-gray-300 rounded-sm bg-white checked:bg-blue-600 checked:border-blue-600 focus:outline-none transition duration-200 mt-1 align-top bg-no-repeat bg-center bg-contain float-left mr-2 cursor-pointer"
                        id="exampleCheck3"
                        {{ old('remember') ? 'checked' : '' }}
                      />
                      <label class="form-check-label inline-block text-gray-800" for="exampleCheck2">Remember me</label>
                    </div>
                  </div>
        
                  <button
                    type="submit"
                    class="inline-block px-7 py-3 bg-slate-900 text-white font-medium text-sm leading-snug uppercase rounded shadow-md hover:bg-slate-800 hover:shadow-lg focus:bg-slate-900 focus:shadow-lg focus:outline-none focus:ring-0 active:bg-slate-800 active:shadow-lg transition duration-150 ease-in-out w-full"
                    data-mdb-ripple="true"
                    data-mdb-ripple-color="light"
                  >
                    Sign in
                  </button>
                </form>
            </div>
            <div class="absolute inset-x-0 bottom-0 bg-red-900 py-6">
                <p class="mx-auto text-gray-50 text-center text-sm">Copyright © University College Bedër 2011-<span id="year"></span></p>
            </div>
        </div>
        </div>
      </div>
    </div>
  </section>

  <script>
    document.getElementById("year").innerHTML = new Date().getFullYear();
  </script>
</body>
</html>