<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Add New Blog</title>
    @include('components.css')
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<style>
    body {
        background-color: #f8f9fa;
    }
    .form-container {
        background-color: white;
        padding: 40px;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        margin-top: 50px;
        margin-bottom: 50px;
    }
    .form-title {
        color: #1F3BB3;
        font-weight: bold;
        margin-bottom: 30px;
        text-align: center;
    }
    .btn-primary {
        background-color: #1F3BB3;
        border: none;
        padding: 12px 40px;
    }
    .btn-primary:hover {
        background-color: #1a47c2;
    }

</style>
<body>
    @if (Auth()->user())
        @if (Auth()->user()->is_admin == 1)
            @include('components.Adminheader')
        @elseif (Auth()->user()->is_admin == 0)
            @include('components.Usersheader')
        @else
            @include('components.header')
        @endif
    @else
        @include('components.header')
    @endif

    <style>
    header .header-area {
        background-color: #2C2726 !important;
    }
    </style>
    <div class="container" style="position: relative; top: 7vw; margin-bottom: 5vw;">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="form-container">
                    <h2 class="form-title">Create New Blog Post</h2>

                    @if(Session::has('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ Session::get('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if(Session::has('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ Session::get('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('blog.store') }}" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-4">
                            <label for="title" class="form-label">Blog Title <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('Title') is-invalid @enderror" 
                                   id="title" name="Title" placeholder="Enter blog title" 
                                   value="{{ old('Title') }}" required>
                            @error('Title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="description" class="form-label">Blog Description <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('Description') is-invalid @enderror" 
                                      id="description" name="Description" rows="8" 
                                      placeholder="Write your blog content here..." required>{{ old('Description') }}</textarea>
                            @error('Description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="image" class="form-label">Blog Image <span class="text-danger">*</span></label>
                            <input type="file" class="form-control @error('Image') is-invalid @enderror" 
                                   id="image" name="Image" accept="image/*" required>
                            <small class="form-text text-muted">Accepted formats: JPG, JPEG, PNG, GIF (Max 2MB)</small>
                            @error('Image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="alert alert-info" role="alert">
                            <i class="fa fa-info-circle"></i> Your blog post will be submitted for admin approval before being published.
                        </div>

                        <div class="text-center mt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="fa fa-paper-plane"></i> Submit Blog
                            </button>
                            <a href="/" class="btn btn-secondary ms-3">
                                <i class="fa fa-times"></i> Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @include('components.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @include('components.js')
</body>
</html>
