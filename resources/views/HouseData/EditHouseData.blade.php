<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Edit House Data</title>
    @include('components.css')
</head>
<style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f8f9fa;
        margin: 0;
        padding: 0;
    }
    .header-area{
        margin-bottom: 20px;
        background-color: #000;
    }
    .logo-img{
        margin-left: auto;
        margin-right: auto;
        padding: 10px;
    }
</style>
<body>

    @if (Auth()->user()->is_admin == 1)
        @include('components.Adminheader')
    @else

@include('components.Usersheader')
    @endif
<div class="container mt-5 mb-5" style="position: relative; top:15vh; max-width: 600px; background-color: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);">

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

    <h2 class="mb-4">Edit House Data</h2>
    <form action="{{ route('house.update', $house->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="form-group mb-3">
            <label for="title">Title</label>
            <input type="text" class="form-control" id="title" name="Title" value="{{ old('Title', $house->Title) }}" required>
        </div>

        <div class="form-group mb-3">
            <label for="subtitle">Sub Title</label>
            <input type="text" class="form-control" id="subtitle" name="SubTitle" value="{{ old('SubTitle', $house->SubTitle) }}" required>
        </div>

        <div class="form-group mb-3">
            <label for="description">Description</label>
            <textarea class="form-control" id="description" name="Description" rows="4" required>{{ old('Description', $house->Description) }}</textarea>
        </div>

        <h5 class="mt-4 mb-3">Date Prices</h5>
        <div id="datePricesContainer">
            @foreach($datePrices as $index => $datePrice)
            <div class="row mb-3">
                <div class="col-3">
                    <div class="form-group mb-3">
                        <label for="date">Date</label>
                        <input type="date" class="form-control" name="Date[]" value="{{ $datePrice->start_date }}" required>
                    </div>
                </div>
                <div class="col-3">
                    <div class="form-group mb-3">
                        <label for="price">Price of the Date</label>
                        <input type="number" class="form-control" name="Price[]" value="{{ $datePrice->price }}" required>
                    </div>
                </div>
                <div class="col-3">
                    <div class="form-group mb-3" style="margin-top:32px;">
                        @if($index === 0)
                        <button type="button" class="btn btn-success" id="addDatePriceBtn">+</button>
                        @else
                        <button type="button" class="btn btn-danger removeDatePriceBtn">-</button>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach

            @if(count($datePrices) === 0)
            <div class="row mb-3">
                <div class="col-3">
                    <div class="form-group mb-3">
                        <label for="date">Date</label>
                        <input type="date" class="form-control" name="Date[]" required>
                    </div>
                </div>
                <div class="col-3">
                    <div class="form-group mb-3">
                        <label for="price">Price of the Date</label>
                        <input type="number" class="form-control" name="Price[]" required>
                    </div>
                </div>
                <div class="col-3">
                    <div class="form-group mb-3" style="margin-top:32px;">
                        <button type="button" class="btn btn-success" id="addDatePriceBtn">+</button>
                    </div>
                </div>
            </div>
            @endif
        </div>

        <div class="form-group mb-3">
            <label for="location">City</label>
            <input type="text" class="form-control" placeholder="City" id="City" name="City" value="{{ old('City', $house->City) }}" required>
        </div>

        <div class="form-group mb-3">
            <label for="location">Address</label>
            <input type="text" class="form-control" placeholder="google maps link" id="Address" name="Address" value="{{ old('Address', $house->Address) }}" required>
        </div>

        <div class="form-group mb-3">
            <label for="location">Postal code</label>
            <input type="text" class="form-control" placeholder="Postal code" id="Postal_code" name="Postal_code" value="{{ old('Postal_code', $house->Postal_code) }}" required>
        </div>

        <div class="form-group mb-3">
            <label for="location">Location</label>
            <input type="text" class="form-control" placeholder="latitude and longitude" id="location" name="Location" value="{{ old('Location', $house->Location) }}" required>
        </div>

        <div class="form-group mb-3">
            <label for="bedrooms">Bedrooms</label>
            <input type="number" min="0" class="form-control" id="bedrooms" name="NoOfBedrooms" value="{{ old('NoOfBedrooms', $house->NoOfBedrooms) }}" required>
        </div>

        <div class="form-group mb-3">
            <label for="guests">No of guests</label>
            <input type="number" min="0" class="form-control" id="guests" name="NoOfGuests" value="{{ old('NoOfGuests', $house->NoOfGuests) }}" required>
        </div>

        <div class="form-group mb-3">
            <label for="bathrooms">Bathrooms</label>
            <input type="number" min="0" class="form-control" id="bathrooms" name="NoOfBathrooms" value="{{ old('NoOfBathrooms', $house->NoOfBathrooms) }}" required>
        </div>

        <div class="form-group mb-3">
            <label for="wifiavailable">Wifi-Available</label>
            <select class="form-select" aria-label="Default select example" id="wifiavailable" name="WifiAvailable">
                <option value="Yes" {{ old('WifiAvailable', $house->WifiAvailable) == 'Yes' ? 'selected' : '' }}>Yes</option>
                <option value="No" {{ old('WifiAvailable', $house->WifiAvailable) == 'No' ? 'selected' : '' }}>No</option>
            </select>
        </div>

        <div class="form-group mb-3">
            <label for="airconditioning">Air-Conditioning</label>
            <select class="form-select" aria-label="Default select example" id="airconditioning" name="AirConditioning">
                <option value="Yes" {{ old('AirConditioning', $house->AirConditioning) == 'Yes' ? 'selected' : '' }}>Yes</option>
                <option value="No" {{ old('AirConditioning', $house->AirConditioning) == 'No' ? 'selected' : '' }}>No</option>
            </select>
        </div>

        <div class="form-group mb-3">
            <label for="heatedprivatepool">Heated Private Pool</label>
            <select class="form-select" aria-label="Default select example" id="heatedprivatepool" name="HeatedPrivatePool">
                <option value="Yes" {{ old('HeatedPrivatePool', $house->HeatedPrivatePool) == 'Yes' ? 'selected' : '' }}>Yes</option>
                <option value="No" {{ old('HeatedPrivatePool', $house->HeatedPrivatePool) == 'No' ? 'selected' : '' }}>No</option>
            </select>
        </div>

        <div class="form-group mb-3">
            <label for="privatepool">Private Pool</label>
            <select class="form-select" aria-label="Default select example" id="privatepool" name="PrivatePool">
                <option value="Yes" {{ old('PrivatePool', $house->PrivatePool) == 'Yes' ? 'selected' : '' }}>Yes</option>
                <option value="No" {{ old('PrivatePool', $house->PrivatePool) == 'No' ? 'selected' : '' }}>No</option>
            </select>
        </div>

        <div class="form-group mb-3">
            <label for="soakingtub">Soaking Tub</label>
            <select class="form-select" aria-label="Default select example" id="soakingtub" name="SoakingTub">
                <option value="Yes" {{ old('SoakingTub', $house->SoakingTub) == 'Yes' ? 'selected' : '' }}>Yes</option>
                <option value="No" {{ old('SoakingTub', $house->SoakingTub) == 'No' ? 'selected' : '' }}>No</option>
            </select>
        </div>

                            <div class="form-group mb-3">
            <label for="dogs">Dogs Allowed</label>
          <select class="form-select" aria-label="Default select example" id="dogs" name="DogsAllowed">
  <option selected disabled>Open this select menu</option>
  <option value="Yes" {{ old('DogsAllowed', $house->DogsAllowed) == 'Yes' ? 'selected' : '' }}>Yes</option>
  <option value="No" {{ old('DogsAllowed', $house->DogsAllowed) == 'No' ? 'selected' : '' }}>No</option>
