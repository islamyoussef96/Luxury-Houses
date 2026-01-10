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
@include('components.Usersheader')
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
            <label for="location">Address</label>
            <input type="text" class="form-control" placeholder="google maps link" id="Address" name="Address" required>
        </div>

        
        <div class="form-group mb-3">
            <label for="location">City</label>
            <input type="text" class="form-control" placeholder="City" id="City" name="City" required>
        </div>

                <div class="form-group mb-3">
            <label for="location">Postal code</label>
            <input type="text" class="form-control" placeholder="Postal code" id="Postal_code" name="Postal_code" required>
        </div>

        <div class="form-group mb-3">
            <label for="location">Location (Department)</label>
            <select class="form-select form-control" id="location" name="Location" required>
                <option selected disabled value="">Select a department</option>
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
            <label for="dogs">Dogs Allowed</label>
          <select class="form-select" aria-label="Default select example" id="dogs" name="DogsAllowed">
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
