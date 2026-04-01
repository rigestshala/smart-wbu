<x-card title="Photo">
    <div class="p-4" x-data="imageViewer()" x-init="init()" @dragover.prevent @drop.prevent="onDrop($event)">
        <div class="flex flex-col items-center space-y-4">

            <!-- Drop / Crop area -->
            <div class="w-60 h-60 bg-gray-100 border border-dashed border-gray-300 flex items-center justify-center overflow-hidden rounded relative">
                <template x-if="!imageUrl">
                    <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
                        <svg class="mx-auto h-20 w-20 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                            <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>
                </template>

                <template x-if="imageUrl">
                    <img :src="imageUrl" id="cropper-image" class="max-w-full h-auto" />
                </template>

            </div>

            <!-- Crop controls (only when image is loaded) -->
            <template x-if="imageUrl">
                <div class="flex space-x-2">
                    <button type="button" @click="zoom(0.1)" class="bg-gray-200 px-3 py-1 rounded hover:bg-gray-300">Zoom In</button>
                    <button type="button" @click="zoom(-0.1)" class="bg-gray-200 px-3 py-1 rounded hover:bg-gray-300">Zoom Out</button>
                    <button type="button" @click="rotate(90)" class="bg-gray-200 px-3 py-1 rounded hover:bg-gray-300">Rotate</button>
                    <button type="button" @click="resetCropper" class="bg-gray-200 px-3 py-1 rounded hover:bg-gray-300">Reset</button>
                </div>
            </template>

            <!-- Upload / Replace button -->
            <div>
                <input type="file" name="photo" id="photo-input" accept="image/*" class="hidden" @change="fileChosen">
                <button type="button" @click="triggerFileInput"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
                    <span x-text="imageUrl ? 'Replace Photo' : 'Upload Photo'"></span>
                </button>
            </div>

            <!-- Hidden input for form submission -->
            <input type="hidden" name="photo" :value="croppedImage">

            @error('photo')
            <small class="font-bold text-red-500">{{ $message }}</small>
            @enderror
        </div>
    </div>

    <script>
        function imageViewer() {
            return {
                imageUrl: '',
                croppedImage: '',
                cropper: null,
                cropperScriptLoaded: false,

                async init() {
                    // Load Cropper CSS/JS if needed
                    if (typeof Cropper === 'undefined') {
                        await this.loadCropperJS();
                    }
                    this.cropperScriptLoaded = true;

                    // If there is an existing photo, initialize it
                    @if ($errors->any())
                        this.imageUrl = '';
                    @elseif ($personnel->photo)
                        this.imageUrl = "/content/photos/personnel/orig/{{ $personnel->photo }}";
                        // Wait a tick so the image is in DOM, then init cropper
                        this.$nextTick(() => {
                            this.initializeCropper();
                        });
                    @endif
                },

                async loadCropperJS() {
                    // Load CSS
                    if (!document.querySelector('link[href*="cropper.min.css"]')) {
                        const style = document.createElement('link');
                        style.rel = 'stylesheet';
                        style.href = 'https://unpkg.com/cropperjs/dist/cropper.min.css';
                        document.head.appendChild(style);
                    }
                    // Load JS
                    return new Promise((resolve, reject) => {
                        const script = document.createElement('script');
                        script.src = 'https://unpkg.com/cropperjs/dist/cropper.min.js';
                        script.onload = () => resolve();
                        script.onerror = () => reject(new Error('Failed to load CropperJS'));
                        document.head.appendChild(script);
                    });
                },

                triggerFileInput() {
                    this.$refs.photoInput?.click();
                    // Fallback
                    document.getElementById('photo-input').click();
                },

                fileChosen(event) {
                    const file = event.target.files[0];
                    if (!file) return;

                    const reader = new FileReader();
                    reader.onload = (e) => {
                        this.imageUrl = e.target.result;
                        // Wait until DOM updated
                        this.$nextTick(() => {
                            this.initializeCropper();
                        });
                    };
                    reader.readAsDataURL(file);
                },

                onDrop(event) {
                    const dt = event.dataTransfer;
                    const files = dt.files;
                    if (files && files.length) {
                        const file = files[0];
                        if (file.type.startsWith('image/')) {
                            const reader = new FileReader();
                            reader.onload = (e) => {
                                this.imageUrl = e.target.result;
                                this.$nextTick(() => {
                                    this.initializeCropper();
                                });
                            };
                            reader.readAsDataURL(file);
                        }
                    }
                },

                initializeCropper() {
                    const image = document.getElementById('cropper-image');
                    if (!image) {
                        console.error('Cropper: cropper-image element not found');
                        return;
                    }
                    if (!this.cropperScriptLoaded) {
                        console.error('Cropper script is not loaded yet');
                        return;
                    }

                    // Destroy previous instance if any
                    if (this.cropper) {
                        try {
                            this.cropper.destroy();
                        } catch (error) {
                            console.warn('Error destroying previous cropper:', error);
                        }
                        this.cropper = null;
                    }

                    // Create new Cropper
                    try {
                        this.cropper = new Cropper(image, {
                            aspectRatio: 1,
                            viewMode: 1,
                            autoCropArea: 1,
                            crop: () => {
                                const canvas = this.cropper.getCroppedCanvas({
                                    width: 300,
                                    height: 300,
                                });
                                this.croppedImage = canvas.toDataURL('image/jpeg');
                            }
                        });
                    } catch (error) {
                        console.error('Error initializing Cropper:', error, Cropper);
                    }
                },

                zoom(amount) {
                    if (this.cropper) {
                        this.cropper.zoom(amount);
                    }
                },

                rotate(deg) {
                    if (this.cropper) {
                        this.cropper.rotate(deg);
                    }
                },

                resetCropper() {
                    if (this.cropper) {
                        this.cropper.reset();
                    }
                }
            };
        }
    </script>
</x-card>