</select>
        </div>

        <div class="form-group mb-3">
            <label for="photos">Main Photo (Optional - leave empty to keep current)</label>
            <input type="file" class="form-control" id="photos" name="main_photo">
            @if($house->photos->first())
            <small class="text-muted">Current main photo: {{ basename($house->photos->first()->Photo) }}</small>
            @endif
        </div>

        <div class="form-group mb-3">
            <label for="photos">Additional Photos (Optional - leave empty to keep current)</label>
            <input type="file" class="form-control" id="photos" name="photos[]" multiple>
            @if($house->photos->count() > 1)
            <small class="text-muted">Current additional photos: {{ $house->photos->count() - 1 }} photo(s)</small>
            @endif
        </div>

        <button type="submit" class="btn btn-primary">Update House Data</button>
        <a href="{{ url()->previous() }}" class="btn btn-secondary">Cancel</a>
    </form>

</div>
<br>
<br>
<br>
<br>
<br>
<br>
@include('components.js')
</body>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const addDatePriceBtn = document.getElementById('addDatePriceBtn');
        const datePricesContainer = document.getElementById('datePricesContainer');

        if (addDatePriceBtn) {
            addDatePriceBtn.addEventListener('click', function() {
                const container = document.createElement('div');
                container.classList.add('row', 'mb-3');

                container.innerHTML = `
                    <div class="col-3">
                        <div class="form-group mb-3">
                            <label for="date">Date</label>
                            <input type="date" class="form-control" name="Date[]" required>
                        </div>
                    </div>
                    <div class="col-3">
                        <div class="form-group mb-3">
                            <label for="price">Price of the Date</label>
                            <input type="number" class="form-control" name="Price[]" required>
                        </div>
                    </div>
                    <div class="col-3">
                        <div class="form-group mb-3" style="margin-top:32px;">
                            <button type="button" class="btn btn-danger removeDatePriceBtn">-</button>
                        </div>
                    </div>
                `;

                datePricesContainer.appendChild(container);
                attachRemoveListener(container.querySelector('.removeDatePriceBtn'));
            });
        }

        function attachRemoveListener(button) {
            button.addEventListener('click', function() {
                button.closest('.row').remove();
            });
        }

        // Attach listeners to existing remove buttons
        document.querySelectorAll('.removeDatePriceBtn').forEach(function(button) {
            attachRemoveListener(button);
        });
    });
</script>
</html>
