<x-layout>
    <h2 class="text-xl font-bold mb-4">
        Documents for: {{ $application->name }} {{ $application->surname }}
    </h2>

    <ul class="list-disc ml-6 space-y-2">
        @foreach($documents as $key => $value)
            @if(is_array($value))
                @foreach($value as $i => $file)
                    <li>
                        <a href="{{ Storage::url($file) }}" target="_blank" class="text-blue-600 hover:underline">
                            {{ ucfirst($key) }} {{ $i + 1 }}
                        </a>
                    </li>
                @endforeach
            @else
                <li>
                    <a href="{{ Storage::url($value) }}" target="_blank" class="text-blue-600 hover:underline">
                        {{ ucfirst($key) }}
                    </a>
                </li>
            @endif
        @endforeach
    </ul>
</x-layout>
