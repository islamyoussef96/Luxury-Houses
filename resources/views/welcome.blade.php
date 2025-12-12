<!doctype html>
<html class="no-js" lang="zxx">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Montana</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- <link rel="manifest" href="site.webmanifest"> -->
    <link rel="shortcut icon" type="image/x-icon" href="img/favicon.png">
    <!-- Place favicon.ico in the root directory -->

@include('components.css')
</head>
<style>
      .bradcam_area {
        background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('{{ asset("img/banner/bradcam.png") }}');
        background-size: cover;
        background-position: center;
        padding: 150px 0 100px;
        height: 100vh;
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

<body>

    <!--[if lte IE 9]>
            <p class="browserupgrade">You are using an <strong>outdated</strong> browser. Please <a href="https://browsehappy.com/">upgrade your browser</a> to improve your experience and security.</p>
        <![endif]-->

    <!-- header-start -->
 @include('components.header')
    <!-- header-end -->



    <div class="bradcam_area breadcam_bg">
        <div class="container" style="position: relative; top:15vh;" >
            <div class="row">
                <div class="col-xl-12">
                    <div class="bradcam_text text-center">

                        <h3 style="font-size:6rem; font-weight:bold;">Vakantiehuis Frankrijk zwembad</h3>

                            <p style="font-size:2rem; ">Unlock to enjoy the Luxury</p>

                    </div>
                </div>
            </div>
        </div>
    </div>



    <!-- about_area_start -->
    <div class="about_area">
        <div class="container">
            <div class="row">
                <div class="col-xl-5 col-lg-5">
                    <div class="about_info">
                        <div class="section_title mb-20px">

                            <h3>A Luxuries Hotel <br>
                                with Nature</h3>
                        </div>
                        <p>Suscipit libero pretium nullam potenti. Interdum, blandit phasellus consectetuer dolor ornare
                            dapibus enim ut tincidunt rhoncus tellus sollicitudin pede nam maecenas, dolor sem. Neque
                            sollicitudin enim. Dapibus lorem feugiat facilisi faucibus et. Rhoncus.</p>

                    </div>
                </div>
                <div class="col-xl-7 col-lg-7">
                    <div class="about_thumb d-flex">
                        <div class="img_1">
                            <img src="img/about/about_1.png" alt="">
                        </div>
                        <div class="img_2">
                            <img src="img/about/about_2.png" alt="">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>




    <div class="row" style="width: 100%; margin:0px; padding:0px; background-color:#f5f5f5;">
        <div class="col-xl-12 col-12" style=" padding:50px; text-align: center; background-color:#f5f5f5;width:100%; box-sizing: border-box;">
<h2 style="font-weight:bold;  font-size:55px; font-family: sans-serif">WHO WE ARE</h2>
<p class="mt-4 text-lg mx-auto" style="font-size:20px; max-width:800px;">At our retreat, we are committed to excellence, sustainability, and personalized service. We believe in creating unforgettable experiences while respecting the natural environment and fostering a sense of community among our guests.</p>

        </div>

        </div>
<br>
<br>
<br>
<br>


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
            <br>
            <br>
    <!-- footer -->
    @include('components.footer')
    <!-- footer end-->

    <!-- link that opens popup -->



</body>
@include('components.js')

</html>
