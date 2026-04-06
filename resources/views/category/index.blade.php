<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Category Index</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body>

    <div class="container mt-4">
        <div class="card shadow">

            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Category List</h5>
            </div>

            <div class="card-body">

                <!-- Button Section -->
                <div class="d-flex justify-content-start mb-3">
                    <a href="{{ route('category.create') }}" class="btn btn-success shadow-sm">
                        <i class="bi bi-plus-lg"></i> Add Category
                    </a>
                </div>

                <!-- Table -->
                <table class="table table-bordered table-hover table-striped text-center align-middle">

                    <thead class="table-dark">
                        <tr>
                            <th>Id</th>
                            <th>Name</th>
                            <th>Category Code</th>
                            <th>Description</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($categories as $category)
                            <tr>
                                <td>{{ $category->id }}</td>
                                <td>{{ $category->name }}</td>
                                <td>{{ $category->category_code }}</td>
                                <td>{{ $category->description }}</td>
                                <td>
                                    @if ($category->status)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-danger">Inactive</span>
                                    @endif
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
