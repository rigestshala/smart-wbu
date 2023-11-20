<div class="grid grid-cols-1 gap-x-6 gap-y-3 sm:grid-cols-6"
    x-data="{
        publicationErrors: {{ Js::from($errors->get('publication.*')) }},
        getPublicationError(id, prop){
            return this.publicationErrors[`publication.${id}.${prop}`]
        }
    }">
    <input type="hidden" x-model="pub.id" x-bind:name="'publication['+index+'][id]'">

    <!--type-->
    <div class="sm:col-span-3 sm:col-start-1">
        <label x-bind:for="'publication['+index+'][pub_type_id]'" class="block text-xs font-medium leading-6 text-gray-900">Type <span class="text-red-500 text-base">*</span></label>
        <div>
            <select type="text" x-model="pub.pub_type_id" x-bind:name="'publication['+index+'][pub_type_id]'" x-bind:id="'publication['+index+'][pub_type_id]'" autocomplete="off" class="block w-full rounded-md border-0 py-1 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
                <option value="">select</option>
                @foreach ($pubTypes as $pub )
                    <option value="{{ $pub->id }}">{{ $pub->type }} ({{ $pub->code }})</option>
                @endforeach
            </select>
        </div>
        <template x-for="error of getPublicationError(index,'pub_type_id')">
            <small class="font-bold text-xs text-red-500" x-text="error"></small>
        </template>
    </div>

     <!--author count-->
    <div class="sm:col-span-3">
        <label x-bind:for="'publication['+index+'][author_count]'"  class="block text-xs font-medium leading-6 text-gray-900">Author count</label>
        <div>
            <input type="number" x-model="pub.author_count" placeholder="author count" x-bind:name="'publication['+index+'][author_count]'" x-bind:id="'publication['+index+'][author_count]'" min="0" max="100"  autocomplete="off" placeholder="university" class="block w-full rounded-md border-0 py-1 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
            @error('pub.author_count')
                <span class="text-xs font-bold text-red-500">{{ $message }}</span>
            @enderror
        </div>
    </div>

    <!--citation-->
    <div class="sm:col-span-5 sm:col-start-1">
        <label x-bind:for="'publication['+index+'][citation]'" class="block text-xs font-medium leading-6 text-gray-900">Citation <span class="text-red-500 text-base">*</span></label>
        <div>
            <textarea x-model="pub.citation" x-bind:name="'publication['+index+'][citation]'" x-bind:id="'publication['+index+'][citation]'" rows="2" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6"> 

            </textarea>
        </div>
        <template x-for="error of getPublicationError(index,'citation')">
            <small class="font-bold text-xs text-red-500" x-text="error"></small>
        </template>
    </div>


    <div class="sm:col-span-1">
        <button type="button" @click="removePublication(pub)" class="sm:mt-6 w-full rounded-md bg-red-600 px-2.5 py-1.5 text-sm font-semibold text-white shadow-sm hover:bg-red-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-600">Remove</button>
    </div>

</div>
