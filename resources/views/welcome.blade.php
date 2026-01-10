<!doctype html>
<html class="no-js" lang="zxx">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Luxury Vacation Homes in France | Private Pool Rentals</title>
    <meta name="description" content="Discover exclusive vacation homes in France with private pools. Perfect for families and groups seeking luxury, comfort, and unforgettable memories.">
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
@if (Auth()->user())

   @if ( Auth()->user()->is_admin == 1)
        @include('components.Adminheader')
@elseif ( Auth()->user()->is_admin == 0)
        @include('components.Usersheader')
    @else

    @include('components.header')

    @endif
@else
    @include('components.header')
@endif
    <!-- header-end -->



    <div class="bradcam_area breadcam_bg">
        <div class="container" style="position: relative; top:15vh;" >
            <div class="row">
                <div class="col-xl-12">
                    <div class="bradcam_text text-center">
                        <h3 style="font-size:6rem; font-weight:bold;">Your Dream Vacation Home in France</h3>
                        <p style="font-size:2rem; margin-top: 20px;">Experience Luxury Living with Private Pools & Stunning Views</p>
                    </div>
                </div>
            </div>
        </div>
    </div>



    <!-- about_area_start -->
    {{-- <div class="about_area">
        <div class="container">
            <div class="row">
                <div class="col-xl-5 col-lg-5">
                    <div class="about_info">
                        <div class="section_title mb-20px">
                            <h3>Luxury Meets Nature</h3>
                        </div>
                        <p>Escape to the French countryside and discover our handpicked collection of premium vacation homes. Each property features private pools, spacious interiors, and breathtaking natural surroundings. Whether you're planning a family getaway, romantic retreat, or a gathering with friends, our homes provide the perfect blend of comfort, privacy, and elegance.</p>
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
    </div> --}}




<br>
<br>
<br>
<br>

<div class="container-fluid" id="filter" style="background-color: #f8f9fa; padding: 40px 0;">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h3 class="text-center mb-4" style="font-weight: 600; color: #1F1F1F;">Find Your Perfect Vacation Home</h3>
                
                <!-- Quick Filter Buttons -->
                <div class="row mb-4">
                    <div class="col-12 text-center">
                        <a href="{{ route('houses.filter', ['PrivatePool' => 'Yes']) }}" class="boxed-btn3" style="margin: 10px; padding: 15px 40px; display: inline-block;">
                            <i class="fa fa-tint"></i> Private Pool 
                        </a>
                        <a href="{{ route('houses.filter', ['DogsAllowed' => 'Yes']) }}" class="boxed-btn3" style="margin: 10px; padding: 15px 40px; display: inline-block;">
                            <i class="fa fa-paw"></i> Dogs Allowed 
                        </a>
                    </div>
                </div>
                
                <form action="{{ route('houses.filter') }}" method="GET" class="filter-form" style="background: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                    <div class="row">
                        <!-- Number of Guests -->



