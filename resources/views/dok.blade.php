<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Data Show-er Thing</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/dok.css') }}">

</head>
<body>


<!-- Table -->
<center>
<table border="1">
    @if(session('level') == 2 || session('level') == 3)
    <thead class="table-secondary">
        <tr>
            <th>No.</th>
            <th>Medicine</th>
            <th>Patient</th>
            <th>Caretaker</th>
            <th>Type</th>
            <th>Patient's Rating</th>
            <th>Amount</th>
            <th>Action</th>
        </tr>
    </thead>
    @endif

    <tbody>
        @foreach($joined as $value)
        <tr>
            <td>{{ $value->id }}</td>
            <td>{{ $value->nama }}</td>
            <td>{{ $value->MC ?? 'None' }}</td>
            <td>{{ $value->ML ?? 'None' }}</td>
            <td>{{ $value->Website ?? 'None' }}</td>
            <td>{{ $value->personal_rating ?? 'None' }}</td>
            <td>{{ $value->Safeness ?? 'None' }}</td>
            <td>
                <button class="btn btn-info viewBtn" data-item='@json($value)'>View</button>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
</center>

<center class="mt-4">
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
        Add Data
    </button>
</center>



<!-- View Modal -->
<div class="modal fade" id="viewModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content bg-dark">
            <div class="modal-header">
                <h5 class="modal-title">Details</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p><strong>Name:</strong> <span id="viewName"></span></p>
                <p><strong>Medicine:</strong> <span id="viewMedicine"></span></p>
                <p><strong>Patient:</strong> <span id="viewPatient"></span></p>
                <p><strong>Caretaker:</strong> <span id="viewCaretaker"></span></p>
                <p><strong>Type:</strong> <span id="viewType"></span></p>
                <p><strong>Rating:</strong> <span id="viewRating"></span></p>
                <p><strong>Amount:</strong> <span id="viewAmount"></span></p>
            </div>
            <div class="modal-footer">
                <button class="btn btn-warning" id="openEditBtn">Edit</button>
                @if(session('level') == 3)
                <a id="deleteLink" class="btn btn-danger" onclick="return confirm('Delete this?')">Delete</a>
                @endif
                <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content bg-dark">
            <form id="editForm" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Edit Data</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <label>Name</label>
                    <input id="editName" name="nama" class="form-control">

                    <label class="mt-2">Patient</label>
                    <input id="editPatient" name="MC" class="form-control">

                    <label class="mt-2">Caretaker</label>
                    <input id="editCaretaker" name="ML" class="form-control">

                    <label class="mt-2">Type</label>
                    <input id="editType" name="Website" class="form-control">

                    <label class="mt-2">Rating</label>
                    <input id="editRating" name="personal_rating" class="form-control">

                    <label class="mt-2">Amount</label>
                    <input id="editAmount" name="Safeness" class="form-control">
                </div>
                <div class="modal-footer">
                    <button class="btn btn-success">Save</button>
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- Add Modal -->
 <div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content bg-dark text-light">

            <form action="/simpan" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="modal-header">
                    <h5 class="modal-title">Add Data</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <table class="table text-light">
                        <tr>
                            <th>Title:</th>
                            <td><input type="text" name="Title" class="form-control" required></td>
                        </tr>

                        <tr>
                            <th>Name:</th>
                            <td><input type="text" name="nama" class="form-control" required></td>
                        </tr>

                        <tr>
                            <th>Patient (MC):</th>
                            <td><input type="text" name="MC" class="form-control"></td>
                        </tr>

                        <tr>
                            <th>Caretaker (ML):</th>
                            <td><input type="text" name="ML" class="form-control"></td>
                        </tr>

                        <tr>
                            <th>Type (Website):</th>
                            <td><input type="text" name="Website" class="form-control"></td>
                        </tr>

                        <tr>
                            <th>Rating:</th>
                            <td><input type="number" name="personal_rating" class="form-control" min="0" max="100"></td>
                        </tr>

                        <tr>
                            <th>Amount (Safeness):</th>
                            <td><input type="number" name="Safeness" class="form-control" min="0" max="100"></td>
                        </tr>

                        <tr>
                            <th>Photo:</th>
                            <td><input type="file" name="foto" class="form-control"></td>
                        </tr>
                    </table>

                </div>

                <div class="modal-footer">
                    <button class="btn btn-success" type="submit">Save</button>
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                </div>

            </form>

        </div>
    </div>
</div>


<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/dok.js') }}"></script>



</body>
</html>
