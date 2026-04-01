<x-layout>
<div x-data="main()" x-init="init()">
    <div class="sm:flex sm:items-center">
      <div class="sm:flex-auto">
        <h1 class="text-xl font-semibold text-gray-900">Students ({{ $students->count() }})</h1>
        <p class="text-sm text-gray-700">Your students list.</p>
      </div>
      <div class="sm:mt-0 sm:ml-16 sm:flex-none">
        <div class="flex-none sm:flex items-center gap-2">
            @if (count($programOptions) > 1)
            <div class="flex-none sm:w-64 ...">
                <select id="program" name="program" x-model="program" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                    <option value="">Filter by program (All)</option>
                    @foreach($programOptions as $program)
                        <option value="{{ $program->id }}">{{ $program->name }}</option>
                    @endforeach
                </select>
            </div>
            @endif
            @if (count($yearOptions) > 1)
            <div class="flex-initial sm:w-22 ...">
                <select id="year" name="year" x-model="year" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                    <option value="">Filter by year (All)</option>
                    @foreach(collect($yearOptions)->sortDesc() as $year)
                        <option value="{{ $year }}">{{ $year }}</option>
                    @endforeach
                </select>
            </div>
            @endif
            <button type="button" @click="copyStudentEmails()" class="mt-1 sm:mt-0 inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="-ml-1 mr-2 h-5 w-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25ZM6.75 12h.008v.008H6.75V12Zm0 3h.008v.008H6.75V15Zm0 3h.008v.008H6.75V18Z" />
                </svg>
                Copy emails
            </button>
        </div>
      </div>
    </div>
    <div class="mt-2 flex flex-col">
      <div class="-my-2 -mx-4 overflow-x-auto sm:-mx-6 lg:-mx-8">
        <div class="inline-block min-w-full py-2 align-middle md:px-6 lg:px-8">
          <div class="overflow-hidden shadow ring-1 ring-black ring-opacity-5 md:rounded-lg">
            <table class="min-w-full divide-y divide-gray-300">
              <thead class="bg-gray-50">
                <tr>
                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">No.</th>
                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Student ID</th>
                    <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-6">Name</th>
                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Program</th>
                    {{-- <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Status</th> --}}
                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Year</th>
                    <th scope="col" class="relative py-3.5 pl-3 pr-4 sm:pr-6">
                        <span class="sr-only"></span>
                    </th>
                </tr>
              </thead>
              <tbody id="student-table-body" class="divide-y divide-gray-200 bg-white">
                @include('personnel.advisor.student.partials.student_list')
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
    @if ($students->isEmpty())
    <div class="flex items-center p-4 my-4 text-sm text-yellow-800 border border-yellow-300 rounded-lg bg-yellow-50 _dark:bg-gray-800 _dark:text-yellow-300 _dark:border-yellow-800" role="alert">
        <svg class="flex-shrink-0 inline w-4 h-4 me-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
          <path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5ZM9.5 4a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3ZM12 15H8a1 1 0 0 1 0-2h1v-3H8a1 1 0 0 1 0-2h2a1 1 0 0 1 1 1v4h1a1 1 0 0 1 0 2Z"/>
        </svg>
        <span class="sr-only">Info</span>
        <div>
          <span class="font-medium">Warning alert!</span> No students found.
        </div>
    </div>
    @endif
</div>
  

@section('scripts')
    <script>
        function main(){
            return {
                program: '',
                year: '',
                students: {{ Js::from($students) }},
                fetchStudents() {
                    const params = new URLSearchParams();
                    if (this.program) params.append('program', this.program);
                    if (this.year) params.append('year', this.year);
                    
                    fetch(`/advisor/students?${params.toString()}`)
                        .then(response => response.text())
                        .then(html => {
                            // Parse the HTML to extract only the table body
                            const parser = new DOMParser();
                            const doc = parser.parseFromString(html, 'text/html');
                            const newTableBody = doc.querySelector('#student-table-body');

                            // Update only the table body element
                            const tableBody = document.querySelector('#student-table-body');
                            if (tableBody && newTableBody) {
                                tableBody.innerHTML = newTableBody.innerHTML;
                            } else {
                                console.error('Table body element not found.');
                            }
                        })
                        .catch(error => {
                            console.error('Error fetching students:', error);
                        });
                },
                copyStudentEmails() {
                    const emailElements = document.querySelectorAll('#student-table-body .student-email');
                    const emails = Array.from(emailElements).map(el => el.innerText).join(', ');

                    // Create a temporary textarea element
                    const textarea = document.createElement('textarea');
                    textarea.value = emails;
                    document.body.appendChild(textarea);

                    // Select the text in the textarea
                    textarea.select();
                    document.execCommand('copy');

                    // Remove the temporary textarea
                    document.body.removeChild(textarea);

                    // Provide some visual feedback
                    Swal.fire({
                        title: "Emails copied successfully",
                        text: "You can now paste them in your email inbox and send an email to all students of this course.",
                        icon: "success"
                    });
                },
                init() {
                    this.$watch('program', () => this.fetchStudents());
                    this.$watch('year', () => this.fetchStudents());
                }
            };
        }
    </script>
@endsection
</x-layout>