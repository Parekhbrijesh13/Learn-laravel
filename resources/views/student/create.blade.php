<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Student Info</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-dark text-white">
            <h4>Add Student Info</h4>
        </div>

        <div class="card-body">

            <!-- Success Message -->
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('student.store') }}" method="POST">
                @csrf

                <!-- Student Dropdown -->
                <div class="mb-3">
                    <label class="form-label">Select Student</label>
                    <select name="student_detail_id" class="form-control">
                        <option value="">-- Select Student --</option>
                        @foreach($student_det as $std)
                            <option value="{{ $std->id }}">
                                {{ $std->rollno ."- ($std->grno) -". " ($std->enno)" }}
                            </option>
                        @endforeach
                    </select>
                    @error('student_detail_id')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <!-- Name -->
                <div class="mb-3">
                    <label class="form-label">Name</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name') }}">
                    @error('name')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <!-- Phone -->
                <div class="mb-3">
                    <label class="form-label">Phone</label>
                    <input type="text" name="phone" class="form-control" value="{{ old('phone') }}">
                    @error('phone')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <!-- Address -->
                <div class="mb-3">
                    <label class="form-label">Address</label>
                    <textarea name="address" class="form-control">{{ old('address') }}</textarea>
                    @error('address')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <!-- Submit -->
                <button type="submit" class="btn btn-success">Submit</button>
                <a href="{{ route('student.index') }}" class="btn btn-secondary">Back</a>

            </form>
        </div>
    </div>
</div>

</body>
</html>
