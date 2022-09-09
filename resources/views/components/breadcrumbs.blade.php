<nav class="bg-gray-50 px-5 py-1.5 w-full border-b border-gray-200">
    <div class="flex justify-between items-center mx-2.5">
        <div class="">
            @if(isset($title))
                <h2 class="text-lg font-medium">{{ $title }}</h2>
            @endif

            @if(isset($action))
                {{ $action }}
            @endif
        </div>
        <ol class="list-reset flex items-center">
            <li>
                <a href="#" class="text-gray-700 hover:text-gray-900">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="gray">
                        <path
                            d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/>
                    </svg>
                </a>
            </li>
            @if( isset($breadcrumbs) )
                @foreach( $breadcrumbs as $breadcrumb )
                <li><span class="text-gray-500 mx-2">/</span></li>
                <li><a href="{{ $breadcrumb['key'] }}" class="text-gray-500 hover:text-gray-900">{{ $breadcrumb['label'] }}</a></li>
                @endforeach
            @endif
            <li><span class="text-gray-500 mx-2">/</span></li>
            <li class="text-gray-500">{{ $title }}</li>
        </ol>
    </div>
</nav>
