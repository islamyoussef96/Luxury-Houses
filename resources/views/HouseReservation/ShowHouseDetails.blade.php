<!doctype html>
<html class="no-js" lang="zxx">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>{{ $house->Title }} - Montana</title>
    <meta name="description" content="{{ $house->Description }}">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('img/favicon.png') }}">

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
                        <h3>{{ $house->Title }}</h3>
                        @if($house->SubTitle)
                            <p>{{ $house->SubTitle }}</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- bradcam_area_end  -->

    <!-- house_details_area_start  -->
    <div class="house_details_area">
        <div class="container">
            <div class="row">
                <div class="col-xl-8 col-lg-8">
                    <!-- Main Image -->
                    <div class="house_main_image mb-4">
                        @if($house->photos->count() > 0)
                            <img src="{{ asset('storage/' . str_replace('public/', '', $house->photos->first()->Photo)) }}"
                                 alt="{{ $house->Title }}"
                                 style="width: 100%; height: 500px; object-fit: cover; border-radius: 10px;">
                        @else
                            <img src="{{ asset('img/rooms/1.png') }}"
                                 alt="{{ $house->Title }}"
                                 style="width: 100%; height: 500px; object-fit: cover; border-radius: 10px;">
                        @endif
                    </div>

                    <!-- Photo Gallery -->
                    @if($house->photos->count() > 1)
                        <div class="photo_gallery mb-4">
                            <h4 class="mb-3">Photo Gallery</h4>
                            <div class="row">
                                @foreach($house->photos as $photo)
                                    <div class="col-md-4 col-sm-6 mb-3">
                                        <img src="{{ url('storage/' . str_replace('public/', '', $photo->Photo)) }}"
                                             alt="{{ $photo->PhotoDescription }}"
                                             class="gallery-image"
                                             style="width: 100%; height: 200px; object-fit: cover; border-radius: 8px; cursor: pointer;">

                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- Description -->
                    <div class="house_description mb-4">
                        <h4 class="mb-3">Description</h4>
                        <p>{{ $house->Description }}</p>
                    </div>

                    @if($datePrices->count() > 0)
                        <div class="house_description    mb-4">
                            <h4 class="mb-3">Date Prices</h4>
                            <ul>
                                @foreach($datePrices as $datePrice)
                                    <li>{{ $datePrice->start_date }}: ${{ $datePrice->price }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- Property Details -->
                    <div class="property_details mb-4">
                        <h4 class="mb-3">Property Details</h4>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <div class="detail_item">
                                    <i class="fa fa-users"></i>
                                    <strong>Guests:</strong> {{ $house->NoOfGuests }} people
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="detail_item">
                                    <i class="fa fa-bed"></i>
                                    <strong>Bedrooms:</strong> {{ $house->NoOfBedrooms }}
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="detail_item">
                                    <i class="fa fa-bath"></i>
                                    <strong>Bathrooms:</strong> {{ $house->NoOfBathrooms }}
                                </div>
                            </div>
                            @if($house->BedType)
                                <div class="col-md-6 mb-3">
                                    <div class="detail_item">
                                        <i class="fa fa-bed"></i>
                                        <strong>Bed Type:</strong> {{ $house->BedType }}
                                    </div>
                                </div>
                            @endif
                            @if($house->Location)
                                <div class="col-md-6 mb-3">
                                    <div class="detail_item">
                                        <i class="fa fa-map-marker"></i>
                                        <strong>Location:</strong> {{ $house->Location }}
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Amenities -->
                    <div class="amenities_section mb-4">
                        <h4 class="mb-3">Amenities</h4>
                        <div class="row">
                            @if($house->WifiAvailable == 'Yes' || $house->WifiAvailable == '1')
                                <div class="col-md-6 mb-2">
                                    <div class="amenity_item">
                                        <i class="fa fa-check-circle text-success"></i> WiFi Available
                                    </div>
                                </div>
                            @endif
                            @if($house->AirConditioning == 'Yes' || $house->AirConditioning == '1')
                                <div class="col-md-6 mb-2">
                                    <div class="amenity_item">
                                        <i class="fa fa-check-circle text-success"></i> Air Conditioning
                                    </div>
                                </div>
                            @endif
                            @if($house->HeatedPrivatePool == 'Yes' || $house->HeatedPrivatePool == '1')
                                <div class="col-md-6 mb-2">
                                    <div class="amenity_item">
                                        <i class="fa fa-check-circle text-success"></i> Heated Private Pool
                                    </div>
                                </div>
                            @endif
                            @if($house->PrivatePool == 'Yes' || $house->PrivatePool == '1')
                                <div class="col-md-6 mb-2">
                                    <div class="amenity_item">
                                        <i class="fa fa-check-circle text-success"></i> Private Pool
                                    </div>
                                </div>
                            @endif
                            @if($house->SoakingTub == 'Yes' || $house->SoakingTub == '1')
                                <div class="col-md-6 mb-2">
                                    <div class="amenity_item">
                                        <i class="fa fa-check-circle text-success"></i> Soaking Tub
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="col-xl-4 col-lg-4">
                    <div class="booking_sidebar">
                        <!-- Price Box -->
                        @if($house->Price)
                            <div class="price_box mb-4">
                                <h3>{{ $house->Price }}</h3>
                                <p class="text-muted">per night</p>
                            </div>
                        @endif

                        <!-- Booking Form -->
                        <div class="booking_form mb-4" style="background-color: #fff; position: relative; top: 15vh;">
                            <h4 class="mb-3">Book This Property</h4>
                            <form action="#" method="POST">
                                @csrf
                                <div class="form-group mb-3">
                                    <label>Check In</label>
                                    <input type="text" id="datepicker" class="form-control" placeholder="Check in date">
                                </div>
                                <div class="form-group mb-3">
                                    <label>Check Out</label>
                                    <input type="text" id="datepicker2" class="form-control" placeholder="Check out date">
                                </div>

                                <button type="submit" class="boxed-btn3 w-100">Check Availability</button>
                            </form>
                        </div>

                        <!-- Contact Info -->
                        {{-- <div class="contact_info mt-4">
                            <h5 class="mb-3">Need Help?</h5>
                            <p><i class="fa fa-phone"></i> +1 234 567 8900</p>
                            <p><i class="fa fa-envelope"></i> info@montana.com</p>
                        </div> --}}

                        <!-- Back to List -->


                        <div class="mt-4" style="background-color: #fff; position: relative; top: 15vh;">
                            <a href="#" class="boxed-btn3-line w-100 d-block text-center "  data-bs-toggle="modal" data-bs-target="#HouseReservationModal">
                                <i class="fa fa-book"></i>
                            Book Now
                            </a>
                        </div>

                        <div class="mt-4" style="background-color: #fff; position: relative; top: 15vh;">
                            <a href="{{ route('houses.index') }}" class="boxed-btn3-line w-100 d-block text-center">
                                <i class="fa fa-arrow-left"></i> Back to All Houses
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- house_details_area_end  -->



<div class="modal fade" id="HouseReservationModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="HouseReservationModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header" style="background: linear-gradient(135deg, #1F3BB3 0%, #2948c7 100%); color: white;">
        <h1 class="modal-title fs-5" id="HouseReservationModalLabel">
            <i class="fa fa-calendar-check-o"></i> Reserve {{ $house->Title }}
        </h1>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="{{ route('house.reservation.store') }}" method="POST">
        @csrf
        <input type="hidden" name="housedata_id" value="{{ $house->id }}">

        <div class="modal-body">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fa fa-check-circle"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Please fix the following errors:</strong>
                    <ul class="mb-0 mt-2">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="First_Name" class="form-label">
                        <i class="fa fa-user"></i> First Name <span class="text-danger">*</span>
                    </label>
                    <input type="text"
                           class="form-control @error('First_Name') is-invalid @enderror"
                           id="First_Name"
                           name="First_Name"
                           value="{{ old('First_Name') }}"
                           placeholder="Enter your first name"
                           required>
                    @error('First_Name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="Last_Name" class="form-label">
                        <i class="fa fa-user"></i> Last Name <span class="text-danger">*</span>
                    </label>
                    <input type="text"
                           class="form-control @error('Last_Name') is-invalid @enderror"
                           id="Last_Name"
                           name="Last_Name"
                           value="{{ old('Last_Name') }}"
                           placeholder="Enter your last name"
                           required>
                    @error('Last_Name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="Email" class="form-label">
                        <i class="fa fa-envelope"></i> Email Address <span class="text-danger">*</span>
                    </label>
                    <input type="email"
                           class="form-control @error('Email') is-invalid @enderror"
                           id="Email"
                           name="Email"
                           value="{{ old('Email') }}"
                           placeholder="your.email@example.com"
                           required>
                    @error('Email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="PhoneNumber" class="form-label">
                        <i class="fa fa-phone"></i> Phone Number <span class="text-danger">*</span>
                    </label>
                    <input type="tel"
                           class="form-control @error('PhoneNumber') is-invalid @enderror"
                           id="PhoneNumber"
                           name="PhoneNumber"
                           value="{{ old('PhoneNumber') }}"
                           placeholder="+1 234 567 8900"
                           required>
                    @error('PhoneNumber')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="start_date" class="form-label">
                        <i class="fa fa-calendar"></i> Check-In Date <span class="text-danger">*</span>
                    </label>
                    <input type="date"
                           class="form-control @error('start_date') is-invalid @enderror"
                           id="start_date"
                           name="start_date"
                           value="{{ old('start_date') }}"
                           min="{{ date('Y-m-d') }}"
                           required>
                    @error('start_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="end_date" class="form-label">
                        <i class="fa fa-calendar"></i> Check-Out Date <span class="text-danger">*</span>
                    </label>
                    <input type="date"
                           class="form-control @error('end_date') is-invalid @enderror"
                           id="end_date"
                           name="end_date"
                           value="{{ old('end_date') }}"
                           min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                           required>
                    @error('end_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="row">
                <div class="col-md-12 mb-3">
                    <label for="number_of_guests" class="form-label">
                        <i class="fa fa-users"></i> Number of Guests <span class="text-danger">*</span>
                    </label>
                    <select class="form-control @error('number_of_guests') is-invalid @enderror"
                            id="number_of_guests"
                            name="number_of_guests"
                            required>
                        <option value="">Select number of guests</option>
                        @for($i = 1; $i <= $house->NoOfGuests; $i++)
                            <option value="{{ $i }}" {{ old('number_of_guests') == $i ? 'selected' : '' }}>
                                {{ $i }} {{ $i == 1 ? 'Guest' : 'Guests' }}
                            </option>
                        @endfor
                    </select>
                    <small class="text-muted">Maximum capacity: {{ $house->NoOfGuests }} guests</small>
                    @error('number_of_guests')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="row">
                <div class="col-md-12 mb-3">
                    <label for="Comments" class="form-label">
                        <i class="fa fa-comment"></i> Special Requests / Comments
                    </label>
                    <textarea class="form-control @error('Comments') is-invalid @enderror"
                              id="Comments"
                              name="Comments"
                              rows="4"
                              placeholder="Any special requests or additional information...">{{ old('Comments') }}</textarea>
                    @error('Comments')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="alert alert-info">
                <i class="fa fa-info-circle"></i>
                <strong>Note:</strong> Your reservation request will be reviewed by our team. We will contact you shortly to confirm availability and finalize your booking.
            </div>
        </div>

        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                <i class="fa fa-times"></i> Cancel
            </button>
            <button type="submit" class="btn btn-primary" style="background: #1F3BB3; border-color: #1F3BB3;">
                <i class="fa fa-paper-plane"></i> Submit Reservation
            </button>
        </div>
      </form>
    </div>
  </div>
</div>


    <!-- footer -->
    @include('components.footer')
    <!-- footer end-->

</body>
@include('components.js')

<style>
    .house_details_area {
        padding: 80px 0;
        background: #f8f9fa;
    }

    .house_main_image {
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    }

    .photo_gallery h4,
    .house_description h4,
    .property_details h4,
    .amenities_section h4 {
        color: #1F3BB3;
        font-size: 24px;
        font-weight: 600;
    }

    .gallery-image {
        transition: transform 0.3s ease;
    }

    .gallery-image:hover {
        transform: scale(1.05);
    }

    .detail_item {
        padding: 15px;
        background: #fff;
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    }

    .detail_item i {
        color: #1F3BB3;
        margin-right: 10px;
        font-size: 18px;
    }

    .amenity_item {
        padding: 10px;
        background: #fff;
        border-radius: 5px;
        margin-bottom: 10px;
    }

    .amenity_item i {
        margin-right: 10px;
        font-size: 16px;
    }

    .booking_sidebar {
        position: sticky;
        top: 20px;
    }

    .price_box {
        background: linear-gradient(135deg, #1F3BB3 0%, #2948c7 100%);
        color: #fff;
        padding: 30px;
        border-radius: 10px;
        text-align: center;
        box-shadow: 0 5px 20px rgba(31, 59, 179, 0.3);
    }

    .price_box h3 {
        font-size: 36px;
        margin-bottom: 5px;
        color: #fff;
    }

    .booking_form {
        background: #fff;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    }

    .booking_form h4 {
        color: #1F3BB3;
        font-size: 20px;
    }

    .booking_form .form-control {
        border: 1px solid #ddd;
        padding: 12px;
        border-radius: 5px;
    }

    .booking_form label {
        font-weight: 600;
        color: #333;
        margin-bottom: 8px;
    }

    .contact_info {
        background: #fff;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    }

    .contact_info h5 {
        color: #1F3BB3;
        margin-bottom: 15px;
    }

    .contact_info p {
        margin-bottom: 10px;
        color: #555;
    }

    .contact_info i {
        color: #1F3BB3;
        margin-right: 10px;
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

    /* Modal Form Styling */
    .modal-body {
        max-height: 70vh;
        overflow-y: auto;
    }

    .modal-body .form-label {
        font-weight: 600;
        color: #333;
        margin-bottom: 8px;
    }

    .modal-body .form-control {
        border: 1px solid #ddd;
        padding: 12px;
        border-radius: 5px;
        transition: border-color 0.3s ease;
    }

    .modal-body .form-control:focus {
        border-color: #1F3BB3;
        box-shadow: 0 0 0 0.2rem rgba(31, 59, 179, 0.25);
    }

    .modal-body .invalid-feedback {
        display: block;
        font-size: 0.875rem;
    }

    .modal-body .is-invalid {
        border-color: #dc3545;
    }

    .modal-body .alert {
        border-radius: 8px;
    }

    .modal-footer .btn {
        padding: 10px 25px;
        font-weight: 600;
        border-radius: 5px;
    }
</style>

<script>
    // Auto-open modal if there are validation errors or success message
    @if($errors->any() || session('success'))
        document.addEventListener('DOMContentLoaded', function() {
            var myModal = new bootstrap.Modal(document.getElementById('HouseReservationModal'));
            myModal.show();
        });
    @endif

    // Date validation - ensure end date is after start date
    document.addEventListener('DOMContentLoaded', function() {
        const startDateInput = document.getElementById('start_date');
        const endDateInput = document.getElementById('end_date');

        if (startDateInput && endDateInput) {
            startDateInput.addEventListener('change', function() {
                const startDate = new Date(this.value);
                const nextDay = new Date(startDate);
                nextDay.setDate(nextDay.getDate() + 1);

                const year = nextDay.getFullYear();
                const month = String(nextDay.getMonth() + 1).padStart(2, '0');
                const day = String(nextDay.getDate()).padStart(2, '0');

                endDateInput.min = `${year}-${month}-${day}`;

                // If end date is before or equal to start date, reset it
                if (endDateInput.value && new Date(endDateInput.value) <= startDate) {
                    endDateInput.value = '';
                }
            });
        }
    });
</script>

</html>
