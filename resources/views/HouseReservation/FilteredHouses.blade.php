<!doctype html>
<html class="no-js" lang="zxx">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Filtered Properties - Luxury Vacation Homes</title>
    <meta name="description" content="Browse filtered vacation homes in France">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('img/favicon.png') }}">

    @include('components.css')
</head>

<style>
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

    .filter-tag {
        display: inline-block;
        background: #1F3BB3;
        color: white;
        padding: 8px 15px;
        border-radius: 20px;
        margin: 5px;
        font-size: 14px;
    }
</style>

<body>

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

<div class="bradcam_area breadcam_bg">
    <div class="container">
        <div class="row">
            <div class="col-xl-12">
                <div class="bradcam_text text-center">
                    <h3>Filtered Properties</h3>
                    <p style="color: white; font-size: 18px;">{{ $filteredHouses->count() }} properties match your criteria</p>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container mt-5 mb-5">
    <div class="row mb-4">
        <div class="col-12">
            <div style="background: #f8f9fa; padding: 20px; border-radius: 8px;">
                <h5 style="margin-bottom: 15px;">Active Filters:</h5>
                @if(!empty($filters['NoOfGuests']))
                    <span class="filter-tag"><i class="fa fa-users"></i> {{ $filters['NoOfGuests'] }}+ Guests</span>
                @endif
                @if(!empty($filters['NoOfBedrooms']))
                    <span class="filter-tag"><i class="fa fa-bed"></i> {{ $filters['NoOfBedrooms'] }}+ Bedrooms</span>
                @endif
                @if(!empty($filters['NoOfBathrooms']))
                    <span class="filter-tag"><i class="fa fa-bath"></i> {{ $filters['NoOfBathrooms'] }}+ Bathrooms</span>
                @endif
                @if(!empty($filters['WifiAvailable']))
                    <span class="filter-tag"><i class="fa fa-wifi"></i> WiFi</span>
                @endif
                @if(!empty($filters['AirConditioning']))
                    <span class="filter-tag"><i class="fa fa-snowflake-o"></i> Air Conditioning</span>
                @endif
                @if(!empty($filters['HeatedPrivatePool']))
                    <span class="filter-tag"><i class="fa fa-fire"></i> Heated Pool</span>
                @endif
                @if(!empty($filters['PrivatePool']))
                    <span class="filter-tag"><i class="fa fa-tint"></i> Private Pool</span>
                @endif
                @if(!empty($filters['SoakingTub']))
                    <span class="filter-tag"><i class="fa fa-bath"></i> Soaking Tub</span>
                @endif
                <a href="{{ route('houses.index') }}" class="btn btn-sm btn-outline-primary ml-3">Clear All Filters</a>
            </div>
        </div>
    </div>

    <div class="row">
        @forelse($filteredHouses as $house)
        <div class="col-xl-4 col-lg-4 col-md-6 mb-4">
            <div class="single_house">
                <div class="house_thumb">
                    <a href="{{ route('houses.show', $house->KeyWord) }}">
                        @if($house->photos->count() > 0)
                            <img src="{{ asset('storage/' .  $house->photos->first()->Photo) }}" 
                                 alt="{{ $house->Title }}" 
                                 style="width: 100%; height: 250px; object-fit: cover;">
                        @else
                            <img src="{{ asset('img/rooms/1.png') }}" 
                                 alt="{{ $house->Title }}" 
                                 style="width: 100%; height: 250px; object-fit: cover;">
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
                            <span class="badge badge-primary" style="font-size: 18px; background-color: #1F3BB3; padding: 8px 15px;">
                                {{ $house->Price }}
                            </span>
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
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="alert alert-info text-center" style="padding: 40px;">
                <h4>No Properties Found</h4>
                <p>We couldn't find any properties matching your criteria. Try adjusting your filters or <a href="{{ route('houses.index') }}">view all properties</a>.</p>
            </div>
        </div>
        @endforelse
    </div>
</div>

<br>
<br>

@include('components.footer')

</body>
@include('components.js')

</html>
