<x-card title="Student Photo">
    <div class="p-8" x-data="imageViewer()">
        <div class="flex justify-center items-center w-full">
            <label for="dropzone-file" class="flex flex-col justify-center items-center w-full p-10 bg-gray-50 rounded-lg border-2 border-gray-300 border-dashed cursor-pointer __dark:hover:bg-bray-800 __dark:bg-gray-700 hover:bg-gray-100 __dark:border-gray-600 __dark:hover:border-gray-500 _dark:hover:bg-gray-600">
                <div class="flex flex-col justify-center items-center pt-5 pb-6">
                    <!-- Display the selected or existing image -->
                    <template x-if="imageUrl">
                        <img :src="imageUrl"
                             class="object-cover rounded border border-gray-200"
                             style="width: 175px; height: 200px;">
                    </template>

                    <!-- Default placeholder SVG when no image is available -->
                    <template x-if="!imageUrl">
                        <svg class="mx-auto h-20 w-20 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48"
                             aria-hidden="true">
                            <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02"
                                  stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </template>
                </div>

                <!-- File input for uploading new photo -->
                <input class="block w-1/2 text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 cursor-pointer __dark:text-gray-400 focus:outline-none __dark:bg-gray-700 __dark:border-gray-600 __dark:placeholder-gray-400" aria-describedby="file_input_help" id="dropzone-file" type="file" name="photo" accept="image/*" @change="fileChosen">
                <p class="mt-1 text-sm text-gray-500 __dark:text-gray-300" id="file_input_help">PNG or JPG (MAX. 1200x1000px).</p>

                <!-- Error message for the photo input -->
                @error('photo')
                <small class="font-bold text-red-500">
                    {{ $message }}
                </small>
                @enderror
            </label>
        </div>
    </div>

    <!-- Alpine.js Script for Image Preview -->
    <script>
        function imageViewer() {
            return {
                imageUrl: null,

                init() {
                    this.imageUrl = "{{ $student->photo ? url('content/photos/students/orig/' . $student->photo) : '' }}";
                },

                fileChosen(event) {
                    this.fileToDataUrl(event, src => this.imageUrl = src);
                },

                fileToDataUrl(event, callback) {
                    if (!event.target.files.length) return;

                    let file = event.target.files[0],
                        reader = new FileReader();

                    reader.readAsDataURL(file);
                    reader.onload = e => callback(e.target.result);
                }
            }
        }
    </script>
</x-card>
