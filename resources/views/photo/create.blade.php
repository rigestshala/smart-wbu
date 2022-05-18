<x-layout title="Photo create">
    <div class="w-full md:w-96 md:max-w-full mx-auto">
        <div class="p-6 border border-gray-300 sm:rounded-md">
          <form action="{{ route('photo.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <label class="block mb-6">
              <span class="text-gray-700">Your photo</span>
              <input required name="photo" id="photo" type="file" class="block w-full mt-1 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"/>
              @error('photo')
                <small class="font-bold text-red-500">
                  {{ $message }}
                </small>
              @enderror
            </label>
            <div class="mb-6">
              <button type="submit" class=" h-10 px-5 text-gray-50 bg-gray-700 rounded-lg transition-colors duration-150 focus:shadow-outline hover:bg-gray-800">
                Upload
              </button>
            </div>
          </form>
        </div>
    </div>
</x-layout>