@extends('components.admin_layout')
@section('section')
<form action="{{ route('user.store') }}" method="POST" class="max-w-md mx-auto mt-10">
    @csrf
    <div class="sm:flex sm:items-center">
        <div class="sm:flex-auto">
          <h1 class="text-xl font-semibold text-gray-900">Personnel User </h1>
        </div>
        <div class="mt-2 sm:mt-0 sm:ml-16 sm:flex-none">
          <a href="{{ route('impersonation.options') }}" class="text-blue-500 hover:text-blue-600 hover:underline">Go back</a>
        </div>
    </div>
    @if(session('status'))
    <div class="relative block w-full p-4 mb-4 mt-2 text-base leading-5 text-white bg-green-500 rounded-lg opacity-100 font-semibold">
        {{ session('status')['message'] }}
    </div>
    @endif

    <div class="my-5">
        <label for="personnel" class="block mb-2 text-sm font-medium text-gray-900">Select Personnel</label>
        <select id="personnel" name="person_id" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
          <option selected disabled>Choose a personnel</option>
          @foreach ($personnel as $p)
            <option value="{{ $p->id }}">{{ $p->full_name }}</option>
          @endforeach
        </select>
        @error('person_id')
        <span class="text-red-500 text-sm">{{ $message }}</span>
        @enderror
    </div>

    <div class="mb-5">
      <label for="default_password" class="block mb-2 text-sm font-medium text-gray-900">Default Password</label>
      <input type="text" id="default_password" value="{{ $defaultPassword }}" class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5" disabled />
      <input type="hidden" name="default_password" value="{{ $defaultPassword }}" />
    </div>

    <div class="mb-5">
      <label for="password" class="block mb-2 text-sm font-medium text-gray-900">Change Password</label>
      <input type="text" id="password" name="password" class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" />
      @error('password')
        <span class="text-red-500 text-sm">{{ $message }}</span>
      @enderror
    </div>

    <button type="submit" class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center">Register New User</button>
</form>
@endsection