<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Student Details</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">

                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Add Student Details </h5>
                    </div>

                    @if (session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="card-body">
                        <form action="{{ route('student_det.store') }}" method="POST">
                            @csrf

                            <!-- Roll No -->
                            <div class="mb-3">
                                <label class="form-label">Roll No</label>
                                <input type="number" name="rollno" class="form-control"
                                    placeholder="Enter Roll Number">
                                @error('rollno')
                                    <div class="text-danger mt-1">
                                        <span>{{ $message }}</span>
                                    </div>
                                @enderror
                            </div>

                            <!-- GR No -->
                            <div class="mb-3">
                                <label class="form-label">GR No</label>
                                <input type="text" name="grno" class="form-control" placeholder="Enter GR Number">
                                @error('grno')
                                    <div class="text-danger mt-1">
                                        <span>{{ $message }}</span>
                                    </div>
                                @enderror
                            </div>

                            <!-- Enrollment No -->
                            <div class="mb-3">
                                <label class="form-label">Enrollment No</label>
                                <input type="text" name="enno" class="form-control"
                                    placeholder="Enter Enrollment Number">
                                @error('enno')
                                    <div class="text-danger mt-1">
                                        <span>{{ $message }}</span>
                                    </div>
                                @enderror
                            </div>

                            <!-- Buttons -->
                            <div class="d-flex justify-content-between">
                                <button type="submit" class="btn btn-success">Save</button>
                                <a href="{{ route('student_det.index') }}" class="btn btn-secondary">Back</a>
                            </div>

                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>

</body>

</html>
