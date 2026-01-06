<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Users Management</title>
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
.table{
    background-color: white;
}
.btn-warning{
    background-color: #FFA500 !important;
    border-color: #FFA500 !important;
}
.btn-success{
    background-color: #28a745 !important;
    border-color: #28a745 !important;
}
.btn-danger{
    background-color: #dc3545 !important;
    border-color: #dc3545 !important;
}
</style>
<body>
    @include('components.Adminheader')

    <div class="container-fluid text-center" style="position:relative; top:5vw; Margin-bottom:5vw;">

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
            <div class="col-md-1"></div>
            <div class="col-md-10">
                <h2 class="mb-4">My Houses</h2>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>User Name</th>
                                <th>User Email</th>
                                <th>Phone</th>
                                <th>Top Position Request</th>
                                <th>Last Minutes Request</th>
                                <th>Mark As Read  </th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($premiumRequests as $house)
                            <tr>
                                <td>{{ $house->id }}</td>
                                <td>{{ $house->user->name }}</td>
                                <td>{{ $house->user->email }}</td>
                                <td>{{ $house->user->telephone }}</td>
                                <td>
                                    @if($house->housepremium && $house->housepremium->Top_Position)
                                        Yes
                                    @else
                                        No
                                    @endif
                                </td>
                                <td>
                                    @if($house->housepremium && $house->housepremium->Last_Minutes)
                                        Yes
                                    @else
                                        No
                                    @endif
                                </td>
                                <td>
                                    <form action="{{ route('mark.as.read.premium.requests', $house->housepremium->id) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="mark_as_read" value="1">
                                        <button type="submit" class="btn btn-success">Mark as Read</button>
                                    </form>




                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="col-md-1"></div>
        </div>
    </div>

    <br><br><br><br>

    @include('components.footer')
    @include('components.js')
    <style>
        .footer{
            position: relative;
        }
    </style>
</body>
</html>
