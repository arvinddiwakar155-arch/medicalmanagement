
<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Categories - MediStore Pro</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>

<div class="app-wrapper">

    <!-- SIDEBAR -->
    @include('include.sidebar')

    <!-- MAIN CONTENT -->
    <div class="main-content">

        @include('include.header')

        <main class="page-body">

            <!-- PAGE HEADER -->
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">

                <div>
                    <h4 class="fw-bold mb-1">Medicine Categories 🏷️</h4>

                    <p class="text-muted small mb-0">
                        Organize pharmaceutical inventory into specialized therapeutic categories.
                    </p>
                </div>

                <button class="btn btn-saas-primary btn-sm"
                    onclick="document.getElementById('addCategoryFormCard').classList.toggle('d-none')">

                    <i class="fa-solid fa-plus me-1"></i>
                    Add Category

                </button>

            </div>

            <!-- SUCCESS MESSAGE -->
            @if(session('success'))

                <div class="alert alert-success alert-dismissible fade show" role="alert">

                    {{ session('success') }}

                    <button type="button" class="btn-close"
                        data-bs-dismiss="alert"></button>

                </div>

            @endif

            <!-- VALIDATION ERRORS -->
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- ADD CATEGORY FORM -->
            <div class="card-saas p-4 mb-4 d-none" id="addCategoryFormCard">

                <div class="d-flex justify-content-between align-items-center mb-3 border-bottom pb-2">

                    <h5 class="fw-bold mb-0 text-primary">
                        <i class="fa-solid fa-folder-plus me-2"></i>
                        Create New Medicine Category Form
                    </h5>

                    <button type="button"
                        class="btn btn-sm btn-outline-secondary rounded-circle"
                        onclick="document.getElementById('addCategoryFormCard').classList.add('d-none')">

                        <i class="fa-solid fa-xmark"></i>

                    </button>

                </div>

                <form action="{{ route('category.store') }}" method="POST">

                    @csrf

                    <div class="row g-3">

                        <div class="col-md-3">
                            <label class="form-label small fw-semibold">Category Title / Name</label>

                            <input type="text"
                                name="name"
                                value="{{ old('name') }}"
                                class="form-control form-control-saas"
                                placeholder="e.g. Surgical Equipment, Eye Drops"
                                required>
                        </div>

                        <div class="col-md-3">

                            <label class="form-label small fw-semibold">Icon Class / Type</label>

                            <select name="icontype" class="form-select form-select-saas" required>

                                <option value="fa-tablets">Tablets Icon</option>
                                <option value="fa-capsules">Capsules Icon</option>
                                <option value="fa-syringe">Syringe Icon</option>
                                <option value="fa-prescription-bottle">Syrup Bottle Icon</option>

                            </select>

                        </div>

                        <div class="col-md-3">

                            <label class="form-label small fw-semibold">Products Registered Count</label>

                            <input name="productcount"
                                type="number"
                                min="0"
                                class="form-control form-control-saas"
                                placeholder="e.g. 500"
                                value="{{ old('productcount') }}"
                                required>

                        </div>

                        <div class="col-md-3">

                            <label class="form-label small fw-semibold">Estimated Stock Value (₹)</label>

                            <input name="stock"
                                type="number"
                                min="0"
                                step="0.01"
                                class="form-control form-control-saas"
                                placeholder="e.g. 150000"
                                value="{{ old('stock') }}"
                                required>

                        </div>

                        <div class="col-12">

                            <label class="form-label small fw-semibold">
                                Category Description & Therapeutic Notes
                            </label>

                            <textarea name="desc"
                                class="form-control form-control-saas"
                                rows="2"
                                placeholder="Brief notes about category usage..."
                                required>{{ old('desc') }}</textarea>

                        </div>

                    </div>

                    <div class="mt-3 text-end">

                        <button type="submit" class="btn btn-saas-primary px-4">

                            <i class="fa-solid fa-check me-1"></i>
                            Save Category

                        </button>

                    </div>

                </form>

            </div>


            <!-- CATEGORIES GRID -->

            <div class="row g-4">

                @forelse($allcategory as $category)

                    <div class="col-xl-3 col-md-6">

                        <div class="card-saas p-4 text-center h-100">

                            <!-- ICON -->
                            <div class="avatar-lg bg-gradient-danger text-white mx-auto mb-3 d-flex align-items-center justify-content-center fs-2 shadow-sm">

                                <i class="fa-solid {{ $category->icontype }}"></i>

                            </div>

                            <!-- CATEGORY NAME -->
                            <h5 class="fw-bold mb-1">
                                {{ $category->name }}
                            </h5>

                            <!-- DESCRIPTION -->
                            <p class="small text-muted mb-2">
                                {{ $category->desc }}
                            </p>

                            <!-- PRODUCT COUNT -->
                            <p class="text-primary fw-semibold small mb-3">

                                {{ $category->productcount }} Products

                            </p>

                            <!-- STOCK VALUE -->
                            <div class="d-flex justify-content-between align-items-center card-detail-box p-2 mb-3">

                                <span class="small text-muted">
                                    Stock Value:
                                </span>

                                <span class="fw-bold text-success">
                                    ₹{{ $category->stock }}
                                </span>

                            </div>

                            <!-- VIEW BUTTON -->
                            <a href="{{ route('medicines') }}"
                                class="btn btn-sm btn-outline-primary w-100 rounded-pill mb-2">

                                <i class="fa-solid fa-eye me-1"></i>
                                View Injections

                            </a>

                            <!-- EDIT AND DELETE BUTTONS -->
                            <div class="d-flex gap-2">

                                <!-- EDIT -->
                                <a href="{{ route('category.edit', $category->id) }}"
                                    class="btn btn-sm btn-warning rounded-pill flex-fill">

                                    <i class="fa-solid fa-pen-to-square me-1"></i>
                                    Edit

                                </a>

                                <!-- DELETE -->
                                <form action="{{ route('categories.delete', $category->id) }}"
                                    method="POST"
                                    class="flex-fill"
                                    onsubmit="return confirm('Are you sure you want to delete this category?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                        class="btn btn-sm btn-danger rounded-pill w-100">

                                        <i class="fa-solid fa-trash me-1"></i>
                                        Delete

                                    </button>

                                </form>

                            </div>

                        </div>

                    </div>

                @empty

                    <div class="col-12">

                        <div class="alert alert-info text-center">

                            <i class="fa-solid fa-folder-open me-2"></i>

                            No Categories Found. Please Add New Category.

                        </div>

                    </div>

                @endforelse

            </div>

        </main>

        <!-- FOOTER -->
        <footer class="mt-auto py-3 px-4 bg-card border-top text-center text-md-start">

            <span class="small text-muted">
                &copy; 2026 MediStore Pro. Medicine Categories Form & Cards.
            </span>

        </footer>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script src="{{ asset('js/script.js') }}"></script>

</body>
</html>

