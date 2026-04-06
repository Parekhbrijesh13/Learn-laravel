<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Upload Images</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #667eea, #764ba2);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .upload-card {
            border-radius: 15px;
            background: #fff;
            width: 100%;
            max-width: 450px;
        }

        .form-control {
            border-radius: 10px;
        }

        .btn-custom {
            background: #667eea;
            color: #fff;
            border-radius: 10px;
            transition: 0.3s;
        }

        .btn-custom:hover {
            background: #5a67d8;
        }

        .preview img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            margin: 5px;
            border-radius: 10px;
            border: 2px solid #ddd;
        }
    </style>
</head>

<body>

    <div class="upload-card shadow p-4">
        <h4 class="text-center mb-3">📤 Upload Images</h4>

        @if (session('success'))
            <div class="alert alert-success text-center">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('image.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label class="form-label">Choose Images</label>
                <input class="form-control" type="file" name="images[]" multiple onchange="previewImages(event)">

                @error('images')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <!-- Image Preview -->
            <div class="preview d-flex flex-wrap mb-3" id="preview"></div>

            <button type="submit" class="btn btn-custom w-100">Upload</button>
        </form>
    </div>

    <script>
        function previewImages(event) {
            let preview = document.getElementById('preview');
            preview.innerHTML = "";

            let files = event.target.files;

            for (let i = 0; i < files.length; i++) {
                let reader = new FileReader();

                reader.onload = function(e) {
                    let img = document.createElement("img");
                    img.src = e.target.result;
                    preview.appendChild(img);
                }

                reader.readAsDataURL(files[i]);
            }
        }
    </script>

</body>

</html>
