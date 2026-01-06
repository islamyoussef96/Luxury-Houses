

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Regiteration Page</title>
    @include('components.css')
</head>
<style>
.btn-primary{
background-color:#2C2726 !important; font-weight:600 !important;
}
.header-area{
    position: relative;
    background-color: #2C2726 !important;
}
body{
    background-color: #b4b2b0ae;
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
    <!-- header-end -->
<form action="{{ route('register.user.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="container-fluid  text-center" style="position:relative; top:5vw; Margin-bottom:5vw;">


@if ($errors->any())
    <div class="row">
    <div class="col">

    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>


</div>
    </div>
    @endif

        @if (Session::has('success'))



<div class="row">
    <div class="col">

        <div class="alert alert-success" role="alert">
       {{ Session::get('success')}}

    </div>
</div>
    </div>
<br>
    @endif
<div class="row">
<div class="col"></div>
<div class="col">
    <div class="input-group mb-3">
        <span class="input-group-text" id="basic-addon1">email</span>
        <input type="text" class="form-control" placeholder="email" Name="email" aria-label="Username" aria-describedby="basic-addon1">
      </div>


</div>
<div class="col"></div>
</div>



<br>


<div class="row">
<div class="col"></div>
<div class="col">
    <div class="input-group mb-3">
        <span class="input-group-text" id="basic-addon1">Name</span>
        <input type="text" class="form-control" placeholder="Name" Name="name" aria-label="Username" aria-describedby="basic-addon1">
      </div>


</div>
<div class="col"></div>
</div>
<br>

<div class="row">
<div class="col"></div>
<div class="col">
    <div class="input-group mb-3">
        <span class="input-group-text" id="basic-addon1">Address</span>
        <input type="text" class="form-control" placeholder="Address" Name="address" aria-label="Username" aria-describedby="basic-addon1">
      </div>


</div>
<div class="col"></div>
</div>

<br>

<div class="row">
<div class="col"></div>
<div class="col">
    <div class="input-group mb-3">
        <span class="input-group-text" id="basic-addon1">Telephone</span>
        <input type="number" class="form-control" placeholder="Telephone" Name="telephone" aria-label="Username" aria-describedby="basic-addon1">
      </div>


</div>
<div class="col"></div>
</div>

<br>
<div class="row">
<div class="col"></div>
<div class="col">
    <div class="input-group mb-3">
        <span class="input-group-text" id="basic-addon1">Password</span>
        <input type="text" class="form-control" name="password"placeholder="Password" aria-label="Username" aria-describedby="basic-addon1">
      </div>
</div>
<div class="col"></div>

</div>


<br>

<div class="row">
<div class="col"></div>
<div class="col">
    <div class="input-group mb-3">
        <span class="input-group-text" id="basic-addon1">Confirm Password</span>
        <input type="text" class="form-control" name="password_confirmation"placeholder="Confirm Password" aria-label="Username" aria-describedby="basic-addon1">
      </div>
</div>
<div class="col"></div>

</div>
<br>


<div class="row">
<div class="col"></div>
<div class="col">

    <button type="submit" class=" SVBTN btn btn-primary " >Save</button>

</div>
<div class="col"></div>

</div>



    </div>

    <br>
<br><br>
<br>
</form>

  @include('components.footer')
  @include('components.js')
  <style>
    .footer{
    position: relative;
}

    </style>
</body>

</html>
