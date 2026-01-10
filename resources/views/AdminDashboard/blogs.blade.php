<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Manage Blogs - Admin Dashboard</title>
    @include('components.css')
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<style>
    body {
        background-color: #f8f9fa;
    }
    .dashboard-container {
        position: relative;
        top: 7vw;
        margin-bottom: 5vw;
        padding: 50px 0;
    }
    .page-title {
        color: #1F3BB3;
        font-weight: bold;
        margin-bottom: 30px;
        text-align: center;
    }
    .blog-card {
        background: white;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        margin-bottom: 20px;
        overflow: hidden;
        transition: transform 0.3s ease;
    }
    .blog-card:hover {
        transform: translateY(-5px);
    }
    .blog-image {
        width: 100%;
        height: 200px;
        object-fit: cover;
    }
    .blog-content {
        padding: 20px;
    }
    .blog-title {
        color: #1F3BB3;
        font-weight: bold;
        font-size: 20px;
        margin-bottom: 10px;
    }
    .blog-description {
        color: #666;
        margin-bottom: 15px;
        overflow: hidden;
        text-overflow: ellipsis;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
    }
    .badge-pending {
        background-color: #ffc107;
        color: #000;
    }
    .badge-approved {
        background-color: #28a745;
        color: #fff;
    }
    .badge-rejected {
        background-color: #dc3545;
        color: #fff;
    }
    .btn-approve {
        background-color: #28a745;
        color: white;
        border: none;
    }
    .btn-approve:hover {
        background-color: #218838;
        color: white;
    }
    .btn-reject {
        background-color: #ffc107;
        color: #000;
        border: none;
    }
    .btn-reject:hover {
        background-color: #e0a800;
        color: #000;
    }
    .stats-card {
        background: linear-gradient(135deg, #1F3BB3 0%, #2a52d6 100%);
        color: white;
        padding: 30px;
        border-radius: 10px;
        text-align: center;
        margin-bottom: 30px;
    }
    .stats-number {
        font-size: 48px;
        font-weight: bold;
    }
    .stats-label {
        font-size: 18px;
        opacity: 0.9;
    }
    header .header-area {
        background-color: #2C2726 !important;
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

    <div class="container dashboard-container">
        <h1 class="page-title">Blog Management Dashboard</h1>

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

        <!-- Statistics -->
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="stats-card">
                    <div class="stats-number">{{ $blogs->count() }}</div>
                    <div class="stats-label">Total Blogs</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stats-card" style="background: linear-gradient(135deg, #28a745 0%, #20c997 100%);">
                    <div class="stats-number">{{ $blogs->where('AdminApproval', 1)->count() }}</div>
                    <div class="stats-label">Approved</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stats-card" style="background: linear-gradient(135deg, #ffc107 0%, #ffdb4d 100%);">
                    <div class="stats-number">{{ $blogs->where('AdminApproval', 0)->count() }}</div>
                    <div class="stats-label">Pending</div>
                </div>
            </div>
        </div>

        <!-- Blogs List -->
        @if($blogs->count() > 0)
            <div class="row">
                @foreach($blogs as $blog)
                    <div class="col-md-6 col-lg-4">
                        <div class="blog-card">
                            @if($blog->Image)
                                <img src="{{ asset('storage/' . $blog->Image) }}" alt="{{ $blog->Title }}" class="blog-image">
                            @else
                                <img src="{{ asset('img/blog/default-blog.png') }}" alt="{{ $blog->Title }}" class="blog-image">
                            @endif
                            
                            <div class="blog-content">
                                <div class="mb-2">
                                    @if($blog->AdminApproval == 1)
                                        <span class="badge badge-approved">Approved</span>
                                    @else
                                        <span class="badge badge-pending">Pending Approval</span>
                                    @endif
                                </div>

                                <h3 class="blog-title">{{ $blog->Title }}</h3>
                                <p class="blog-description">{{ $blog->Description }}</p>
                                
                                <small class="text-muted">
                                    <i class="fa fa-calendar"></i> {{ $blog->created_at->format('M d, Y') }}
                                </small>

                                                                <a href="{{ route('blog.show', $blog->id) }}" class="read-more-btn">
                                    Read More <i class="fa fa-arrow-right"></i>
                                </a>

                                <div class="mt-3">
                                    @if($blog->AdminApproval == 0)
                                        <form action="{{ route('blog.approve', $blog->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-approve btn-sm">
                                                <i class="fa fa-check"></i> Approve
                                            </button>
                                        </form>
                                    @else
                                        <form action="{{ route('blog.reject', $blog->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-reject btn-sm">
                                                <i class="fa fa-times"></i> Unapprove
                                            </button>
                                        </form>
                                    @endif

                                    <form action="{{ route('blog.destroy', $blog->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this blog?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">
                                            <i class="fa fa-trash"></i> Delete
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="alert alert-info text-center" role="alert">
                <h4>No Blogs Found</h4>
                <p>There are no blog posts in the system yet.</p>
            </div>
        @endif
    </div>

    @include('components.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @include('components.js')
</body>
</html>