<div class="col-md-4 mb-3">
                            <div class="form-group">
                            <label for="departmentFilter" class="form-label" style="font-weight: 500; color: #333;">Department</label>

                                    <select class="form-select form-control" name="Location" id="departmentFilter">
                                        <option value="">All Departments</option>
                                        <option value="Ain">Ain</option>
                                        <option value="Aisne">Aisne</option>
                                        <option value="Allier">Allier</option>
                                        <option value="Alpes-de-Haute-Provence">Alpes-de-Haute-Provence</option>
                                        <option value="Hautes-Alpes">Hautes-Alpes</option>
                                        <option value="Alpes-Maritimes">Alpes-Maritimes</option>
                                        <option value="Ardèche">Ardèche</option>
                                        <option value="Ardennes">Ardennes</option>
                                        <option value="Ariège">Ariège</option>
                                        <option value="Aube">Aube</option>
                                        <option value="Aude">Aude</option>
                                        <option value="Aveyron">Aveyron</option>
                                        <option value="Bouches-du-Rhône">Bouches-du-Rhône</option>
                                        <option value="Calvados">Calvados</option>
                                        <option value="Cantal">Cantal</option>
                                        <option value="Charente">Charente</option>
                                        <option value="Charente-Maritime">Charente-Maritime</option>
                                        <option value="Cher">Cher</option>
                                        <option value="Corrèze">Corrèze</option>
                                        <option value="Corse-du-Sud (Ajaccio)">Corse-du-Sud (Ajaccio)</option>
                                        <option value="Corse-Haute (Bastia)">Corse-Haute (Bastia)</option>
                                        <option value="Côte d'Or">Côte d'Or</option>
                                        <option value="Côtes d'Armor">Côtes d'Armor</option>
                                        <option value="Creuse">Creuse</option>
                                        <option value="Dordogne">Dordogne</option>
                                        <option value="Doubs">Doubs</option>
                                        <option value="Drôme">Drôme</option>
                                        <option value="Eure">Eure</option>
                                        <option value="Eure-et-Loir">Eure-et-Loir</option>
                                        <option value="Finistère">Finistère</option>
                                        <option value="Gard">Gard</option>
                                        <option value="Haute-Garonne">Haute-Garonne</option>
                                        <option value="Gers">Gers</option>
                                        <option value="Gironde">Gironde</option>
                                        <option value="Hérault">Hérault</option>
                                        <option value="Ille-et-Vilaine">Ille-et-Vilaine</option>
                                        <option value="Indre">Indre</option>
                                        <option value="Indre-et-Loire">Indre-et-Loire</option>
                                        <option value="Isère">Isère</option>
                                        <option value="Jura">Jura</option>
                                        <option value="Landes">Landes</option>
                                        <option value="Loir-et-Cher">Loir-et-Cher</option>
                                        <option value="Loire">Loire</option>
                                        <option value="Haute-Loire">Haute-Loire</option>
                                        <option value="Loire-Atlantique">Loire-Atlantique</option>
                                        <option value="Loiret">Loiret</option>
                                        <option value="Lot">Lot</option>
                                        <option value="Lot-et-Garonne">Lot-et-Garonne</option>
                                        <option value="Lozère">Lozère</option>
                                        <option value="Maine-et-Loire">Maine-et-Loire</option>
                                        <option value="Manche">Manche</option>
                                        <option value="Marne">Marne</option>
                                        <option value="Haute-Marne">Haute-Marne</option>
                                        <option value="Mayenne">Mayenne</option>
                                        <option value="Moselle">Moselle</option>
                                        <option value="Meuse">Meuse</option>
                                        <option value="Morbihan">Morbihan</option>
                                        <option value="Meurthe-et-Moselle">Meurthe-et-Moselle</option>
                                        <option value="Nièvre">Nièvre</option>
                                        <option value="Nord">Nord</option>
                                        <option value="Oise">Oise</option>
                                        <option value="Orne">Orne</option>
                                        <option value="Pas-de-Calais">Pas-de-Calais</option>
                                        <option value="Puy-de-Dôme">Puy-de-Dôme</option>
                                        <option value="Pyrénées-Atlantiques">Pyrénées-Atlantiques</option>
                                        <option value="Hautes-Pyrénées">Hautes-Pyrénées</option>
                                        <option value="Pyrénées Orientales">Pyrénées Orientales</option>
                                        <option value="Bas-Rhin">Bas-Rhin</option>
                                        <option value="Haut-Rhin">Haut-Rhin</option>
                                        <option value="Rhône">Rhône</option>
                                        <option value="Haute-Saône">Haute-Saône</option>
                                        <option value="Saône-et-Loire">Saône-et-Loire</option>
                                        <option value="Sarthe">Sarthe</option>
                                        <option value="Savoie">Savoie</option>
                                        <option value="Haute-Savoie">Haute-Savoie</option>
                                        <option value="Paris">Paris</option>
                                        <option value="Seine-Maritime">Seine-Maritime</option>
                                        <option value="Seine-et-Marne">Seine-et-Marne</option>
                                        <option value="Yvelines">Yvelines</option>
                                        <option value="Deux-Sèvres">Deux-Sèvres</option>
                                        <option value="Somme">Somme</option>
                                        <option value="Tarn">Tarn</option>
                                        <option value="Tarn-et-Garonne">Tarn-et-Garonne</option>
                                        <option value="Var">Var</option>
                                        <option value="Vaucluse">Vaucluse</option>
                                        <option value="Vendée">Vendée</option>
                                        <option value="Vienne">Vienne</option>
                                        <option value="Haute-Vienne">Haute-Vienne</option>
                                        <option value="Vosges">Vosges</option>
                                        <option value="Yonne">Yonne</option>
                                        <option value="Territoire de Belfort">Territoire de Belfort</option>
                                        <option value="Essonne">Essonne</option>
                                        <option value="Hauts-de-Seine">Hauts-de-Seine</option>
                                        <option value="Seine-Saint-Denis">Seine-Saint-Denis</option>
                                        <option value="Val-de-Marne">Val-de-Marne</option>
                                        <option value="Val-d'Oise">Val-d'Oise</option>
                                    </select>
                                </div>

                                </div>
                        <div class="col-md-4 mb-3">
                            <label for="guests" class="form-label" style="font-weight: 500; color: #333;">Number of Guests</label>
                            <select name="NoOfGuests" id="guests" class="form-select form-control">
                                <option value="">Any</option>
                                <option value="1">1+</option>
                                <option value="2">2+</option>
                                <option value="4">4+</option>
                                <option value="6">6+</option>
                                <option value="8">8+</option>
                                <option value="10">10+</option>
                            </select>
                        </div>

                        <!-- Number of Bedrooms -->
                        <div class="col-md-4 mb-3">
                            <label for="bedrooms" class="form-label" style="font-weight: 500; color: #333;">Bedrooms</label>
                            <select name="NoOfBedrooms" id="bedrooms" class="form-select form-control">
                                <option value="">Any</option>
                                <option value="1">1+</option>
                                <option value="2">2+</option>
                                <option value="3">3+</option>
                                <option value="4">4+</option>
                                <option value="5">5+</option>
                            </select>
                        </div>

                        <!-- Number of Bathrooms -->
                        <div class="col-md-4 mb-3">
                            <label for="bathrooms" class="form-label" style="font-weight: 500; color: #333;">Bathrooms</label>
                            <select name="NoOfBathrooms" id="bathrooms" class="form-select form-control">
                                <option value="">Any</option>
                                <option value="1">1+</option>
                                <option value="2">2+</option>
                                <option value="3">3+</option>
                                <option value="4">4+</option>
                            </select>
                        </div>


                        <div class="col-md-4 mb-3">
                            <div class="form-group">
                            <label for="ShowMoreFilters" class="form-label "style="font-weight: 500; color: #333;">More Filters</label>
                            <input type="checkbox" data-bs-toggle="collapse" id="ShowMoreFilters" href="#moreFilters" role="button" aria-expanded="false" aria-controls="moreFilters" style="margin-left:10px; cursor: pointer;">  
                            <label for="ShowMoreFilters" class="form-label "style="font-weight: 500; color: #333;">Show/Hide  More Filters     </label>

                    </div>
                        </div>
                            <div class="collapse mt-3" id="moreFilters">        

                    <div class="row mt-3">
                        <div class="col-12">
                            <label class="form-label" style="font-weight: 500; color: #333; margin-bottom: 15px;">Amenities</label>
                        </div>
                        
                        <!-- WiFi Available -->
                        <div class="col-md-6 col-lg-4 mb-3">
                            <div class="form-check" style="padding: 10px; background: #f8f9fa; border-radius: 5px;">
                                <input class="form-check-input" type="checkbox" name="WifiAvailable" value="Yes" id="wifi">
                                <label class="form-check-label" for="wifi" style="cursor: pointer;">
                                    <i class="fa fa-wifi text-primary"></i> WiFi Available
                                </label>
                            </div>
                        </div>

                        <!-- Air Conditioning -->
                        <div class="col-md-6 col-lg-4 mb-3">
                            <div class="form-check" style="padding: 10px; background: #f8f9fa; border-radius: 5px;">
                                <input class="form-check-input" type="checkbox" name="AirConditioning" value="Yes" id="aircon">
                                <label class="form-check-label" for="aircon" style="cursor: pointer;">
                                    <i class="fa fa-snowflake-o text-primary"></i> Air Conditioning
                                </label>
                            </div>
                        </div>

                        <!-- Heated Private Pool -->
                        <div class="col-md-6 col-lg-4 mb-3">
                            <div class="form-check" style="padding: 10px; background: #f8f9fa; border-radius: 5px;">
                                <input class="form-check-input" type="checkbox" name="HeatedPrivatePool" value="Yes" id="heatedpool">
                                <label class="form-check-label" for="heatedpool" style="cursor: pointer;">
                                    <i class="fa fa-fire text-danger"></i> Heated Private Pool
                                </label>
                            </div>
                        </div>

                        <!-- Private Pool -->
                        <div class="col-md-6 col-lg-4 mb-3">
                            <div class="form-check" style="padding: 10px; background: #f8f9fa; border-radius: 5px;">
                                <input class="form-check-input" type="checkbox" name="PrivatePool" value="Yes" id="pool">
                                <label class="form-check-label" for="pool" style="cursor: pointer;">
                                    <i class="fa fa-tint text-info"></i> Private Pool
                                </label>
                            </div>
                        </div>

                        <!-- Soaking Tub -->
                        <div class="col-md-6 col-lg-4 mb-3">
                            <div class="form-check" style="padding: 10px; background: #f8f9fa; border-radius: 5px;">
                                <input class="form-check-input" type="checkbox" name="SoakingTub" value="Yes" id="tub">
                                <label class="form-check-label" for="tub" style="cursor: pointer;">
                                    <i class="fa fa-bath text-success"></i> Soaking Tub
                                </label>
                            </div>
                        </div>
                    </div>
                            </div>
                    </div>
                    <div class="row mt-4">
                        <div class="col-12 text-center">
                            <button type="submit" class="boxed-btn3" style="padding: 15px 50px; font-size: 16px;">
                                <i class="fa fa-search"></i> Search Properties
                            </button>
                            <button type="reset" class="boxed-btn3-line ml-3" style="padding: 15px 50px; font-size: 16px;">
                                <i class="fa fa-refresh"></i> Clear Filters
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<br>
<br>

  <div class="houses_area">
        <div class="container">
            <div class="row">
                <div class="col-xl-12">
                    <div class="section_title text-center mb-50">
                        <h3>Featured Premium Properties <span class="badge" style="background: linear-gradient(135deg, #1F3BB3 0%, #2a52d6 100%); color: white; font-size: 0.5em; padding: 8px 16px; border-radius: 25px; vertical-align: middle; box-shadow: 0 4px 6px rgba(31, 59, 179, 0.3);">PREMIUM</span></h3>
                        <p style="font-size: 16px; color: #666; margin-top: 15px;">Handpicked luxury homes with exclusive amenities and prime locations</p>
                        <br><br>
                    </div>
                </div>
            </div>
            <div class="row">
                @forelse($Premiumhouses as $house)
                <div class="col-xl-4 col-lg-4 col-md-6 mb-4">
                    <div class="single_house">
                        <div class="house_thumb">
                             <a href="{{ route('houses.show', $house->KeyWord) }}">
                            @if($house->photos->count() > 0)
                                <img src="{{ asset('storage/' .  $house->photos->first()->Photo) }}" alt="{{ $house->Title }}" style="width: 100%; height: 250px; object-fit: cover;">
                            @else
                                <img src="{{ asset('img/rooms/1.png') }}" alt="{{ $house->Title }}" style="width: 100%; height: 250px; object-fit: cover;">
                            @endif
                             </a>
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
                        <h4>No Premium Properties Available Right Now</h4>
                        <p>We're currently updating our premium collection. Check out our other amazing properties below!</p>
                    </div>
                </div>
                @endforelse
            </div>
        </div>
    </div>
            <br>
            <br>





      <div class="houses_area">
        <div class="container">
            <div class="row">
                <div class="col-xl-12">
                    <div class="section_title text-center mb-50">
                        <h3>More Beautiful Properties</h3>
                        <p style="font-size: 16px; color: #666; margin-top: 15px;">Explore our collection of stunning vacation homes across France</p>
                        <br><br>
                    </div>
                </div>
            </div>
            <div class="row">
                @forelse($houses as $house)
                <div class="col-xl-4 col-lg-4 col-md-6 mb-4">
                    <div class="single_house">
                        <div class="house_thumb">
                            <a href="{{ route('houses.show', $house->KeyWord) }}">
                            @if($house->photos->count() > 0)
                                <img src="{{ asset('storage/' .  $house->photos->first()->Photo) }}" alt="{{ $house->Title }}" style="width: 100%; height: 250px; object-fit: cover;">
                            @else
                                <img src="{{ asset('img/rooms/1.png') }}" alt="{{ $house->Title }}" style="width: 100%; height: 250px; object-fit: cover;">
                            @endif
                            </a>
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
                        <h4>More Properties Coming Soon</h4>
                        <p>We're constantly adding new properties to our collection. Please check back soon or contact us to learn about upcoming listings.</p>
                    </div>
                </div>
                @endforelse
            </div>
        </div>
    </div>
            <br>
            <br>

            
    <div class="row" style="width: 100%; margin:0px; padding:0px; background-color:#f5f5f5;">
        <div class="col-xl-12 col-12" style=" padding:50px; text-align: center; background-color:#f5f5f5;width:100%; box-sizing: border-box;">
            <h2 style="font-weight:bold; font-size:55px; font-family: sans-serif; margin-bottom: 30px;">Why Choose Us</h2>
            <p class="mt-4 text-lg mx-auto" style="font-size:20px; max-width:900px; line-height: 1.8;">We're passionate about creating exceptional vacation experiences. Our carefully selected properties combine luxury amenities with authentic French charm. From the moment you book until your departure, we're dedicated to ensuring your stay is nothing short of perfect. Enjoy personalized service, pristine accommodations, and memories that will last a lifetime.</p>
        </div>
    </div>
    <br><br>
    <!-- footer -->
    @include('components.footer')
    <!-- footer end-->

    <!-- link that opens popup -->



</body>
@include('components.js')

</html>
