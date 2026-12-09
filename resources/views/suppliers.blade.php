
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Suppliers - MediStore Pro</title>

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
                        <h4 class="fw-bold">Suppliers</h4>
                        <p class="text-muted">Manage supplier records.</p>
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

                {{-- Add Supplier --}}
                <div class="card-saas p-4 mb-4">

                    <h5>Add Supplier</h5>

                    <form method="POST" action="{{ route('suppliers.store') }}">
                        @csrf

                        <div class="row g-3">

                            <div class="col-md-4">
                                <input class="form-control" name="company_name"
                                    placeholder="Supplier company" required>
                            </div>

                            <div class="col-md-3">
                                <input class="form-control" name="gst_number"
                                    placeholder="GST number">
                            </div>

                            <div class="col-md-3">
                                <input class="form-control" name="contact_person"
                                    placeholder="Contact person" required>
                            </div>

                            <div class="col-md-3">
                                <input class="form-control" type="email"
                                    name="email" placeholder="Email" required>
                            </div>

                            <div class="col-md-3">
                                <input class="form-control" name="phone"
                                    placeholder="Phone" required>
                            </div>

                            <div class="col-md-3">
                                <input class="form-control" type="number"
                                    step="0.01" name="total_supply"
                                    placeholder="Total supply">
                            </div>

                            <div class="col-md-2">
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
                            Save Supplier
                        </button>

                    </form>

                </div>

                {{-- Supplier Table --}}
                <div class="card-saas p-3">

                    <div class="table-responsive">

                        <table class="table table-striped">

                            <thead>
                                <tr>
                                    <th>Company</th>
                                    <th>Contact</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>GST</th>
                                    <th>Total Supply</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>

                            <tbody>

                                @forelse($suppliers as $supplier)

                                    <tr>

                                        <td>{{ $supplier->company_name }}</td>
                                        <td>{{ $supplier->contact_person }}</td>
                                        <td>{{ $supplier->email }}</td>
                                        <td>{{ $supplier->phone }}</td>
                                        <td>{{ $supplier->gst_number }}</td>
                                        <td>{{ $supplier->total_supply }}</td>
                                        <td>{{ $supplier->status }}</td>

                                        <td>

                                            {{-- Edit Supplier --}}
                                            <details>

                                                <summary>Edit</summary>

                                                <form class="p-2"
                                                    method="POST"
                                                    action="{{ route('suppliers.update', $supplier->id) }}">

                                                    @csrf
                                                    @method('PUT')

                                                    <input class="form-control mb-1"
                                                        name="company_name"
                                                        value="{{ $supplier->company_name }}"
                                                        required>

                                                    <input class="form-control mb-1"
                                                        name="gst_number"
                                                        value="{{ $supplier->gst_number }}">

                                                    <input class="form-control mb-1"
                                                        name="contact_person"
                                                        value="{{ $supplier->contact_person }}"
                                                        required>

                                                    <input class="form-control mb-1"
                                                        name="email"
                                                        type="email"
                                                        value="{{ $supplier->email }}"
                                                        required>

                                                    <input class="form-control mb-1"
                                                        name="phone"
                                                        value="{{ $supplier->phone }}"
                                                        required>

                                                    <input class="form-control mb-1"
                                                        name="total_supply"
                                                        type="number"
                                                        step="0.01"
                                                        value="{{ $supplier->total_supply }}">

                                                    <select class="form-select mb-1"
                                                        name="status">

                                                        <option value="Active"
                                                            {{ $supplier->status == 'Active' ? 'selected' : '' }}>
                                                            Active
                                                        </option>

                                                        <option value="Inactive"
                                                            {{ $supplier->status == 'Inactive' ? 'selected' : '' }}>
                                                            Inactive
                                                        </option>

                                                    </select>

                                                    <input class="form-control mb-1"
                                                        name="address"
                                                        value="{{ $supplier->address }}">

                                                    <button type="submit"
                                                        class="btn btn-sm btn-success">
                                                        Update
                                                    </button>

                                                </form>

                                            </details>

                                            {{-- Delete Supplier --}}
                                            <form method="POST"
                                                action="{{ route('suppliers.destroy', $supplier->id) }}"
                                                onsubmit="return confirm('Delete this supplier?')">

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
                                        <td colspan="8" class="text-center">
                                            No suppliers found.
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
