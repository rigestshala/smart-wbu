<x-layout :title="'Edit '.$academic_year->name.' fees'">
    <div class="w-full rounded-lg overflow-hidden shadow bg-white border">
        <div class="mt-2 py-5">
            <form action="{{ route('fees.update', $academic_year->id) }}" method="POST">
                @csrf
                @foreach ($fees as $fee)
                    <div class="flex justify-between items-center px-4 py-1 border-b border-gray-150">
                        <label class="text-gray-700 font-semibold">{{ $fee->studyProgram->name }}</label>
                        <div>
                            <input type="text" name="fee[{{ $fee->id }}]{{ $fee->study_program_id }}]" value="{{ $fee->fee }}" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded focus:ring-indigo-500 focus:border-indigo-500 p-0.5 w-2/3" placeholder="enter fee" required> <span>€</span>
                        </div>
                    </div>
                @endforeach
                <div class="flex justify-end pt-4 mr-16">
                    <x-success-button>Save changes</x-success-button>
                </div>
            </form>
        </div>
    </div>
</x-layout>