<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Medicines Inventory - MediStore Pro</title>
  
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

  <div class="app-wrapper">

    <!-- SIDEBAR -->
     @include('include.sidebar')

    <!-- MAIN CONTENT -->
    <div class="main-content">

      <!-- NAVBAR -->
      @include('include.header')

      <!-- PAGE BODY -->
      <main class="page-body">

        <!-- Page Header -->
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
          <div>
            <h4 class="fw-bold mb-1">Medicines Master Inventory 💊</h4>
            <p class="text-muted small mb-0">Browse, filter, and manage 50 pharmaceutical products and stock units.</p>
          </div>
          <div class="d-flex gap-2">
            <button class="btn btn-saas-primary btn-sm" onclick="document.getElementById('addMedicineFormCard').classList.toggle('d-none')"><i class="fa-solid fa-plus me-1"></i> Add Medicine</button>
          </div>
        </div>

        <!-- ADD MEDICINE FORM CARD (HIDDEN BY DEFAULT) -->
        <div class="card-saas p-4 mb-4 d-none" id="addMedicineFormCard">
          <div class="d-flex justify-content-between align-items-center mb-3 border-bottom pb-2">
            <h5 class="fw-bold mb-0 text-primary"><i class="fa-solid fa-prescription-bottle-medical me-2"></i> Add New Medicine Form</h5>
            <button type="button" class="btn btn-sm btn-outline-secondary rounded-circle" onclick="document.getElementById('addMedicineFormCard').classList.add('d-none')"><i class="fa-solid fa-xmark"></i></button>
          </div>
             {{-- success message  --}}
          @if(session('success'))
          <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>
          @endif
          <form  action="{{route('medicine.store')}}"  method="post">
          @csrf  
          <div class="row g-3">
              <div class="col-md-4">
                <label class="form-label small fw-semibold">Medicine Brand Name</label>
                <input name="name" type="text" class="form-control form-control-saas" placeholder="e.g. Paracetamol 650mg" required>
              </div>
                @error('name')
              <div class="text-danger">{{$message}}</div>
              @enderror
              <div class="col-md-4">
                <label class="form-label small fw-semibold">Generic Name / Active Formula</label>
                <input  name="genericname" type="text" class="form-control form-control-saas" placeholder="e.g. Acetaminophen" required>
              </div>
                @error('genericname')
              <div class="text-danger">{{$message}}</div>
              @enderror
              <div class="col-md-4">
                <label class="form-label small fw-semibold">Category</label>
                <select name="category" class="form-select form-select-saas" required>
                 @foreach($category as $cate)
                 <option value="{{$cate->id}}">{{$cate->name}}</option>
                 @endforeach
                </select>
              </div>
                @error('category')
              <div class="text-danger">{{$message}}</div>
              @enderror
              <div class="col-md-3">
                <label class="form-label small fw-semibold">Pharma Company</label>
                <select name="company" class="form-select form-select-saas" required>
                @foreach($company as $cp)
                 <option value="{{$cp->id}}">{{$cp->comapanyname}}</option>
                 @endforeach
                </select>
              </div>
                @error('company')
              <div class="text-danger">{{$message}}</div>
              @enderror
              <div class="col-md-3">
                <label class="form-label small fw-semibold">Batch Number</label>
                <input name="batchnumber" type="text" class="form-control form-control-saas" placeholder="#PCM-901" required>
              </div>
                @error('batchnumber')
              <div class="text-danger">{{$message}}</div>
              @enderror
              <div class="col-md-2">
                <label class="form-label small fw-semibold">Purchase Price (₹)</label>
                <input name="pprice" type="number" step="0.01" class="form-control form-control-saas" placeholder="10.00" required>
              </div>
                @error('pprice')
              <div class="text-danger">{{$message}}</div>
              @enderror
              <div class="col-md-2">
                <label class="form-label small fw-semibold">Selling Price (₹)</label>
                <input name="sprice" type="number" step="0.01" class="form-control form-control-saas" placeholder="15.00" required>
              </div>
                @error('sprice')
              <div class="text-danger">{{$message}}</div>
              @enderror
              <div class="col-md-2">
                <label class="form-label small fw-semibold">Stock Qty</label>
                <input name="stock" type="number" class="form-control form-control-saas" placeholder="500" required>
              </div>
                @error('stock')
              <div class="text-danger">{{$message}}</div>
              @enderror
              <div class="col-md-3">
                <label class="form-label small fw-semibold">Expiry Date</label>
                <input name="expiry" type="month" class="form-control form-control-saas" required>
              </div>
                @error('expiry')
              <div class="text-danger">{{$message}}</div>
              @enderror
              <div class="col-md-3">
                <label class="form-label small fw-semibold">Stock Status</label>
                <select name="status" class="form-select form-select-saas" required>
                  <option value="In Stock">In Stock</option>
                  <option value="Low Stock">Low Stock</option>
                  <option value="Out of Stock">Out of Stock</option>
                </select>
              </div>
                @error('status')
              <div class="text-danger">{{$message}}</div>
              @enderror
            </div>
            <div class="mt-3 text-end">
              <button type="submit" class="btn btn-saas-primary px-4"><i class="fa-solid fa-check me-1"></i> Save Product to Inventory</button>
            </div>
          </form>
        </div>

        <!-- Filter & Search Bar Card -->
        <div class="card-saas p-3 mb-4">
          <div class="row g-3 align-items-center">
            <div class="col-md-6">
              <div class="input-group">
                <span class="input-group-text bg-transparent text-muted"><i class="fa-solid fa-filter"></i></span>
                <select class="form-select form-select-saas border-start-0" id="categoryFilter">
                  <option value="">All Categories (Tablet, Syrup, Injection...)</option>
                  <option value="Tablet">Tablet</option>
                  <option value="Capsule">Capsule</option>
                  <option value="Syrup">Syrup</option>
                  <option value="Injection">Injection</option>
                </select>
              </div>
            </div>
            <div class="col-md-6 text-md-end">
              <span class="small text-muted me-2">Showing <strong>{{ $allmedicine->count() }}</strong> medicine records</span>
            </div>
          </div>
        </div>

        <!-- DATATABLE CARD WITH 50 REALISTIC HARDCODED MEDICINES -->
        <div class="card-saas mb-4">
          <div class="card-saas-body p-0">
            <div class="table-responsive-custom">
              <table class="table table-saas align-middle">
                <thead>
                  <tr>
                    <th>#</th>
                    <th>Medicine & Generic</th>
                    <th>Category</th>
                    <th>Company</th>
                    <th>Batch</th>
                    <th>Buy Price</th>
                    <th>Sell Price</th>
                    <th>Stock Qty</th>
                    <th>Expiry Date</th>
                    <th>Status</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <tbody>
                @forelse($allmedicine as $medicine)
                  <tr><td>{{ $loop->iteration }}</td><td><strong>{{ $medicine->name }}</strong><br><small>{{ $medicine->genericname }}</small></td><td>{{ optional($category->firstWhere('id',$medicine->category))->name ?? '—' }}</td><td>{{ optional($company->firstWhere('id',$medicine->company))->comapanyname ?? '—' }}</td><td>{{ $medicine->batchnumber }}</td><td>₹{{ $medicine->pprice }}</td><td>₹{{ $medicine->sprice }}</td><td>{{ $medicine->stock }}</td><td>{{ $medicine->expiry }}</td><td>{{ $medicine->status }}</td><td><a class="btn-action" href="{{ route('medicine.edit',$medicine->id) }}"><i class="fa fa-pen"></i></a><form class="d-inline" method="POST" action="{{ route('medicine.delete',$medicine->id) }}" onsubmit="return confirm('Delete this medicine?')">@csrf @method('DELETE')<button class="btn-action text-danger"><i class="fa fa-trash"></i></button></form></td></tr>
                @empty<tr><td colspan="11" class="text-center">No medicines added yet.</td></tr>@endforelse
                </tbody>
              </table>
            </div>
          </div>
        </div>

      </main>

      <footer class="mt-auto py-3 px-4 bg-card border-top text-center text-md-start">
        <span class="small text-muted">&copy; 2026 MediStore Pro. 50 Hardcoded Medicines Database.</span>
      </footer>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/bootstrap.bundle.min.js"></script>
  <script src="js/script.js"></script>
</body>
</html>
