<x-layout>
    <div>
        <h3 class="text-base font-semibold leading-6 text-gray-900">{{ app('currentAcademicYear')->name }}</h3>
        <dl class="mt-2 grid grid-cols-1 gap-5 sm:grid-cols-3">
          <div class="overflow-hidden rounded-lg bg-white px-4 py-5 shadow sm:p-6">
            <dt class="truncate text-sm font-medium text-gray-500">Amount to be paid</dt>
            <dd class="mt-1 text-3xl font-semibold tracking-tight text-gray-900">{{ number_format($student->amount_to_be_paid * 100, 0) }} Lek</dd>
          </div>
          <div class="overflow-hidden rounded-lg bg-white px-4 py-5 shadow sm:p-6">
            <dt class="truncate text-sm font-medium text-gray-500">Scholarship</dt>
            <dd class="mt-1 text-3xl font-semibold tracking-tight text-gray-900">{{ $student->scholarship_percent }} %</dd>
          </div>
          <div class="overflow-hidden rounded-lg bg-white px-4 py-5 shadow sm:p-6">
            <dt class="truncate text-sm font-medium text-gray-500">Official program fee</dt>
            <dd class="mt-1 text-3xl font-semibold tracking-tight text-gray-900">{{ number_format($student->actual_fee * 100, 0) }} Lek</dd>
          </div>
        </dl>
    </div>


    <div class="mx-auto max-w-2xl lg:mx-0 lg:max-w-none">
        <ul role="list" class="mt-6 grid grid-cols-1 gap-x-5 gap-y-5 lg:grid-cols-2">
            <li class="overflow-hidden bg-white rounded-xl shadow border border-gray-200">
                <div class="flex items-center gap-x-4 border-b border-gray-900/5 bg-gray-50 py-6 pl-3">
                    <img src="{{ asset('Intesa_Sanpaolo_Logo.png') }}" alt="Intesa Sanpaolo Logo" class="w-[277px] p-3">
                </div>
                <dl class="-my-3 divide-y divide-gray-100 px-6 py-4 text-sm leading-6">
                    <div class="flex justify-between gap-x-4 py-3">
                        <dt class="text-gray-500">Llogaria</dt>
                        <dd class="flex items-start gap-x-2">
                            <div class="font-medium text-gray-900">Fondacioni HAFIZ ALI KORCA</div>
                        </dd>
                    </div>
                    <div class="flex justify-between gap-x-4 py-3">
                        <dt class="text-gray-500">Nr. Llogarie ne Lek</dt>
                        <dd class="flex items-start gap-x-2">
                            <div class="font-medium text-gray-900">10783031801</div>
                        </dd>
                    </div>
                    <div class="flex justify-between gap-x-4 py-3">
                        <dt class="text-gray-500">Nr. Llogarie ne Euro</dt>
                        <dd class="flex items-start gap-x-2">
                            <div class="font-medium text-gray-900">10783031803</div>
                        </dd>
                    </div>
                    <div class="flex justify-between gap-x-4 py-3">
                        <dt class="text-gray-500">Location</dt>
                        <dd class="text-gray-700">
                            <a href="https://www.intesasanpaolobank.al/retail/branch-locator.html" target="blank" class="text-blue-500 hover:underline">Contacts and Branches</a>
                        </dd>
                    </div>
                </dl>
            </li>
            <li class="overflow-hidden bg-white rounded-xl shadow border border-gray-200">
                <div class="flex items-center gap-x-4 border-b border-gray-900/5 bg-gray-50 p-6">
                    <img src="{{ asset('Credins-Bank-Logo.png') }}" class="w-56" alt="credins logo">
                </div>
                <dl class="-my-3 divide-y divide-gray-100 px-6 py-4 text-sm leading-6">
                    <div class="flex justify-between gap-x-4 py-3">
                        <dt class="text-gray-500">Llogaria</dt>
                        <dd class="flex items-start gap-x-2">
                            <div class="font-medium text-gray-900">Fondacioni HAFIZ ALI KORCA</div>
                        </dd>
                    </div>
                    <div class="flex justify-between gap-x-4 py-3">
                        <dt class="text-gray-500">Nr. Llogarie ne Lek</dt>
                        <dd class="flex items-start gap-x-2">
                            <div class="font-medium text-gray-900">00001680159</div>
                        </dd>
                    </div>
                    <div class="flex justify-between gap-x-4 py-3">
                        <dt class="text-gray-500">Nr. Llogarie ne Euro</dt>
                        <dd class="flex items-start gap-x-2">
                            <div class="font-medium text-gray-900">00001680166</div>
                        </dd>
                    </div>
                    <div class="flex justify-between gap-x-4 py-3">
                        <dt class="text-gray-500">Location</dt>
                        <dd class="text-gray-700">
                            <a href="https://bankacredins.com/en/contact-and-branches/map-of-branches/" target="blank" class="text-blue-500 hover:underline">Contacts and Branches</a>
                        </dd>
                    </div>
                </dl>
            </li>
        </ul>
    </div>
</x-layout>