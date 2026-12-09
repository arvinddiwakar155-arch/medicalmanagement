<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard - MediStore Pro Medical SaaS</title>
  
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

      <!-- TOP NAVBAR -->
        @include('include.header')

      <!-- PAGE BODY CONTENT -->
      <main class="page-body">
        
        <!-- Welcome Header -->
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
          <div>
            <h4 class="fw-bold mb-1">Pharmacy System Dashboard 🏥</h4>
            <p class="text-muted small mb-0">Quick access overview for all active system modules & preferences.</p>
          </div>
        </div>

        <!-- MODULE PAGES GRID -->
        <div class="row g-4 mb-4">
          
          <!-- Medicines Card -->
          <div class="col-xl-4 col-md-6">
            <div class="card-saas p-4 h-100 d-flex flex-column justify-content-between">
              <div>
                <div class="d-flex justify-content-between align-items-center mb-3">
                  <div class="stat-icon bg-gradient-primary text-white" style="width: 52px; height: 52px; font-size: 1.4rem; border-radius: 14px; display: flex; align-items: center; justify-content: center;">
                    <i class="fa-solid fa-pills"></i>
                  </div>
                  <span class="badge badge-soft-primary px-3 py-2 rounded-pill">{{ $stats["medicines"] }} Medicines</span>
                </div>
                <h5 class="fw-bold mb-2">Medicines</h5>
                <p class="text-muted small mb-3">Manage pharmacy drug inventory, stock counts, batch numbers & pricing.</p>
              </div>
              <a href="{{route('medicines')}}" class="btn btn-sm btn-outline-primary rounded-pill w-100 fw-semibold">
                Open Medicines <i class="fa-solid fa-arrow-right ms-1"></i>
              </a>
            </div>
          </div>

          <!-- Categories Card -->
          <div class="col-xl-4 col-md-6">
            <div class="card-saas p-4 h-100 d-flex flex-column justify-content-between">
              <div>
                <div class="d-flex justify-content-between align-items-center mb-3">
                  <div class="stat-icon bg-gradient-warning text-white" style="width: 52px; height: 52px; font-size: 1.4rem; border-radius: 14px; display: flex; align-items: center; justify-content: center;">
                    <i class="fa-solid fa-tags"></i>
                  </div>
                  <span class="badge badge-soft-warning px-3 py-2 rounded-pill">{{ $stats["categories"] }} Categories</span>
                </div>
                <h5 class="fw-bold mb-2">Categories</h5>
                <p class="text-muted small mb-3">Organize medicines into therapeutic categories, forms, and classifications.</p>
              </div>
              <a href="{{route('categories')}}" class="btn btn-sm btn-outline-primary rounded-pill w-100 fw-semibold">
                Open Categories <i class="fa-solid fa-arrow-right ms-1"></i>
              </a>
            </div>
          </div>

          <!-- Companies Card -->
          <div class="col-xl-4 col-md-6">
            <div class="card-saas p-4 h-100 d-flex flex-column justify-content-between">
              <div>
                <div class="d-flex justify-content-between align-items-center mb-3">
                  <div class="stat-icon bg-gradient-success text-white" style="width: 52px; height: 52px; font-size: 1.4rem; border-radius: 14px; display: flex; align-items: center; justify-content: center;">
                    <i class="fa-solid fa-building-flag"></i>
                  </div>
                  <span class="badge badge-soft-success px-3 py-2 rounded-pill">{{ $stats["companies"] }} Companies</span>
                </div>
                <h5 class="fw-bold mb-2">Companies</h5>
                <p class="text-muted small mb-3">Manage brand partnerships, manufacturing company ties & catalogs.</p>
              </div>
              <a href="{{route('companies')}}" class="btn btn-sm btn-outline-primary rounded-pill w-100 fw-semibold">
                Open Companies <i class="fa-solid fa-arrow-right ms-1"></i>
              </a>
            </div>
          </div>

          <!-- Suppliers Card -->
          <div class="col-xl-4 col-md-6">
            <div class="card-saas p-4 h-100 d-flex flex-column justify-content-between">
              <div>
                <div class="d-flex justify-content-between align-items-center mb-3">
                  <div class="stat-icon bg-gradient-info text-white" style="width: 52px; height: 52px; font-size: 1.4rem; border-radius: 14px; display: flex; align-items: center; justify-content: center;">
                    <i class="fa-solid fa-truck-field"></i>
                  </div>
                  <span class="badge badge-soft-info px-3 py-2 rounded-pill">{{ $stats["suppliers"] }} Suppliers</span>
                </div>
                <h5 class="fw-bold mb-2">Suppliers</h5>
                <p class="text-muted small mb-3">Directory of verified drug suppliers, vendors & stock distributors.</p>
              </div>
              <a href="{{route('suppliers')}}" class="btn btn-sm btn-outline-primary rounded-pill w-100 fw-semibold">
                Open Suppliers <i class="fa-solid fa-arrow-right ms-1"></i>
              </a>
            </div>
          </div>

          <!-- Customers Card -->
          <div class="col-xl-4 col-md-6">
            <div class="card-saas p-4 h-100 d-flex flex-column justify-content-between">
              <div>
                <div class="d-flex justify-content-between align-items-center mb-3">
                  <div class="stat-icon bg-gradient-primary text-white" style="width: 52px; height: 52px; font-size: 1.4rem; border-radius: 14px; display: flex; align-items: center; justify-content: center;">
                    <i class="fa-solid fa-users"></i>
                  </div>
                  <span class="badge badge-soft-primary px-3 py-2 rounded-pill">{{ $stats["customers"] }} Customers</span>
                </div>
                <h5 class="fw-bold mb-2">Customers</h5>
                <p class="text-muted small mb-3">Manage patient records, customer profiles & contact details.</p>
              </div>
              <a href="{{route('customers')}}" class="btn btn-sm btn-outline-primary rounded-pill w-100 fw-semibold">
                Open Customers <i class="fa-solid fa-arrow-right ms-1"></i>
              </a>
            </div>
          </div>

          <!-- My Profile Card -->
          <div class="col-xl-4 col-md-6">
            <div class="card-saas p-4 h-100 d-flex flex-column justify-content-between">
              <div>
                <div class="d-flex justify-content-between align-items-center mb-3">
                  <div class="stat-icon text-white" style="width: 52px; height: 52px; font-size: 1.4rem; border-radius: 14px; display: flex; align-items: center; justify-content: center; background: linear-gradient(135deg, #6366f1, #8b5cf6);">
                    <i class="fa-solid fa-circle-user"></i>
                  </div>
                  <span class="badge badge-soft-purple px-3 py-2 rounded-pill">Super Admin</span>
                </div>
                <h5 class="fw-bold mb-2">My Profile</h5>
                <p class="text-muted small mb-3">View and edit pharmacist admin profile information and credentials.</p>
              </div>
              <a href="{{route('profile')}}" class="btn btn-sm btn-outline-primary rounded-pill w-100 fw-semibold">
                View Profile <i class="fa-solid fa-arrow-right ms-1"></i>
              </a>
            </div>
          </div>

          <!-- Change Password Card -->
          <div class="col-xl-4 col-md-6">
            <div class="card-saas p-4 h-100 d-flex flex-column justify-content-between">
              <div>
                <div class="d-flex justify-content-between align-items-center mb-3">
                  <div class="stat-icon text-white" style="width: 52px; height: 52px; font-size: 1.4rem; border-radius: 14px; display: flex; align-items: center; justify-content: center; background: linear-gradient(135deg, #64748b, #475569);">
                    <i class="fa-solid fa-key"></i>
                  </div>
                  <span class="badge badge-soft-dark px-3 py-2 rounded-pill">Security</span>
                </div>
                <h5 class="fw-bold mb-2">Change Password</h5>
                <p class="text-muted small mb-3">Update your admin credentials, current password and account security preferences.</p>
              </div>
              <a href="{{route('changePassword')}}" class="btn btn-sm btn-outline-primary rounded-pill w-100 fw-semibold">
                Change Password <i class="fa-solid fa-arrow-right ms-1"></i>
              </a>
            </div>
          </div>

        </div>

      </main>

      <!-- FOOTER -->
      <footer class="mt-auto py-3 px-4 bg-card border-top text-center text-md-start d-flex flex-wrap justify-content-between align-items-center">
        <span class="small text-muted">&copy; 2026 MediStore Pro. Dashboard Overview.</span>
        <span class="small text-muted">Version 3.5.0</span>
      </footer>

    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/bootstrap.bundle.min.js"></script>
  <script src="js/script.js"></script>
</body>
</html>
