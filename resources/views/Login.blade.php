<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <title>Document</title>
</head>
<style>
    /*#F1F1F1*/
    /* #100F0D */

    /* #C21A1A

    #4d4a46

    #736f6b*/
    body{
        /* background-color: #b4b2b0ae; */
    background-color: #100F0D;

    }
.card{
    /* background-color: #F1F1F1; */
    background-color: #4f4b42;
    position: absolute;
    top:5vw;

}
    .btn-primary{
        background-color: #100F0D ;
    }
    .btn-primary:hover{

        background-color: #1a47c2 ;
    }


    </style>
<body>
<div class="container-fluid text-center d-flex justify-content-center">

    <div class="card" style="width: 16rem;">
        <br><br>
        <img src="Layer0.png" class="card-img-top" alt="...">
        <br><br>
        <div class="card-body">

  @if(Session::has('TaskDetailsAdded'))

  <div class="alert alert-success" role="alert">
   {{Session::get('TaskDetailsAdded')}}
  </div>
  <br>  <br>
  @endif

    @if(Session::has('success'))

  <div class="alert alert-success" role="alert">
   {{Session::get('success')}}
  </div>
  <br>  <br>
  @endif
          <h2 class="card-title text-center" style="color: #fff">Login</h2>

          <br>
             <form method="POST"action="{{ route('login.validate') }}" enctype="multipart/form-data">
            @csrf
          <div class="input-group mb-3">

            <input type="text" class="form-control " placeholder="Email" aria-label="Username" aria-describedby="basic-addon1" Name="email">
          </div>

          <div class="input-group mb-3">
            <input type="Password" class="form-control " placeholder="Password"Name="password" aria-label="Password" aria-describedby="basic-addon2">
          </div>

          <div class="mb-3 text-end">
            <a href="#" data-bs-toggle="modal" data-bs-target="#forgotPasswordModal" style="color: #fff; text-decoration: none;">Forgot Password?</a>
          </div>

          <button type="submit" class="btn btn-primary" > Login</button>

          @if(Session::has('LoginFail'))
          <br>  <br>
          <div class="alert alert-danger" role="alert">
           {{Session::get('LoginFail')}}
          </div>
          @endif


        </form>
        </div>
      </div>


    </div>

<!-- Forgot Password Modal -->
<div class="modal fade" id="forgotPasswordModal" tabindex="-1" aria-labelledby="forgotPasswordModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="forgotPasswordModalLabel">Forgot Password</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form method="POST" action="{{ route('password.forgot') }}">
        @csrf
        <div class="modal-body">
          <div class="mb-3">
            <label for="resetEmail" class="form-label">Email address</label>
            <input type="email" class="form-control" id="resetEmail" name="email" placeholder="Enter your email" required>
            <div class="form-text">We'll send you a new password to this email address.</div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary">Reset Password</button>
        </div>
      </form>
    </div>
  </div>
</div>

</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</html>
