
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Company - MediStore Pro</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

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
                    <h4 class="fw-bold">Edit Company</h4>
                    <p class="text-muted">Update pharmaceutical company details</p>
                </div>

                <a href="{{ route('companies') }}" class="btn btn-secondary">
                    Back
                </a>
            </div>

            <div class="card-saas p-4">

                <h5 class="fw-bold text-primary mb-4">
                    Update Company Details
                </h5>

                <form action="{{ route('company.update', $company->id) }}"
                      method="POST">

                    @csrf
                    @method('PUT')

                    <div class="row g-3">

                        <div class="col-md-6">
                            <label class="form-label">Company Brand Name</label>

                            <input type="text"
                                   name="comapanyname"
                                   class="form-control"
                                   value="{{ old('comapanyname', $company->comapanyname) }}">

                            @error('comapanyname')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Partner Status</label>

                            <select name="partenerstatus" class="form-select">
                                <option value="Verified Partner"
                                    {{ old('partenerstatus', $company->partenerstatus) == 'Verified Partner' ? 'selected' : '' }}>
                                    Verified Partner
                                </option>

                                <option value="Standard Partner"
                                    {{ old('partenerstatus', $company->partenerstatus) == 'Standard Partner' ? 'selected' : '' }}>
                                    Standard Partner
                                </option>
                            </select>

                            @error('partenerstatus')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Contact Representative</label>

                            <input type="text"
                                   name="contactperson"
                                   class="form-control"
                                   value="{{ old('contactperson', $company->contactperson) }}">

                            @error('contactperson')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Headquarters Location</label>

                            <input type="text"
                                   name="location"
                                   class="form-control"
                                   value="{{ old('location', $company->location) }}">

                            @error('location')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Products Stocked Count</label>

                            <input type="number"
                                   name="stockcount"
                                   class="form-control"
                                   value="{{ old('stockcount', $company->stockcount) }}">

                            @error('stockcount')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Email Address</label>

                            <input type="email"
                                   name="email"
                                   class="form-control"
                                   value="{{ old('email', $company->email) }}">

                            @error('email')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Phone Helpline</label>

                            <input type="text"
                                   name="phone"
                                   class="form-control"
                                   value="{{ old('phone', $company->phone) }}">

                            @error('phone')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label">Company Description</label>

                            <textarea name="desc"
                                      class="form-control"
                                      rows="4">{{ old('desc', $company->desc) }}</textarea>

                            @error('desc')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                    </div>

                    <div class="mt-4 d-flex gap-2">

                        <button type="submit" class="btn btn-primary px-4">
                            Update Company
                        </button>

                        <a href="{{ route('companies') }}"
                           class="btn btn-secondary">
                            Cancel
                        </a>

                    </div>

                </form>

            </div>

        </main>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
