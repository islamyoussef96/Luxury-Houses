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
                <h2 class="mb-4">Users Management</h2>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Address</th>
                                <th>Telephone</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($users as $user)
                            <tr>
                                <td>{{ $user->id }}</td>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>{{ $user->address }}</td>
                                <td>{{ $user->telephone }}</td>
                                <td>
                                    @if($user->active == 1)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-secondary">Inactive</span>
                                    @endif
                                </td>
                                <td>
                                    @if($user->active == 1)
                                        <form action="{{ route('admin.users.deactivate', $user->id) }}" method="POST" style="display:inline;">
                                            @csrf
                                            <button type="submit" class="btn btn-warning btn-sm">Deactivate</button>
                                        </form>
                                    @else
                                        <form action="{{ route('admin.users.activate', $user->id) }}" method="POST" style="display:inline;">
                                            @csrf
                                            <button type="submit" class="btn btn-success btn-sm">Activate</button>
                                        </form>
                                    @endif

                                    <form action="{{ route('admin.users.delete', $user->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this user?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center">No users found.</td>
                            </tr>
                            @endforelse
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
