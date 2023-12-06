<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <script src="https://cdn.tailwindcss.com?plugins=forms,typography,aspect-ratio,line-clamp"></script>
    <script src="//unpkg.com/alpinejs" defer></script>
    <title>Card Application</title>
</head>
<body>
<!-- This example requires Tailwind CSS v2.0+ -->
<div x-data="load()" x-cloak class="relative bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="flex justify-between items-center border-b-2 border-gray-100 py-6 md:justify-start md:space-x-10">
            <div class="flex justify-start lg:w-0 lg:flex-1">
                <a href="#">
                    <span class="sr-only">Workflow</span>
                    <img src="{{ asset('logo-beder.png') }}" class="h-8 w-auto sm:h-10" alt="logo">
                </a>
            </div>
            <div class="-mr-2 -my-2 md:hidden">
                <button type="button"
                        class="bg-white rounded-md p-2 inline-flex items-center justify-center text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-indigo-500"
                        aria-expanded="false">
                    <span class="sr-only">Open menu</span>
                    <!-- Heroicon name: outline/menu -->
                    <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                         stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
        </div>

        @if (true)
            <div class="bg-yellow-200 border border-yellow-500 p-4 rounded-md font-semibold text-yellow-800">
                The period for card applications has ended.
            </div>
        @endif

        @if (false)
            @if(session()->get('success'))
                {{ session()->forget('success') }}
                <div class="bg-green-200 border border-green-500 p-4 rounded-md font-semibold text-green-800">
                    The application for the student card was successfully completed!
                </div>
            @elseif (session()->get('warning'))
                {{ session()->forget('warning') }}
                <div class="bg-yellow-200 border border-yellow-500 p-4 rounded-md font-semibold text-yellow-800">
                    You have already applied for student card.
                </div>
            @endif
        

            @if (!$hasPermission)
                <div class="text-xl font-semibold my-10">
                    Apliko per kartë studenti
                </div>
                <div class="mt-10 sm:mt-0">
                    <div class="md:grid md:grid-cols-2 md:gap-6">
                        <div class="mt-5 md:mt-0 md:col-span-2">
                            <form action="{{ route('card.store', $student->number) }}" method="POST" class="shadow">
                                @csrf
                                <div class="shadow overflow-hidden sm:rounded-md">
                                    <div class="px-4 py-5 bg-white sm:p-6">
                                        <div class="grid grid-cols-6 gap-6 mb-6">
                                            <div class="col-span-6 sm:col-span-3">
                                                <label for="first_name" class="block text-sm font-medium text-gray-700">Emri</label>
                                                <input type="text" name="first_name" id="first_name"
                                                    value="{{ $student->first_name }}" autocomplete="given-name"
                                                    class="mt-1 focus:ring-indigo-500 focus:border-indigo-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                                                    @error('first_name')
                                                        <div class="alert alert-danger text-red-500 text-sm font-semibold">{{ $message }}</div>
                                                    @enderror
                                            </div>

                                            <div class="col-span-6 sm:col-span-3">
                                                <label for="last_name" class="block text-sm font-medium text-gray-700">Mbiemri</label>
                                                <input type="text" name="last_name" id="last_name"
                                                    value="{{ $student->last_name }}" autocomplete="family-name"
                                                    class="mt-1 focus:ring-indigo-500 focus:border-indigo-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                                                    @error('last_name')
                                                        <div class="alert alert-danger text-red-500 text-sm font-semibold">{{ $message }}</div>
                                                    @enderror
                                            </div>

                                            <div class="col-span-6">
                                                <label for="study_program" class="block text-sm font-medium text-gray-700">Programi Studimit</label>
                                                <select id="study_program" name="study_program" autocomplete="study_program"
                                                        class="mt-1 block w-full py-2 px-3 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                                    @foreach ($studyPrograms as $program)
                                                        <option value="{{ $program->id }}"
                                                                @if($program->id == $student->studyProgram->id) selected @endif>{{ $program->name }}</option>
                                                    @endforeach
                                                </select>
                                                @error('study_program')
                                                    <div class="alert alert-danger text-red-500 text-sm font-semibold">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        <h5 class="block text-base font-medium text-gray-700 mb-4">Adresa aktuale e banimit</h5>
                                        <div class="grid grid-cols-6 gap-6">
                                            <div class="col-span-6 sm:col-span-3">
                                                <label for="city" class="block text-sm font-medium text-gray-700">Qyteti</label>
                                                <select x-model="selectedCity" id="city" name="city" autocomplete="city"
                                                        class="mt-1 block w-full py-2 px-3 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                                    <option value="">Select</option>
                                                    <template x-for="d in data">
                                                        <option x-bind:value="d.bashkia" x-text="d.bashkia"></option>
                                                    </template>
                                                </select>
                                                @error('city')
                                                    <div class="alert alert-danger text-red-500 text-sm font-semibold">{{ $message }}</div>
                                                @enderror
                                            </div>
                                            <div class="col-span-6 sm:col-span-3">
                                                <label for="municipality_unit" class="block text-sm font-medium text-gray-700">Njesia Bashkiake</label>
                                                <select x-model="selectedUnit" id="municipality_unit" name="municipality_unit" autocomplete="municipality_unit"
                                                        class="mt-1 block w-full py-2 px-3 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                                    <template x-if="selectedCity != null">
                                                        <option value="">Select</option>
                                                    </template>
                                                    <template x-if="selectedCity === null">
                                                        <option value="">Please select your city</option>
                                                    </template>
                                                    <template x-for="unit in availableUnits">
                                                        <option x-bind:value="unit" x-text="unit"></option>
                                                    </template>
                                                </select>
                                                @error('municipality_unit')
                                                    <div class="alert alert-danger text-red-500 text-sm font-semibold">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="col-span-6">
                                                <label for="street" class="block text-sm font-medium text-gray-700">Rruga</label>
                                                <input type="text" name="street" id="street" autocomplete="street" placeholder="Naim Frasheri Nr.2" value="{{ old('street') }}"
                                                    class="mt-1 focus:ring-indigo-500 focus:border-indigo-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                                                    @error('street')
                                                        <div class="alert alert-danger text-red-500 text-sm font-semibold">{{ $message }}</div>
                                                    @enderror
                                            </div>
                                        </div>
                                    </div>
                                    <div class="px-4 py-3 bg-gray-50 text-right sm:px-6 w-full pb-8">
                                        <button type="submit"
                                                class="inline-flex w-full justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                            Apliko
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            @endif
        @endif
    </div>
    <script>
        function load(){
                return {
                    // init(){
                    //     if(this.selectedCity === null) this.selectedCity = this.data[0].bashkia
                    // },
                    selectedCity: null,
                    selectedUnit: null,
                    get availableUnits(){
                        // console.log(this.data.filter(b => b.bashkia === this.selectedCity))
                        const a = this.data.find(b => b.bashkia === this.selectedCity)
                        return  a ? a.njesia.sort((a, b) => a.localeCompare(b)) : []
                    },
                    data: [
                    {
                    "bashkia": "Tiranë",
                    "njesia": [
                        "Shengjergj",
                        "Krrabë",
                        "Zall Bastar",
                        "Baldushk",
                        "Pezë",
                        "Bërzhitë",
                        "Petrelë",
                        "Ndroq",
                        "Vaqarr",
                        "Zall Herr",
                        "Farkë",
                        "Dajt",
                        "Njësia Bashkiake Nr. 10",
                        "Kashar",
                        "Njësia Bashkiake Nr. 8",
                        "Njësia Bashkiake Nr. 3",
                        "Njësia Bashkiake Nr. 1",
                        "Njësia Bashkiake Nr. 11",
                        "Njësia Bashkiake Nr. 9",
                        "Njësia Bashkiake Nr. 4",
                        "Njësia Bashkiake Nr. 6",
                        "Njësia Bashkiake Nr. 7",
                        "Njësia Bashkiake Nr. 2",
                        "Njësia Bashkiake Nr. 5"
                        ]
                    },
                    {
                    "bashkia": "Belsh",
                    "njesia": [
                        "Rrase",
                        "Fierze",
                        "Grekan",
                        "Kajan",
                        "Belsh"
                        ]
                    },
                    {
                    "bashkia": "Berat",
                    "njesia": [
                        "Roshnik",
                        "Sinje",
                        "Velabisht",
                        "Otllak",
                        "Berat"
                        ]
                    },
                    {
                    "bashkia": "Bulqizë",
                    "njesia": [
                        "Trebisht",
                        "Martanesh",
                        "Ostren",
                        "Fushë Bulqizë",
                        "Zerqan",
                        "Gjoricë",
                        "Shupenzë",
                        "Bulqizë"
                        ]
                    },
                    {
                    "bashkia": "Cërrik",
                    "njesia": [
                        "Klos",
                        "Shalës",
                        "Mollas",
                        "Gostime",
                        "Cërrik"
                        ]
                    },
                    {
                    "bashkia": "Delvinë",
                    "njesia": [
                        "Vergo",
                        "Delvinë"
                        ]
                    },
                    {
                    "bashkia": "Devoll",
                    "njesia": [
                        "Progër",
                        "Hoçisht",
                        "Qendër - Bilisht",
                        "Miras",
                        "Bilisht"
                        ]
                    },
                    {
                    "bashkia": "Dibër",
                    "njesia": [
                        "Zall Reç",
                        "Zall Dardhë",
                        "Lurë",
                        "Selishtë",
                        "Kala e Dodës",
                        "Luzni",
                        "Sllove",
                        "Fushë Muhur",
                        "Arras",
                        "Fushë Cidhen",
                        "Melan",
                        "Kastriot",
                        "Tomin",
                        "Maqellare",
                        "Peshkopi"
                        ]
                    },
                    {
                    "bashkia": "Divjake",
                    "njesia": [
                        "Grabian",
                        "Remas",
                        "Gradisht",
                        "Divjakë",
                        "Tërbuf"
                        ]
                    },
                    {
                    "bashkia": "Dropull",
                    "njesia": [
                        "Pogon",
                        "Dropull posht.",
                        "Dropull sip."
                        ]
                    },
                    {
                    "bashkia": "Durrës",
                    "njesia": [
                        "Ishem",
                        "Manëz",
                        "Katund I ri",
                        "Sukth",
                        "Rashbull",
                        "Durrës"
                        ]
                    },
                    {
                    "bashkia": "Elbasan",
                    "njesia": [
                        "Zavalin",
                        "Gracen",
                        "Funarë",
                        "Tregan",
                        "Gjinar",
                        "Labinot mal",
                        "Labinot fushë",
                        "Gjergjan",
                        "Paper",
                        "Shirgjan",
                        "Shushice",
                        "Bradashesh",
                        "Elbasan"
                        ]
                    },
                    {
                    "bashkia": "Fier",
                    "njesia": [
                        "Topojë",
                        "Frakull",
                        "Mbrostar",
                        "Libofshë",
                        "Portëz",
                        "Qendër - FIER",
                        "Dermenas",
                        "Cakran",
                        "Levan",
                        "Fier"
                        ]
                    },
                    {
                    "bashkia": "Finiq",
                    "njesia": [
                        "Aliko",
                        "Finiq",
                        "Dhivër (1)",
                        "Mesopotam",
                        "Livadhja"
                        ]
                    },
                    {
                    "bashkia": "Fushë - Arrëz",
                    "njesia": [
                        "Blerim",
                        "Iballë",
                        "Fierzë",
                        "Qafe-Mal",
                        "Fushë Arrëz"
                        ]
                    },
                    {
                    "bashkia": "Gjirokastër",
                    "njesia": [
                        "Odrie",
                        "Antigone",
                        "Picar",
                        "Lazarat",
                        "Cepo",
                        "Lunxheri",
                        "Gjirokastër"
                        ]
                    },
                    {
                    "bashkia": "Gramsh",
                    "njesia": [
                        "Lenie",
                        "Kushove",
                        "Sult",
                        "Porocan",
                        "Skenderbegas",
                        "Tunje",
                        "Kukur",
                        "Kodovjat",
                        "Pishaj",
                        "Gramsh"
                        ]
                    },
                    {
                    "bashkia": "Has",
                    "njesia": [
                        "Gjinaj",
                        "Fajzë",
                        "Golaj",
                        "Krumë"
                        ]
                    },
                    {
                    "bashkia": "Himarë",
                    "njesia": [
                        "Hore Vranisht",
                        "Lukovë",
                        "Himarë"
                        ]
                    },
                    {
                    "bashkia": "Kamëz",
                    "njesia": [
                        "Paskuqan",
                        "Kamëz"
                        ]
                    },
                    {
                    "bashkia": "Kavajë",
                    "njesia": [
                        "Helmes",
                        "Luz i vogël",
                        "Synej",
                        "Golem",
                        "Kavajë"
                        ]
                    },
                    {
                    "bashkia": "Kelcyre",
                    "njesia": [
                        "Ballaban",
                        "Dishnicë",
                        "Suke",
                        "Këlcyre"
                        ]
                    },
                    {
                    "bashkia": "Klos",
                    "njesia": [
                        "Xibër",
                        "Suç",
                        "Gurre",
                        "Klos"
                        ]
                    },
                    {
                    "bashkia": "Kolonjë",
                    "njesia": [
                        "Qender Lekovik",
                        "Novosele",
                        "Çlirim",
                        "Barmash",
                        "Leskovik",
                        "Mollas",
                        "Qendër - Ersekë",
                        "Ersekë"
                        ]
                    },
                    {
                    "bashkia": "Konispol",
                    "njesia": [
                        "Markat",
                        "Konispol",
                        "Xarrë"
                        ]
                    },
                    {
                    "bashkia": "Korçë",
                    "njesia": [
                        "Lekas",
                        "Vithkuq",
                        "Voskopojë",
                        "Voskop",
                        "Mollaj",
                        "Drenovë",
                        "Qendër - KORÇE",
                        "Korçë"
                        ]
                    },
                    {
                    "bashkia": "Krujë",
                    "njesia": [
                        "Cudhi",
                        "Bubq",
                        "Nikel",
                        "Kodër Thumanë",
                        "Kruje",
                        "Fushe Kruje"
                        ]
                    },
                    {
                    "bashkia": "Kuçovë",
                    "njesia": [
                        "Lumas",
                        "Kozare",
                        "Perondi",
                        "Kuçovë"
                        ]
                    },
                    {
                    "bashkia": "Kukës",
                    "njesia": [
                        "Arren",
                        "Kalis",
                        "Kolsh",
                        "Bushtricë",
                        "Gryke-Caje",
                        "Surroj",
                        "Ujmisht",
                        "Topojan",
                        "Zapod",
                        "Tërthore",
                        "Malzi",
                        "Shtiqen",
                        "Shishtavec",
                        "Bicaj",
                        "Kukës"
                        ]
                    },
                    {
                    "bashkia": "Kurbin",
                    "njesia": [
                        "Fushë Kuqe",
                        "Milot",
                        "Mamurras",
                        "Laç"
                        ]
                    },
                    {
                    "bashkia": "Lezhë",
                    "njesia": [
                        "Ungrej",
                        "Blinisht",
                        "Kolsh",
                        "Kallmet",
                        "Dajç",
                        "Zejmen",
                        "Balldre",
                        "Shëngjin",
                        "Shënkoll",
                        "Lezhë"
                        ]
                    },
                    {
                    "bashkia": "Libohove",
                    "njesia": [
                        "Zagoria",
                        "Qender Libohove",
                        "Libohovë"
                        ]
                    },
                    {
                    "bashkia": "Librazhd",
                    "njesia": [
                        "Stebleve",
                        "Lunik",
                        "Orenje",
                        "Polis",
                        "Hotolisht",
                        "Qendër - LIBRAZHD",
                        "Librazhd"
                        ]
                    },
                    {
                    "bashkia": "Lushnje",
                    "njesia": [
                        "Hysgjokaj",
                        "Ballagat",
                        "Karbunarë",
                        "Allkaj",
                        "Bubullimë",
                        "Golem",
                        "Kolonjë",
                        "Fier Shegan",
                        "Krutje",
                        "Dushk",
                        "Lushnjë"
                        ]
                    },
                    {
                    "bashkia": "Malësi e Madhe",
                    "njesia": [
                        "Shkrel",
                        "Kelmend",
                        "Qendër - MALESI E MADHE",
                        "Koplik",
                        "Kastrat",
                        "Gruemirë"
                        ]   
                    },
                    {
                    "bashkia": "Maliq",
                    "njesia": [
                        "Moglice",
                        "Gore",
                        "Maliq",
                        "Pirg",
                        "Vreshtas",
                        "Libonik",
                        "Pojan"
                        ]
                    },
                    {
                    "bashkia": "Mallakaster",
                    "njesia": [
                        "Ngracan",
                        "Selite",
                        "Greshicë",
                        "Kute",
                        "Aranitas",
                        "Hekal",
                        "Fratar",
                        "Qender - MALLAKASTER",
                        "Ballsh"
                        ]
                    },
                    {
                    "bashkia": "Mat",
                    "njesia": [
                        "Derjan",
                        "Macukull",
                        "Ulëz",
                        "Baz",
                        "Rukaj",
                        "Lis",
                        "Komsi",
                        "Burrel"
                        ]
                    },
                    {
                    "bashkia": "Memaliaj",
                    "njesia": [
                        "Buz",
                        "Qesarat",
                        "F. Memaliaj",
                        "Luftinjë",
                        "Krahës",
                        "Memaliaj"
                        ]
                    },
                    {
                    "bashkia": "Mirditë",
                    "njesia": [
                        "Selite",
                        "Kaçinar",
                        "Orosh",
                        "Kthellë",
                        "Fan",
                        "Rubik",
                        "Rrëshen"
                        ]
                    },
                    {
                    "bashkia": "Patos",
                    "njesia": [
                        "Ruzhdie",
                        "Zharrëz",
                        "Patos"
                        ]
                    },
                    {
                    "bashkia": "Peqin",
                    "njesia": [
                        "Karine",
                        "Përparim",
                        "Shezë",
                        "Gjocaj",
                        "Pajove",
                        "Peqin"
                        ]
                    },
                    {
                    "bashkia": "Përmet",
                    "njesia": [
                        "Frasher",
                        "Çarçove",
                        "Petran",
                        "Qendër - PERMET",
                        "Përmet"
                        ]
                    },
                    {
                    "bashkia": "Pogradec",
                    "njesia": [
                        "Velcan",
                        "Trebinje",
                        "Dardhas",
                        "Proptisht",
                        "Udenisht",
                        "Cerravë",
                        "Bucimas",
                        "Pogradec"
                        ]
                    },
                    {
                    "bashkia": "Poliçan",
                    "njesia": [
                        "Terpan",
                        "Vertop",
                        "Poliçan"
                        ]
                    },
                    {
                    "bashkia": "Prrenjas",
                    "njesia": [
                        "Stravaj",
                        "Prrenjas",
                        "Qukës",
                        "Rajce"
                        ]
                    },
                    {
                    "bashkia": "Pukë",
                    "njesia": [
                        "Rrape",
                        "Qelez",
                        "Qerret",
                        "Gjegjan",
                        "Pukë"
                        ]
                    },
                    {
                    "bashkia": "Pustec",
                    "njesia": [
                        "Pustec"
                        ]
                    },
                    {
                    "bashkia": "Roskovec",
                    "njesia": [
                        "Kurjan",
                        "Kuman",
                        "Roskovec",
                        "Strum"
                        ]
                    },
                    {
                    "bashkia": "Rrogozhinë",
                    "njesia": [
                        "Sinaballaj",
                        "Gose",
                        "Kryevidh",
                        "Lekaj",
                        "Rrogozhinë"
                        ]
                    },
                    {
                    "bashkia": "Sarandë",
                    "njesia": [
                        "Ksamil",
                        "Sarandë"
                        ]
                    },
                    {
                    "bashkia": "Selenicë",
                    "njesia": [
                        "Sevaster",
                        "Brataj",
                        "Kotë",
                        "Armen",
                        "Vllahinë",
                        "Selenicë"
                        ]
                    },
                    {
                    "bashkia": "Shijak",
                    "njesia": [
                        "Gjepalaj",
                        "Maminas",
                        "Shijak",
                        "Xhafzotaj"
                        ]
                    },
                    {
                    "bashkia": "Shkodër",
                    "njesia": [
                        "Shosh",
                        "Pult",
                        "Shalë",
                        "Ana Malit",
                        "Dajç",
                        "Velipojë",
                        "Berdicë",
                        "Postribë",
                        "Gur i zi",
                        "Rrethinat",
                        "Shkodër"
                        ]
                    },
                    {
                    "bashkia": "Skrapar",
                    "njesia": [
                        "Leshnje",
                        "Zhepe",
                        "Cepan",
                        "Potom",
                        "Gjerbes",
                        "Vendreshe",
                        "Bogovë",
                        "Qendër - SKRAPAR",
                        "Çorovodë"
                        ]
                    },
                    {
                    "bashkia": "Tepelenë",
                    "njesia": [
                        "Lopes",
                        "Kurvelesh",
                        "Qendër - TEPELENE",
                        "Tepelenë"
                        ]
                    },
                    {
                    "bashkia": "Tropojë",
                    "njesia": [
                        "Lekbibaj",
                        "Bytyc",
                        "Llugaj",
                        "Fierzë",
                        "Bujan",
                        "Margegaj",
                        "Tropojë",
                        "B. Curri"
                        ]
                    },
                    {
                    "bashkia": "Ura Vajgurore",
                    "njesia": [
                        "Cukalat",
                        "Poshnje",
                        "Ura Vajgurore",
                        "Kutalli"
                        ]
                    },
                    {
                    "bashkia": "Vau i Dejës",
                    "njesia": [
                        "Shllak",
                        "Temal",
                        "Vig-Mnele",
                        "Hajmel",
                        "Vau Dejes",
                        "Bushat"
                        ]
                    },
                    {
                    "bashkia": "Vlorë",
                    "njesia": [
                        "Shushicë",
                        "Orikum",
                        "Novoselë",
                        "Qendër - VLORE",
                        "Vlorë"
                        ]
                    },
                    {
                    "bashkia": "Vorë",
                    "njesia": [
                        "Prezë",
                        "Bërxull",
                        "Vorë"
                        ]
                    }]
                }
            }
    </script>
</div>
</body>

</html>
