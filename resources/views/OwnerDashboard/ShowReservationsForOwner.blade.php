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
    @include('components.Usersheader')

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
                                <th>First Name</th>
                                <th>Last Name</th>
                                <th>start date</th>
                                <th>end date</th>
                                <th>number of guests</th>
                                <th>PhoneNumber</th>
                                <th>Email</th>
                                <th>Comments</th>
                                <th>owner Approval
                                </th>
                                <th>Approve</th>


                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($house->reservations as $reservation)
                            <tr>
                                <td>{{ $reservation->First_Name }}</td>
                                <td>{{ $reservation->Last_Name }}</td>
                                <td>{{ $reservation->start_date }}</td>
                                <td>{{ $reservation->end_date }}</td>
                                <td>{{ $reservation->number_of_guests }}</td>
                                <td>{{ $reservation->PhoneNumber }}</td>
                                <td>{{ $reservation->Email }}</td>
                                <td>{{ $reservation->Comments }}</td>
                                <td>{{ $reservation->OwnerApproval }}
                                    @if ($reservation->OwnerApproval !== 'approved')
                                        <span style="color: red; font-weight: bold;">(Pending)</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{route('Approvethereservation',$reservation->id)}}" class="btn btn-primary">Approve</a>
                                </td>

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
