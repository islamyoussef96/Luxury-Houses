<!doctype html>
<html class="no-js" lang="zxx">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Our Houses - Montana</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="shortcut icon" type="image/x-icon" href="img/favicon.png">

    @include('components.css')
</head>

<body>

    <!-- header-start -->
    @include('components.header')
    <!-- header-end -->

    <!-- bradcam_area_start  -->
    <div class="bradcam_area breadcam_bg">
        <div class="container">
            <div class="row">
                <div class="col-xl-12">
                    <div class="bradcam_text text-center">
                        <h3>Our Luxury Houses</h3>
                        <p>Discover your perfect vacation home</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- bradcam_area_end  -->

        <div class="houses_area">
        <div class="container">
            <div class="row">
                <div class="col-xl-12">
                    <div class="section_title text-center mb-50">
                        <h3>Available Houses</h3>
                        <br><br>
                    </div>
                </div>
            </div>
            <div class="row">
                @forelse($houses as $house)
                <div class="col-xl-4 col-lg-4 col-md-6 mb-4">
                    <div class="single_house">
                        <div class="house_thumb">
                            @if($house->photos->count() > 0)
                                <img src="{{ asset('storage/' . str_replace('public/', '', $house->photos->first()->Photo)) }}" alt="{{ $house->Title }}" style="width: 100%; height: 250px; object-fit: cover;">
                            @else
                                <img src="{{ asset('img/rooms/1.png') }}" alt="{{ $house->Title }}" style="width: 100%; height: 250px; object-fit: cover;">
                            @endif
                        </div>
                        <div class="house_content">
                            <h3>{{ $house->Title }}</h3>
                            @if($house->SubTitle)
                                <h5 class="text-muted">{{ $house->SubTitle }}</h5>
                            @endif

                            @if($house->Price)
                                <div class="price mb-3">
                                    <span class="badge badge-primary" style="font-size: 18px; background-color: #1F3BB3; padding: 8px 15px;">{{ $house->Price }}</span>
                                </div>
                            @endif

                            @if($house->Location)
                                <p class="location">
                                    <i class="fa fa-map-marker"></i> {{ $house->Location }}
                                </p>
                            @endif

                            @if($house->Description)
                                <p class="description">{{ Str::limit($house->Description, 100) }}</p>

                            @endif
                              <a href="{{ route('houses.show', $house->KeyWord) }}" class="boxed-btn3-line ml-2">Read more</a>


                            <div class="house_details mt-3">
                                <p class="details">
                                    @if($house->NoOfGuests)
                                        <i class="fa fa-users"></i> {{ $house->NoOfGuests }} guests
                                        <span class="divide">&nbsp;&nbsp;|&nbsp;&nbsp;</span>
                                    @endif

                                    @if($house->NoOfBedrooms)
                                        <i class="fa fa-bed"></i> {{ $house->NoOfBedrooms }} bedrooms
                                        <span class="divide">&nbsp;&nbsp;|&nbsp;&nbsp;</span>
                                    @endif

                                    @if($house->NoOfBathrooms)
                                        <i class="fa fa-bath"></i> {{ $house->NoOfBathrooms }} bathrooms
                                    @endif
                                </p>

                                @if($house->BedType)
                                    <p><strong>Bed Type:</strong> {{ $house->BedType }}</p>
                                @endif
                            </div>

                            <div class="amenities mt-3">
                                <h6>Amenities:</h6>
                                <ul class="list-unstyled">
                                    @if($house->WifiAvailable == 'Yes' || $house->WifiAvailable == '1')
                                        <li><i class="fa fa-check text-success"></i> WiFi Available</li>
                                    @endif
                                    @if($house->AirConditioning == 'Yes' || $house->AirConditioning == '1')
                                        <li><i class="fa fa-check text-success"></i> Air Conditioning</li>
                                    @endif
                                    @if($house->HeatedPrivatePool == 'Yes' || $house->HeatedPrivatePool == '1')
                                        <li><i class="fa fa-check text-success"></i> Heated Private Pool</li>
                                    @endif
                                    @if($house->PrivatePool == 'Yes' || $house->PrivatePool == '1')
                                        <li><i class="fa fa-check text-success"></i> Private Pool</li>
                                    @endif
                                    @if($house->SoakingTub == 'Yes' || $house->SoakingTub == '1')
                                        <li><i class="fa fa-check text-success"></i> Soaking Tub</li>
                                    @endif
                                </ul>
                            </div>

                            {{-- @if($house->photos->count() > 1)
                                <div class="photo_gallery mt-3">
                                    <h6>Gallery ({{ $house->photos->count() }} photos)</h6>
                                    <div class="row">
                                        @foreach($house->photos->take(3) as $photo)
                                            <div class="col-4 mb-2">
                                                <img src="{{ asset('storage/' . str_replace('public/', '', $photo->Photo)) }}"
                                                     alt="{{ $photo->PhotoDescription }}"
                                                     style="width: 100%; height: 80px; object-fit: cover; border-radius: 5px;">
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif --}}

                            {{-- <div class="book_now mt-3">
                                {{-- <a href="#test-form" class="boxed-btn3 popup-with-form">Book Now</a>
                                <a href="#test-form" class="boxed-btn3">Book Now</a>
                                                          </div>
                                                          --}}
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12">
                    <div class="alert alert-info text-center">
                        <h4>No Houses Available</h4>
                        <p>Currently, there are no houses listed. Please check back later.</p>
                    </div>
                </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- footer -->
    @include('components.footer')
    <!-- footer end-->

    <!-- booking form popup -->
    <form id="test-form" class="white-popup-block mfp-hide">
        <div class="popup_box">
            <div class="popup_inner">
                <h3>Check Availability</h3>
                <form action="#">
                    <div class="row">
                        <div class="col-xl-6">
                            <input id="datepicker" placeholder="Check in date">
                        </div>
                        <div class="col-xl-6">
                            <input id="datepicker2" placeholder="Check out date">
                        </div>
                        <div class="col-xl-6">
                            <select class="form-select wide" id="default-select">
                                <option data-display="Adult">1</option>
                                <option value="1">2</option>
                                <option value="2">3</option>
                                <option value="3">4</option>
                            </select>
                        </div>
                        <div class="col-xl-6">
                            <select class="form-select wide" id="default-select">
                                <option data-display="Children">0</option>
                                <option value="1">1</option>
                                <option value="2">2</option>
                                <option value="3">3</option>
                                <option value="4">4</option>
                            </select>
                        </div>
                        <div class="col-xl-12">
                            <button type="submit" class="boxed-btn3">Check Availability</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </form>
    <!-- form itself end -->

</body>
@include('components.js')

<style>
    .single_house {
        background: #fff;
        box-shadow: 0 0 20px rgba(0,0,0,0.1);
        border-radius: 10px;
        overflow: hidden;
        transition: transform 0.3s ease;
        height: 100%;
    }

    .single_house:hover {
        transform: translateY(-5px);
        box-shadow: 0 5px 30px rgba(0,0,0,0.15);
    }

    .house_content {
        padding: 25px;
    }

    .house_content h3 {
        font-size: 24px;
        margin-bottom: 10px;
        color: #1F3BB3;
    }

    .house_content h5 {
        font-size: 16px;
        margin-bottom: 15px;
    }

    .house_content .description {
        color: #666;
        line-height: 1.6;
        margin-bottom: 15px;
    }

    .house_details p {
        color: #333;
        font-size: 14px;
        margin-bottom: 10px;
    }

    .amenities ul {
        padding-left: 0;
    }

    .amenities li {
        padding: 5px 0;
        color: #555;
    }

    .amenities li i {
        margin-right: 8px;
    }

    .book_now {
        text-align: center;
        border: 0px;

    }
    .book_now a{
        margin-bottom: 5px;
    }
    .book_now:hover{
        text-decoration: none !important;
        background-color: #fff !important;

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
         background: #1f3bb3;

        color: #fff;
    }

    .location {
        color: #555;
        font-size: 14px;
        margin-bottom: 10px;
    }

    .location i {
        color: #1F3BB3;
        margin-right: 5px;
    }

    .bradcam_area {
        background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('img/banner/bradcam.png');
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

    .houses_area {
        padding: 80px 0;
    }

    .section_title h3 {
        font-size: 36px;
        color: #1F3BB3;
    }
</style>

</html>
