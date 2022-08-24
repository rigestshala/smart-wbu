@props(['placeholder', 'label', 'key', 'options', 'value'])

<div class="flex flex-col md:flex-row border-b border-gray-200 py-1 my-1 px-2">
    <div class="w-1/4 font-bold mx-2 mt-3 text-gray-600">{{ $label }}</div>
    <div class="flex-1 flex flex-col md:flex-row w-3/4">
        <div class="flex-1 mx-2">
            <div class="p-1 bg-white flex flex-col">
                <x-select
                        disabled
                        :id="$key"
                        :name="$key"
                        :placeholder="$placeholder ?? $label ?? null"
                        :options="$options ?? []"
                        :value="$value ?? null"></x-select>
            </div>
        </div>
    </div>
</div>
