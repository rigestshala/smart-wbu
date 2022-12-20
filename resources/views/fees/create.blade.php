<x-layout :title="$academic_year->name">
    {{-- <div class="w-full rounded-lg overflow-hidden shadow bg-white border">
        <div class="mt-2 py-5">
            <form action="{{ route('fees.store', $academic_year->id) }}" method="POST">
                @csrf
                @foreach ($fees as $fee)
                    <div class="flex justify-between items-center px-4 py-1 border-b border-gray-150">
                        <label class="text-gray-700 font-semibold">{{ $fee->studyProgram->name }}</label>
                        <div>
                            <input type="text" name="fee[{{ $fee->study_program_id }}]" value="{{ $fee->fee }}" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded focus:ring-indigo-500 focus:border-indigo-500 p-0.5 w-2/3" placeholder="enter fee" required> <span>€</span>
                        </div>
                    </div>
                @endforeach
                <div class="flex justify-end pt-4 mr-16">
                    <x-success-button>Save all</x-success-button>
                </div>
            </form>
        </div>
    </div> --}}






    <!-- This example requires Tailwind CSS v2.0+ -->
    <div>
        <h3 class="text-lg leading-6 font-medium text-gray-900">Applicant Information</h3>
        <p class="mt-1 max-w-2xl text-sm text-gray-500">Personal details and application.</p>
    </div>
  <div class="mt-5 border-t border-gray-200">
    <dl class="divide-y divide-gray-200">
        <form action="{{ route('fees.store', $academic_year->id) }}" method="POST">
            @csrf
            @foreach ($fees as $fee)
                <div class="py-4 sm:py-5 sm:grid sm:grid-cols-4 sm:gap-4">
                    <dt class="text-sm font-medium text-gray-500 sm:col-span-2">{{ $fee->studyProgram->name }}</dt>
                    <dd class="mt-1 flex text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                        @foreach ($fee_categories as $category )
                        <span class="flex items-center gap-1">
                            {{ $category->name }}
                            <div>
                                <input type="text" name="fee[{{ $fee->study_program_id }}][ {{ $category->id }}]" value="{{ $fee->fee }}" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded focus:ring-indigo-500 focus:border-indigo-500 p-0.5 w-2/3" placeholder="enter fee" required> <span>€</span>
                            </div>
                        </span>
                        @endforeach
                    </dd>
                </div>
            @endforeach
            <div class="flex justify-end pt-4 mr-16">
                <x-success-button>Save all</x-success-button>
            </div>
        </form>
    </dl>
  </div>



  <div x-data="load()">
    <template x-for="fee in fees">
        <div>
            <button @click="expanded = ! expanded" class="rounded-lg bg-lime-300 w-full py-6 mb-2" x-text="fee.studyProgram">hello</button>
    
            <div x-show="expanded" x-collapse.duration.800ms class="w-full">
                <div>uygjkgufaucfuwucuwuefecgfuwueueueueueueueueueueueueueueueueueueueueueueueueueueueueueueueueueueueueueueueueugtuyfufv</div>
            </div>
        </div>
    </template>
</div>


@section('scripts')
<script>
    function load(){
        return { 
            expanded: false,
            fees: {{ Js::from($fees) }},
            init(){
                console.log(this.fees);
            },
        }
    }
</script>
@endsection
  
</x-layout>