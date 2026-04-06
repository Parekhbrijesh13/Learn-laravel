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
            <a href="{{ route('student_det.create') }}" class="btn btn-primary">
                + Add Student Details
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
                            <th>GR No</th>
                            <th>Enrollment No</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($student_details as $std)
                            <tr>
                                <td>{{ $std->rollno }}</td>
                                <td>{{ $std->grno }}</td>
                                <td>{{ $std->enno }}</td>

                                <td>
                                    <!-- Edit Button -->
                                    <a href="" class="btn btn-sm btn-warning">
                                        Edit
                                    </a>

                                    <!-- Delete Button -->
                                    <form action="" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger"
                                            onclick="return confirm('Are you sure you want to delete this record?')">
                                            Delete
                                        </button>
                                    </form>
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="3">No Data Found</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

</body>

</html>
