<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Image Gallery</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f8f9fa;
        }

        h6 {
            color: #6c757d;
            font-size: 1.4rem;
            font-weight: 500;
            text-align: center;
            margin: 30px 0;
        }

        .image-card {
            border: none;
            border-radius: 12px;
            overflow: hidden;
            transition: 0.3s;
            background: #fff;
        }

        .image-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.08);
        }

        .image-card img {
            height: 200px;
            object-fit: cover;
            transition: 0.3s;
        }

        .image-card:hover img {
            transform: scale(1.05);
        }
    </style>
</head>

<body>

    <div class="container">
        <h6>Uploaded Images</h6>

        <a href="{{ route('image.create') }}" class="btn btn-primary mb-3">Upload Images</a>

        <div class="row g-3">
            @foreach ($images as $image)
                @php
                    $one_image = explode(',', $image->path);
                @endphp

                @foreach ($one_image as $final_image)
                    <div class="col-md-3 col-sm-6 col-6">
                        <div class="card image-card">
                            <img src="{{ Storage::url($final_image) }}" class="img-fluid" alt="Image">
                        </div>
                    </div>
                @endforeach
            @endforeach
        </div>
    </div>

</body>

</html>
