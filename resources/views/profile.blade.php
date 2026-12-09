
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>My Profile - MediStore Pro</title>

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
                        <h4 class="fw-bold">My Profile</h4>
                        <p class="text-muted">Manage account records.</p>
                    </div>
                </div>

                {{-- Success Message --}}
                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                {{-- Validation Errors --}}
                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Profile Form --}}
                <div class="card-saas p-4">

                    <form method="POST"
                        action="{{ route('profile.update') }}"
                        enctype="multipart/form-data">

                        @csrf
                        @method('PUT')

                        <div class="row g-3">

                            <div class="col-md-6">
                                <label class="form-label">Name</label>

                                <input class="form-control"
                                    name="name"
                                    value="{{ old('name', $user->name) }}"
                                    required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Email</label>

                                <input class="form-control"
                                    type="email"
                                    name="email"
                                    value="{{ old('email', $user->email) }}"
                                    required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Phone</label>

                                <input class="form-control"
                                    name="phone"
                                    value="{{ old('phone', $user->phone) }}">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Designation</label>

                                <input class="form-control"
                                    name="designation"
                                    value="{{ old('designation', $user->designation) }}">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Profile Photo</label>

                                <input class="form-control"
                                    type="file"
                                    name="avatar"
                                    accept="image/*">
                            </div>

                        </div>

                        <button type="submit" class="btn btn-primary mt-3">
                            Update Profile
                        </button>

                    </form>

                </div>

            </main>

        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
