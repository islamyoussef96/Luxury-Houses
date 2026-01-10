<!doctype html>
<html class="no-js" lang="zxx">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>{{ $blog->Title }} - Luxury Vacation Homes Blog</title>
    <meta name="description" content="{{ Str::limit($blog->Description, 160) }}">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('img/favicon.png') }}">

    @include('components.css')
</head>

<body>

    <!-- header-start -->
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
    <!-- header-end -->

    <!-- bradcam_area_start  -->
    <div class="bradcam_area breadcam_bg">
        <div class="container">
            <div class="row">
                <div class="col-xl-12">
                    <div class="bradcam_text text-center">
                        <h3>{{ $blog->Title }}</h3>
                        <p><i class="fa fa-calendar"></i> {{ $blog->created_at->format('F d, Y') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- bradcam_area_end  -->

    <!-- blog_details_area_start  -->
    <div class="blog_details_area">
        <div class="container">
            <div class="row">
                <div class="col-xl-8 col-lg-8">
                    <!-- Main Image -->
                    <div class="blog_main_image mb-4">
                        @if($blog->Image)
                            <img src="{{ asset('storage/' . $blog->Image) }}"
                                 alt="{{ $blog->Title }}"
                                 style="width: 100%; height: 500px; object-fit: cover; border-radius: 10px;">
                        @else
                            <img src="{{ asset('img/blog/default-blog.png') }}"
                                 alt="{{ $blog->Title }}"
                                 style="width: 100%; height: 500px; object-fit: cover; border-radius: 10px;">
                        @endif
                    </div>

                    <!-- Blog Meta Info -->
                    <div class="blog_meta mb-4">
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <div class="meta_item">
                                    <i class="fa fa-calendar"></i>
                                    <strong>Published:</strong> {{ $blog->created_at->format('M d, Y') }}
                                </div>
                            </div>

                        </div>
                    </div>

                    <!-- Blog Content -->
                    <div class="blog_content mb-4">
                        <h4 class="mb-3">{{ $blog->Title }}</h4>
                        <div class="blog_text text-wrap text-break">
                            {!! nl2br(e($blog->Description)) !!}
                        </div>
                    </div>

                    <!-- Share Section -->

                </div>

                <!-- Sidebar -->
                <div class="col-xl-4 col-lg-4">
                    <div class="blog_sidebar">

                        <!-- Recent Posts -->
                        @if($recentBlogs->count() > 0)
                            <div class="recent_posts mb-4">
                                <h4 class="mb-3">Recent Posts</h4>
                                @foreach($recentBlogs as $recentBlog)
                                    <div class="recent_post_item mb-3">
                                        <div class="row">
                                            <div class="col-4">
                                                @if($recentBlog->Image)
                                                    <img src="{{ asset('storage/' . $recentBlog->Image) }}" 
                                                         alt="{{ $recentBlog->Title }}"
                                                         style="width: 100%; height: 60px; object-fit: cover; border-radius: 5px;">
                                                @else
                                                    <img src="{{ asset('img/blog/default-blog.png') }}" 
                                                         alt="{{ $recentBlog->Title }}"
                                                         style="width: 100%; height: 60px; object-fit: cover; border-radius: 5px;">
                                                @endif
                                            </div>
                                            <div class="col-8">
                                                <a href="{{ route('blog.show', $recentBlog->id) }}" class="recent_post_title">
                                                    {{ Str::limit($recentBlog->Title, 50) }}
                                                </a>
                                                <p class="recent_post_date">
                                                    <i class="fa fa-calendar"></i> {{ $recentBlog->created_at->format('M d, Y') }}
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif



                        <!-- Back to Blog -->
                        <div class="mt-4">
                            <a href="{{ route('blogs.view') }}" class="boxed-btn3-line w-100 d-block text-center">
                                <i class="fa fa-arrow-left"></i> Back to All Blogs
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- blog_details_area_end  -->

    <!-- footer -->
    @include('components.footer')
    <!-- footer end-->

</body>
@include('components.js')

<style>
    .blog_details_area {
        padding: 80px 0;
        background: #f8f9fa;
    }

    .blog_main_image {
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    }

    .blog_meta .meta_item {
        padding: 15px;
        background: #fff;
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        text-align: center;
    }

    .blog_meta .meta_item i {
        color: #1F3BB3;
        margin-right: 10px;
        font-size: 18px;
    }

    .blog_content {
        background: #fff;
        padding: 40px;
        border-radius: 10px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    }

    .blog_content h4 {
        color: #1F3BB3;
        font-size: 32px;
        font-weight: 600;
        margin-bottom: 30px;
    }

    .blog_text {
        color: #555;
        font-size: 18px;
        line-height: 1.8;
    }

    .share_section {
        background: #fff;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    }

    .share_section h5 {
        color: #1F3BB3;
        font-size: 20px;
        font-weight: 600;
    }

    .share_buttons {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    .share_btn {
        padding: 10px 20px;
        border-radius: 5px;
        text-decoration: none;
        color: #fff;
        font-weight: 600;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .share_btn.facebook {
        background: #3b5998;
    }

    .share_btn.twitter {
        background: #1da1f2;
    }

    .share_btn.linkedin {
        background: #0077b5;
    }

    .share_btn.email {
        background: #666;
    }

    .share_btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        color: #fff;
    }

    .blog_sidebar {
        position: sticky;
        top: 20px;
    }

    .author_box {
        background: linear-gradient(135deg, #1F3BB3 0%, #2948c7 100%);
        color: #fff;
        padding: 30px;
        border-radius: 10px;
        text-align: center;
        box-shadow: 0 5px 20px rgba(31, 59, 179, 0.3);
    }

    .author_avatar i {
        font-size: 60px;
        color: #fff;
        margin-bottom: 15px;
    }

    .author_box h5 {
        color: #fff;
        font-size: 20px;
        margin-bottom: 5px;
    }

    .recent_posts {
        background: #fff;
        padding: 25px;
        border-radius: 10px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    }

    .recent_posts h4 {
        color: #1F3BB3;
        font-size: 20px;
        font-weight: 600;
    }

    .recent_post_item {
        padding-bottom: 15px;
        margin-bottom: 15px;
        border-bottom: 1px solid #eee;
    }

    .recent_post_item:last-child {
        border-bottom: none;
        margin-bottom: 0;
        padding-bottom: 0;
    }

    .recent_post_title {
        color: #333;
        font-weight: 600;
        font-size: 14px;
        text-decoration: none;
        display: block;
        margin-bottom: 5px;
    }

    .recent_post_title:hover {
        color: #1F3BB3;
    }

    .recent_post_date {
        color: #999;
        font-size: 12px;
        margin: 0;
    }

    .cta_box {
        background: linear-gradient(135deg, #1F3BB3 0%, #2948c7 100%);
        color: #fff;
        padding: 30px;
        border-radius: 10px;
        text-align: center;
        box-shadow: 0 5px 20px rgba(31, 59, 179, 0.3);
    }

    .cta_icon {
        font-size: 50px;
        margin-bottom: 15px;
    }

    .cta_box h5 {
        color: #fff;
        font-size: 22px;
        font-weight: 600;
        margin-bottom: 10px;
    }

    .cta_box p {
        color: rgba(255,255,255,0.9);
        margin-bottom: 20px;
    }

    .cta_btn {
        background: #fff;
        color: #1F3BB3;
        padding: 12px 30px;
        border-radius: 25px;
        text-decoration: none;
        display: inline-block;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .cta_btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(255,255,255,0.3);
        color: #1F3BB3;
    }

    .boxed-btn3-line {
        background: transparent;
        border: 2px solid #1F3BB3;
        color: #1F3BB3;
        padding: 12px 30px;
        display: inline-block;
        text-decoration: none;
        border-radius: 5px;
        transition: all 0.3s ease;
    }

    .boxed-btn3-line:hover {
        background: #1F3BB3;
        color: #fff;
    }

    .w-100 {
        width: 100%;
    }

    .d-block {
        display: block;
    }

    .text-center {
        text-align: center;
    }

    .bradcam_area {
        background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('{{ asset("img/banner/bradcam.png") }}');
        background-size: cover;
        background-position: center;
        padding: 150px 0 100px;
    }

    .bradcam_text h3 {
        color: #fff;
        font-size: 48px;
        margin-bottom: 10px;
    }

    .bradcam_text p {
        color: #fff;
        font-size: 18px;
    }
</style>

</html>
