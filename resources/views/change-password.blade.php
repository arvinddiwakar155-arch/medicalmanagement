
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Change Password - MediStore Pro</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>

    <div class="app-wrapper">

        @include('include.sidebar')

        <div class="main-content">

            @include('include.header')

            <main class="page-body p-4">

                <div class="d-flex justify-content-between align-items-center mb-4">

                    <div>
                        <h4 class="fw-bold">Change Password</h4>
                        <p class="text-muted">Manage password records.</p>
                    </div>

                </div>

                {{-- Success Message --}}
                @if(session('success'))

                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>

                @endif

                {{-- Error Messages --}}
                @if($errors->any())

                    <div class="alert alert-danger">

                        <ul class="mb-0">

                            @foreach($errors->all() as $error)

                                <li>{{ $error }}</li>

                            @endforeach

                        </ul>

                    </div>

                @endif

                {{-- Change Password Form --}}
                <div class="card-saas p-4">

                    <form method="POST" action="{{ route('password.update') }}">

                        @csrf
                        @method('PUT')

                        <div class="mb-3">

                            <label class="form-label">Current Password</label>

                            <input
                                class="form-control"
                                type="password"
                                name="current_password"
                                placeholder="Enter current password"
                                required>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">New Password</label>

                            <input
                                class="form-control"
                                type="password"
                                name="password"
                                placeholder="Enter new password"
                                required>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">Confirm New Password</label>

                            <input
                                class="form-control"
                                type="password"
                                name="password_confirmation"
                                placeholder="Confirm new password"
                                required>

                        </div>

                        <button type="submit" class="btn btn-primary">
                            Update Password
                        </button>

                    </form>

                </div>

            </main>

        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
