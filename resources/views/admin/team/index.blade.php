@extends('admin.layouts.layout')
@section('head')
    <link href="{{ asset('assets/admin/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this page -->
    <link href="{{ asset('assets/admin/vendor/datatables/dataTables.bootstrap4.min.css') }}" rel="stylesheet">
@endsection
@section('content')
    <!-- DataTales Example -->
    <div class="card shadow mb-4">
        {{-- <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Services</h6>
        </div> --}}
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">Team</h6>
            <a href="{{ route('contents.create', ['type' => \App\Enums\TypeEnum::TEAM->value]) }}"
                class="btn btn-success btn-sm">
                <i class="fas fa-plus"></i> Add New Person
            </a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Specialization</th>
                            <th>Description</th>
                            <th>Index</th>
                            <th>Image</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($team as $item)
                            <tr>
                                <td>{{ $item->id }}</td>
                                <td>{{ $item->title }}</td>
                                <td>{{ $item->sub_title }}</td>
                                <td>{{ $item->description }}</td>
                                <td>{{ $item->index }}</td>
                                {{-- <td>{{ $service->image_path }}</td> --}}
                                <td>
                                    <img src="{{ asset('storage/' . $item->image_path) }}" alt="Person Image"
                                        class="img-thumbnail" style="border-radius:50px; max-width: 60px;">
                                </td>

                                <td>
                                    {{-- {{ route('service.edit', $service->id) }} --}}
                                    <a href="{{ route('contents.edit', $item->id) }}" class="btn btn-primary btn-sm">
                                        <i class="fas fa-edit"></i> Update
                                    </a>
                                    {{-- {{ route('service.destroy', $service->id) }} --}}
                                    <form action="{{ route('contents.destroy', $item->id) }}" method="POST"
                                        style="display: inline-block;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm"
                                            onclick="return confirm('Are you sure you want to delete this person?')">
                                            <i class="fas fa-trash-alt"></i> Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="pagination-links">
                    {{ $team->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection
@section('scripts')
    <!-- Page level plugins -->
    <script src="{{ asset('assets/admin/vendor/datatables/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('assets/admin/vendor/datatables/dataTables.bootstrap4.min.js') }}"></script>

    <!-- Page level custom scripts -->
    <script src="{{ asset('assets/admin/js/demo/datatables-demo.js') }}"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const table = document.querySelector("#dataTable");

            table.addEventListener("click", function(e) {
                if (e.target.closest(".edit-btn")) {
                    const row = e.target.closest("tr");
                    toggleEdit(row, true);
                }

                if (e.target.closest(".save-btn")) {
                    const row = e.target.closest("tr");
                    saveRow(row);
                }
            });

            function toggleEdit(row, editable) {
                const editButton = row.querySelector(".edit-btn");
                const saveButton = row.querySelector(".save-btn");
                const editableCells = row.querySelectorAll(".editable");

                if (editable) {
                    editableCells.forEach(cell => {
                        const value = cell.textContent.trim();
                        cell.innerHTML = `<input type="text" class="form-control" value="${value}">`;
                    });
                    editButton.style.display = "none";
                    saveButton.style.display = "inline-block";
                } else {
                    editableCells.forEach(cell => {
                        const input = cell.querySelector("input");
                        cell.textContent = input.value.trim();
                    });
                    editButton.style.display = "inline-block";
                    saveButton.style.display = "none";
                }
            }

            async function saveRow(row) {
                const id = row.dataset.id;
                const editButton = row.querySelector(".edit-btn");
                const saveButton = row.querySelector(".save-btn");
                const editableCells = row.querySelectorAll(".editable");

                // Prepare the data to send
                const data = {};
                editableCells.forEach(cell => {
                    const field = cell.dataset.field;
                    const input = cell.querySelector("input");
                    data[field] = input.value.trim();
                });

                try {
                    // Send the updated data to the server
                    const response = await fetch(`/team/${id}`, {
                        method: "PUT",
                        headers: {
                            "Content-Type": "application/json",
                            "X-CSRF-TOKEN": "{{ csrf_token() }}"
                        },
                        body: JSON.stringify(data)
                    });

                    if (response.ok) {
                        toggleEdit(row, false);
                    } else {
                        alert("Failed to save changes. Please try again.");
                    }
                } catch (error) {
                    console.error("Error saving row:", error);
                    alert("An error occurred. Please try again.");
                }
            }
        });
    </script>
@endsection
