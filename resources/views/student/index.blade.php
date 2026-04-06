<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Show Student Details</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <div class="container mt-5">

        <!-- Header + Button -->
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2>Student Details</h2>
            <a href="{{ route('student.create') }}" class="btn btn-primary">
                + Add Student
            </a>

        </div>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <!-- Table -->
        <div class="card shadow">
            <div class="card-body">
                <table class="table table-bordered table-hover text-center">
                    <thead class="table-dark">
                        <tr>
                            <th>Roll No</th>
                            <th>Gr No</th>
                            <th>Enrollment No</th>
                            <th>Name</th>
                            <th>Phone</th>
                            <th>Address</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($student as $std)
                            <tr>
                                <td>{{ $std->details?->rollno }}</td>
                                <td>{{ $std->details?->grno }}</td>
                                <td>{{ $std->details?->enno }}</td>

                                <td>{{ $std->name }}</td>
                                <td>{{ $std->phone }}</td>
                                <td>{{ $std->address }}</td>



                                <td>
                                    <!-- Edit Button -->
                                    <a href="" class="btn btn-sm btn-warning">
                                        Edit
                                    </a>

                                    <!-- Delete Button -->
                                    <form action="{{ route('student.delete', $std->id) }}" method="POST"
                                        style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger"
                                            onclick="return confirm('Are you sure you want to delete this record?')">
                                            Delete
                                        </button>
                                    </form>
                                </td>

                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

    </div>

</body>

</html>
