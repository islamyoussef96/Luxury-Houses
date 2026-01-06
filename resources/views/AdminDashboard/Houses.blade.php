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
                                <th>Title</th>
                                <th>SubTitle</th>
                                <th>Top Position </th>
                                <th>Last Minutes</th>
                                <th>Admin Premium Approval</th>
                                <th>Edit</th>
                                <th>Delete</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($houses as $house)
                            <tr>
                                <td>{{ $house->id }}</td>
                                <td>{{ $house->Title }}</td>
                                <td>{{ $house->SubTitle }}</td>
                                <td>
                                    @if($house->housepremium && $house->housepremium->Top_Position_Admin_Approval)
                                        Yes
                                    @else
                                        No
                                    @endif
                                </td>
                                <td>
                                    @if($house->housepremium && $house->housepremium->Last_Minutes_Admin_Approval)
                                        Yes
                                    @else
                                        No
                                    @endif
                                </td>
                                                                </td>
                                <td>
                                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#staticBackdrop{{ $house->id }}">
                                        View Premiums
                                    </button>
                                    <!-- Modal -->
                                    <div class="modal fade" id="staticBackdrop{{ $house->id }}" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                                      <div class="modal-dialog">
                                        <div class="modal-content">
                                          <div class="modal-header">
                                            <h5 class="modal-title" id="staticBackdropLabel">Premium Details for {{ $house->Title }}</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                          </div>
                                          <div class="modal-body">
                                            <form action="postAdminPremiumSettings/{{ $house->id }}" method="POST">
                                                @csrf
                                            <ul class="list-group">
                                <li class="list-group-item">
                                    <input class="form-check-input me-1" type="checkbox" value="" name="Top_Position" id="Top_Position" {{ $house->housepremium->Top_Position_Admin_Approval ? 'checked' : '' }}  >
                                    <label class="form-check-label stretched-link" for="Top_Position">Top Position</label>
                                </li>
                                <li class="list-group-item">
                                    <input class="form-check-input me-1" type="checkbox" value="" name="Last_Minutes" id="Last_Minutes" {{ $house->housepremium->Last_Minutes_Admin_Approval ? 'checked' : '' }} >
                                    <label class="form-check-label stretched-link" for="Last_Minutes">Last Minutes</label>
                                </li>
                                <li class="list-group-item">
                                    <input class=" me-1" type="submit" value="submit" >

                                </li>
                                </ul>
</form>

                                          </div>
                                          <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                          </div>
                                        </div>
                                      </div>
                                    </div>
                                </td>

                                <td><a href="{{route('house.edit',$house->id)}}" class="btn btn-warning">Edit</a></td>
                                <td>

                                    <form action="{{ route('admin.houses.delete', $house->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this house?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                    </form>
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
