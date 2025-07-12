<x-layout>
    <section x-data="{
        showForgotPasswordAlert(){
            Swal.fire({
                title: '{{ __('passwords.forgot_password') }}',
                html: '{{ __('passwords.forgot_password_alert') }}',
                icon: 'info',
                showCancelButton: true,
            })
            .then((result) => {
                if (result.isConfirmed) {
                    axios.post('{{ route("logout") }}')
                    .then(() => {
                        window.location.href = '/login';
                    })
                }
            });
        }
    }" class="dark:bg-gray-900">
        <div class="flex flex-col items-center justify-center py-8 mx-auto lg:py-0">
            <div class="w-full p-6 bg-white rounded-lg shadow _dark:border md:mt-0 sm:max-w-md _dark:bg-gray-800 _dark:border-gray-700 sm:p-8">
                <h2 class="mb-1 text-xl font-bold leading-tight tracking-tight text-gray-900 md:text-2xl dark:text-white">
                    {{ __('passwords.change_password') }}
                </h2>
                @if ($errors->any())
                    <div class="flex items-center p-3 my-4 text-sm text-red-500 border border-red-300 rounded-lg bg-red-50 _dark:bg-gray-800 _dark:text-red-400 _dark:border-red-800" role="alert">
                        <ul class="list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li class="font-medium">{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                @if (session('success'))
                    <div class="flex items-center p-4 my-4 text-sm text-green-700 border border-green-300 rounded-lg bg-green-50 _dark:bg-gray-800 _dark:text-green-400 _dark:border-green-800" role="alert">
                        <svg class="flex-shrink-0 inline w-5 h-5 me-3" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                            <path fill-rule="evenodd" d="M8.603 3.799A4.49 4.49 0 0 1 12 2.25c1.357 0 2.573.6 3.397 1.549a4.49 4.49 0 0 1 3.498 1.307 4.491 4.491 0 0 1 1.307 3.497A4.49 4.49 0 0 1 21.75 12a4.49 4.49 0 0 1-1.549 3.397 4.491 4.491 0 0 1-1.307 3.497 4.491 4.491 0 0 1-3.497 1.307A4.49 4.49 0 0 1 12 21.75a4.49 4.49 0 0 1-3.397-1.549 4.49 4.49 0 0 1-3.498-1.306 4.491 4.491 0 0 1-1.307-3.498A4.49 4.49 0 0 1 2.25 12c0-1.357.6-2.573 1.549-3.397a4.49 4.49 0 0 1 1.307-3.497 4.49 4.49 0 0 1 3.497-1.307Zm7.007 6.387a.75.75 0 1 0-1.22-.872l-3.236 4.53L9.53 12.22a.75.75 0 0 0-1.06 1.06l2.25 2.25a.75.75 0 0 0 1.14-.094l3.75-5.25Z" clip-rule="evenodd" />
                        </svg>                          
                        <div>
                          <span class="font-medium">{{ session('success') }}</span>
                        </div>
                    </div>
                @endif
                <form action="{{ route('postChangePassword') }}" method="POST" class="mt-4 space-y-4 lg:mt-5 md:space-y-5">
                    @csrf
                    <div>
                        <label for="current_password" class="block mb-2 text-sm font-medium text-gray-900 _dark:text-white">{{ __('passwords.current_password') }}</label>
                        <input type="password" name="current_password" value="{{ old('current_password') }}" id="current_password" autocomplete="off" placeholder="••••••••" class="bg-gray-50 border border-gray-300 text-gray-900 sm:text-sm rounded-lg focus:ring-blue-600 focus:border-blue-600 block w-full p-2.5 _dark:bg-gray-700 _dark:border-gray-600 _dark:placeholder-gray-400 _dark:text-white _dark:focus:ring-blue-500 _dark:focus:border-blue-500" required="">
                    </div>
                    <div>
                        <label for="new_password" class="block mb-2 text-sm font-medium text-gray-900 _dark:text-white">{{ __('passwords.new_password') }}</label>
                        <input type="password" name="new_password" value="{{ old('new_password') }}" id="new_password" autocomplete="off" placeholder="••••••••" class="bg-gray-50 border border-gray-300 text-gray-900 sm:text-sm rounded-lg focus:ring-blue-600 focus:border-blue-600 block w-full p-2.5 _dark:bg-gray-700 _dark:border-gray-600 _dark:placeholder-gray-400 _dark:text-white _dark:focus:ring-blue-500 _dark:focus:border-blue-500" required="">
                    </div>
                    <div>
                        <label for="new_password_confirmation" class="block mb-2 text-sm font-medium text-gray-900 _dark:text-white">{{ __('passwords.confirm_password') }}</label>
                        <input type="password" name="new_password_confirmation" value="{{ old('new_password_confirmation') }}" id="new_password_confirmation" autocomplete="off" placeholder="••••••••" class="bg-gray-50 border border-gray-300 text-gray-900 sm:text-sm rounded-lg focus:ring-blue-600 focus:border-blue-600 block w-full p-2.5 _dark:bg-gray-700 _dark:border-gray-600 _dark:placeholder-gray-400 _dark:text-white _dark:focus:ring-blue-500 _dark:focus:border-blue-500" required="">
                    </div>
                    <div class="text-sm">
                        <button type="button" x-on:click="showForgotPasswordAlert()" class="font-medium text-blue-600 hover:underline _dark:text-blue-500 focus:outline-none">{{ __('passwords.forgot_password') }}</button>
                    </div>
                    <button type="submit" class="w-full text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center _dark:bg-blue-600 _dark:hover:bg-blue-700 dark:focus:ring-blue-800">
                        Submit
                    </button>
                </form>
            </div>
        </div>
    </section>
</x-layout>
