<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Add House Data</title>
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
@include('components.Adminheader')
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

    <h2 class="mb-4">Add New House Data</h2>
    <form action="/add-house-data" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="form-group mb-3">
            <label for="title">Title</label>
            <input type="text" class="form-control" id="title" name="Title" required>
        </div>

                <div class="form-group mb-3">
            <label for="subtitle">Sub Title</label>
            <input type="text" class="form-control" id="subtitle" name="SubTitle" required>
        </div>



        <div class="form-group mb-3">
            <label for="description">Description</label>
            <textarea class="form-control" id="description" name="Description" rows="4" required></textarea>
        </div>

        <div class="row mb-3">

            <div class="col-3">
                <div class="form-group mb-3">
            <label for="date"> Date</label>
            <input type="date" class="form-control" id="date" name="Date[]" required>
        </div>
            </div>

            <div class="col-3">
      <div class="form-group mb-3">
            <label for="price">Price of the Date</label>
            <input type="number" class="form-control" id="price" name="Price[]" required>
        </div>

            </div>
            <div class="col-3">
        <div class="form-group mb-3" style="margin-top:32px;">

            <button type="button" class="btn btn-success" id="addDatePriceBtn">+</button>


            </div>
            </div>
        </div>




        <div class="form-group mb-3">
            <label for="location">Location</label>
            <input type="text" class="form-control" placeholder="google maps link" id="location" name="Location" required>
        </div>
        <div class="form-group mb-3">
            <label for="bedrooms">Bedrooms</label>
            <input type="number" min="0" class="form-control" id="bedrooms" name="NoOfBedrooms" required>
        </div>
                <div class="form-group mb-3">
            <label for="guests">No of guests</label>
            <input type="number" min="0" class="form-control" id="guests" name="NoOfGuests" required>
        </div>
        <div class="form-group mb-3">
            <label for="bathrooms">Bathrooms</label>
            <input type="number" min="0" class="form-control" id="bathrooms" name="NoOfBathrooms" required>
        </div>

                <div class="form-group mb-3">
            <label for="wifiavailable">Wifi-Available</label>
          <select class="form-select" aria-label="Default select example" id="wifiavailable" name="WifiAvailable">
  <option selected disabled>Open this select menu</option>
  <option value="Yes">Yes</option>
  <option value="No">No</option>
</select>
        </div>

    <div class="form-group mb-3">
            <label for="airconditioning">Air-Conditioning</label>
          <select class="form-select" aria-label="Default select example" id="airconditioning" name="AirConditioning">
  <option selected disabled>Open this select menu</option>
  <option value="Yes">Yes</option>
  <option value="No">No</option>
</select>
        </div>


    <div class="form-group mb-3">
            <label for="heatedprivatepool">Heated Private Pool</label>
          <select class="form-select" aria-label="Default select example" id="heatedprivatepool" name="HeatedPrivatePool">
  <option selected disabled>Open this select menu</option>
  <option value="Yes">Yes</option>
  <option value="No">No</option>
</select>
        </div>


    <div class="form-group mb-3">
            <label for="privatepool">Private Pool</label>
          <select class="form-select" aria-label="Default select example" id="privatepool" name="PrivatePool">
  <option selected disabled>Open this select menu</option>
  <option value="Yes">Yes</option>
  <option value="No">No</option>
</select>
        </div>

            <div class="form-group mb-3">
            <label for="soakingtub">Soaking Tub</label>
          <select class="form-select" aria-label="Default select example" id="soakingtub" name="SoakingTub">
  <option selected disabled>Open this select menu</option>
  <option value="Yes">Yes</option>
  <option value="No">No</option>
</select>
        </div>



        <div class="form-group mb-3">
            <label for="photos">Main Photo</label>
            <input type="file" class="form-control" id="photos" name="main_photo"  required>
        </div>

        <div class="form-group mb-3">
            <label for="photos">Photos</label>
            <input type="file" class="form-control" id="photos" name="photos[]" multiple required>
        </div>



        <button type="submit" class="btn btn-primary">Add House Data</button>
    </form>


</div>
    <br>
    <br>
    <br>    <br>
    <br>
    <br>
@include('components.js')
</body>
<script>

    addDatePriceBtn = document.getElementById('addDatePriceBtn');
    addDatePriceBtn.addEventListener('click', function() {
        const container = document.createElement('div');
        container.classList.add('row', 'mb-3');

        container.innerHTML = `
            <div class="col-3">
                <div class="form-group mb-3">
            <label for="date"> Date</label>
            <input type="date" class="form-control" id="date" name="Date[]" required>
        </div>
            </div>

            <div class="col-3">
                <div class="form-group mb-3">
            <label for="end_date">Price of the Date</label>
                    <input type="number" class="form-control" name="Price[]" required>
                </div>
            </div>
            <div class="col-3">
                <div class="form-group mb-3" >
                    <button type="button" class="btn btn-danger " id="removeDatePriceBtn">-</button>
                </div>
            </div>
             </div>
        `;
        const removeDatePriceBtn = container.querySelector('#removeDatePriceBtn');
        removeDatePriceBtn.addEventListener('click', function() {
            container.remove();
        });
        addDatePriceBtn.parentNode.parentNode.after(container);
    });
</script>
</html>
