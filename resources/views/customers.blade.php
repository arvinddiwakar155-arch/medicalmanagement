
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Customers - MediStore Pro</title>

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
                        <h4 class="fw-bold">Customers</h4>
                        <p class="text-muted">Manage customer records.</p>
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

                {{-- Add Customer Form --}}
                <div class="card-saas p-4 mb-4">

                    <h5>Add Customer</h5>

                    <form method="POST" action="{{ route('customers.store') }}">

                        @csrf

                        <div class="row g-3">

                            <div class="col-md-4">
                                <input class="form-control" name="name"
                                    placeholder="Customer name" required>
                            </div>

                            <div class="col-md-2">
                                <select class="form-select" name="gender">
                                    <option value="">Gender</option>
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>

                            <div class="col-md-3">
                                <input class="form-control" name="phone"
                                    placeholder="Phone" required>
                            </div>

                            <div class="col-md-3">
                                <input class="form-control" type="email"
                                    name="email" placeholder="Email">
                            </div>

                            <div class="col-md-2">
                                <input class="form-control" type="number"
                                    name="age" placeholder="Age">
                            </div>

                            <div class="col-md-3">
                                <input class="form-control" type="number"
                                    step="0.01" name="total_purchase"
                                    placeholder="Total purchase">
                            </div>

                            <div class="col-md-3">
                                <select class="form-select" name="status">
                                    <option value="Active">Active</option>
                                    <option value="Inactive">Inactive</option>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <input class="form-control" name="address"
                                    placeholder="Address">
                            </div>

                        </div>

                        <button type="submit" class="btn btn-primary mt-3">
                            Save Customer
                        </button>

                    </form>

                </div>

                {{-- Customers Table --}}
                <div class="card-saas p-3">

                    <div class="table-responsive">

                        <table class="table table-striped">

                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Phone</th>
                                    <th>Email</th>
                                    <th>Age</th>
                                    <th>Purchase</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>

                            <tbody>

                                @forelse($customers as $customer)

                                    <tr>

                                        <td>{{ $customer->name }}</td>
                                        <td>{{ $customer->phone }}</td>
                                        <td>{{ $customer->email }}</td>
                                        <td>{{ $customer->age }}</td>
                                        <td>{{ $customer->total_purchase }}</td>
                                        <td>{{ $customer->status }}</td>

                                        <td>

                                            {{-- Edit Customer --}}
                                            <details>

                                                <summary>Edit</summary>

                                                <form class="p-2"
                                                    method="POST"
                                                    action="{{ route('customers.update', $customer->id) }}">

                                                    @csrf
                                                    @method('PUT')

                                                    <input class="form-control mb-1"
                                                        name="name"
                                                        value="{{ $customer->name }}"
                                                        required>

                                                    <input class="form-control mb-1"
                                                        name="gender"
                                                        value="{{ $customer->gender }}">

                                                    <input class="form-control mb-1"
                                                        name="phone"
                                                        value="{{ $customer->phone }}"
                                                        required>

                                                    <input class="form-control mb-1"
                                                        name="email"
                                                        value="{{ $customer->email }}">

                                                    <input class="form-control mb-1"
                                                        name="age" type="number"
                                                        value="{{ $customer->age }}">

                                                    <input class="form-control mb-1"
                                                        name="total_purchase"
                                                        type="number" step="0.01"
                                                        value="{{ $customer->total_purchase }}">

                                                    <select class="form-select mb-1"
                                                        name="status">

                                                        <option value="Active"
                                                            {{ $customer->status == 'Active' ? 'selected' : '' }}>
                                                            Active
                                                        </option>

                                                        <option value="Inactive"
                                                            {{ $customer->status == 'Inactive' ? 'selected' : '' }}>
                                                            Inactive
                                                        </option>

                                                    </select>

                                                    <input class="form-control mb-1"
                                                        name="address"
                                                        value="{{ $customer->address }}">

                                                    <button type="submit"
                                                        class="btn btn-sm btn-success">
                                                        Update
                                                    </button>

                                                </form>

                                            </details>

                                            {{-- Delete Customer --}}
                                            <form method="POST"
                                                action="{{ route('customers.destroy', $customer->id) }}"
                                                onsubmit="return confirm('Delete this customer?')">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                    class="btn btn-sm btn-danger mt-1">
                                                    Delete
                                                </button>

                                            </form>

                                        </td>

                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="7" class="text-center">
                                            No customers found.
                                        </td>
                                    </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>

                </div>

            </main>

        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
