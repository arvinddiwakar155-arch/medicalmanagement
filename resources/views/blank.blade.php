<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Blank Starter Page - MediStore Pro</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
</head>
<body>
  <div class="app-wrapper">
    <!-- SIDEBAR -->
   @include('include.sidebar')

    <!-- MAIN CONTENT -->
    <div class="main-content">
      @include('include.header')

      <!-- BODY -->
      <main class="page-body">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
          <div>
            <h4 class="fw-bold mb-1">Starter Template Page 📄</h4>
            <p class="text-muted small mb-0">Boilerplate page ready for custom SaaS module development.</p>
          </div>
        </div>

        <div class="card-saas p-5 text-center">
          <div class="avatar-lg bg-primary-light text-primary mx-auto mb-3 d-flex align-items-center justify-content-center fs-2 rounded-circle">
            <i class="fa-solid fa-folder-open"></i>
          </div>
          <h5 class="fw-bold mb-2">Blank Canvas Page</h5>
          <p class="text-muted small mb-0">Use this page as a baseline structure for adding new custom views or reports.</p>
        </div>
      </main>

      <footer class="mt-auto py-3 px-4 bg-card border-top text-center text-md-start">
        <span class="small text-muted">&copy; 2026 MediStore Pro. Blank Page Template.</span>
      </footer>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/bootstrap.bundle.min.js"></script>
  <script src="js/script.js"></script>
</body>
</html>
