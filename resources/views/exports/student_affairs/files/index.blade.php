<x-layout>
    <div x-data="fileHandler()">
        <table>
            <thead>
                <tr>
                    <th>File Name</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($files as $file)
                    <tr id="file-row-{{ basename($file) }}">
                        <td>{{ basename($file) }}</td>
                        <td>
                            <a href="{{ route('files.download', ['filename' => basename($file)]) }}">Download</a>
                            <button @click="confirmDelete('{{ basename($file) }}')">Delete</button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    
    <script>
        function fileHandler() {
            return {
                confirmDelete(filename) {
                    Swal.fire({
                        title: 'Are you sure?',
                        text: "You won't be able to revert this!",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonText: 'Yes, delete it!',
                        cancelButtonText: 'Cancel'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            this.deleteFile(filename);
                        }
                    });
                },
    
                deleteFile(filename) {
                    axios.delete("{{ route('files.delete', '') }}/" + filename, {
                        _token: "{{ csrf_token() }}",
                    })
                    .then((response) => {
                        if (response.data.message === 'File deleted successfully.') {
                            // Remove the row from the table
                            document.getElementById('file-row-' + filename).remove();
    
                            // Show success message
                            Swal.fire('Deleted!', 'Your file has been deleted.', 'success');
                        } else {
                            Swal.fire('Error', 'File could not be deleted.', 'error');
                        }
                    })
                    .catch((e) => {
                        Swal.fire('Error', e.getMessage());
                    });
                }
            };
        }
    </script>
</x-layout>
    