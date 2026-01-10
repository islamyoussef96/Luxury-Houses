<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Our Blog - Luxury Vacation Homes</title>
    <meta name="description" content="Read our latest blog posts about luxury vacation homes in France, travel tips, and destination guides.">
    @include('components.css')
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<style>
    body {
        background-color: #f8f9fa;
    }
    .blog-hero {
        background: linear-gradient(135deg, #1F3BB3 0%, #2a52d6 100%);
        color: white;
        padding: 100px 0 60px;
        text-align: center;
        margin-bottom: 50px;
        position: relative; top:7vw;
    }
    .blog-hero h1 {
        font-size: 48px;
        font-weight: bold;
        margin-bottom: 15px;
    }
    .blog-hero p {
        color: white;
        font-size: 20px;
        opacity: 0.95;
    }
    .blog-container {
        padding: 0 0 80px;
        position: relative;
        top: 7vw;
    }
    .blog-card {
        background: white;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(31, 59, 179, 0.1);
        transition: all 0.3s ease;
        margin-bottom: 30px;
        height: 100%;
        display: flex;
        flex-direction: column;
    }
    .blog-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 8px 25px rgba(31, 59, 179, 0.2);
    }
    .blog-image-wrapper {
        position: relative;
        width: 100%;
        height: 280px;
        overflow: hidden;
    }
    .blog-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }
    .blog-card:hover .blog-image {
        transform: scale(1.1);
    }
    .blog-date-badge {
        position: absolute;
        top: 20px;
        right: 20px;
        background: linear-gradient(135deg, #1F3BB3 0%, #2a52d6 100%);
        color: white;
        padding: 10px 20px;
        border-radius: 25px;
        font-size: 14px;
        font-weight: 600;
        box-shadow: 0 4px 10px rgba(31, 59, 179, 0.3);
    }
    .blog-content {
        padding: 30px;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
    }
    .blog-title {
        color: #1F3BB3;
        font-weight: bold;
        font-size: 24px;
        margin-bottom: 15px;
        line-height: 1.4;
    }
    .blog-title:hover {
        color: #2a52d6;
    }
    .blog-description {
        color: #666;
        font-size: 16px;
        line-height: 1.8;
        margin-bottom: 20px;
        flex-grow: 1;
    }
    .read-more-btn {
        background: linear-gradient(135deg, #1F3BB3 0%, #2a52d6 100%);
        color: white;
        padding: 12px 30px;
        border-radius: 25px;
        text-decoration: none;
        display: inline-block;
        font-weight: 600;
        transition: all 0.3s ease;
        border: none;
        align-self: flex-start;
    }
    .read-more-btn:hover {
        transform: translateX(5px);
        box-shadow: 0 4px 15px rgba(31, 59, 179, 0.4);
        color: white;
    }
    .no-blogs {
        text-align: center;
        padding: 80px 20px;
    }
    .no-blogs-icon {
        font-size: 80px;
        color: #1F3BB3;
        margin-bottom: 20px;
    }
    .no-blogs h3 {
        color: #1F3BB3;
        font-weight: bold;
        margin-bottom: 15px;
    }
    .no-blogs p {
        color: #666;
        font-size: 18px;
    }
    .blog-stats {
        display: flex;
        align-items: center;
        gap: 20px;
        margin-top: 15px;
        padding-top: 15px;
        border-top: 1px solid #eee;
        font-size: 14px;
        color: #999;
    }
    .blog-stats i {
        color: #1F3BB3;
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

    <!-- Hero Section -->
    <div class="blog-hero" >
        <div class="container">
            <h1>Our Blog</h1>
            <p>Discover stories, tips, and insights about luxury vacation homes in France</p>
        </div>
    </div>

    <style>
        header .header-area {
        background-color: #2C2726 !important;
    }
</style>

    <!-- Blog Content -->
    <div class="container blog-container">
        @if($blogs->count() > 0)
            <div class="row">
                @foreach($blogs as $blog)
                    <div class="col-lg-4 col-md-6">
                        <div class="blog-card">
                            <div class="blog-image-wrapper">
                                @if($blog->Image)
                                    <img src="{{ asset('storage/' . $blog->Image) }}" alt="{{ $blog->Title }}" class="blog-image">
                                @else
                                    <img src="{{ asset('img/blog/default-blog.png') }}" alt="{{ $blog->Title }}" class="blog-image">
                                @endif
                                <div class="blog-date-badge">
                                    <i class="fa fa-calendar"></i> {{ $blog->created_at->format('M d, Y') }}
                                </div>
                            </div>
                            
                            <div class="blog-content">
                                <h3 class="blog-title">{{ $blog->Title }}</h3>
                                <p class="blog-description">
                                    {{ Str::limit($blog->Description, 150) }}
                                </p>
                                
                                <a href="{{ route('blog.show', $blog->id) }}" class="read-more-btn">
                                    Read More <i class="fa fa-arrow-right"></i>
                                </a>


                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="no-blogs">
                <div class="no-blogs-icon">
                    <i class="fa fa-newspaper-o"></i>
                </div>
                <h3>No Blog Posts Available Yet</h3>
                <p>We're working on creating amazing content for you. Check back soon!</p>
                @if(Auth::check() && Auth::user()->is_admin == 0)
                    <a href="{{ route('blog.create') }}" class="read-more-btn mt-4">
                        <i class="fa fa-plus"></i> Write a Blog Post
                    </a>
                @endif
            </div>
        @endif
    </div>

    @include('components.footer')

<style>
    .footer {
                position: relative !important;
        top: 7vw !important;
    }
</style>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @include('components.js')
</body>
</html>
