<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>@yield('title', 'Zull Water')</title>
  
  {{-- Bootstrap & Icons --}}
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

  <style>
    body {
      background: linear-gradient(135deg, #e0f7fa 0%, #b2ebf2 50%, #e1f5fe 100%);
      min-height: 100vh;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      color: #00695c;
      transition: background 0.5s ease-in-out;
    }
    
    .navbar {
      background: none;
      backdrop-filter: blur(10px);
      transition: all 0.4s ease-in-out;
    }
    
    .navbar:hover {

    }
    
    .navbar-brand {
      font-weight: 600;
      font-size: 1.3rem;
      letter-spacing: 0.5px;
      color: #00695c !important;
      transition: all 0.3s ease-in-out;
      position: relative;
    }
    
    .navbar-brand::after {
      content: '';
      position: absolute;
      bottom: -5px;
      left: 0;
      width: 0;
      height: 2px;
      background: linear-gradient(90deg, #00bcd4, #00acc1);
      transition: width 0.4s ease-in-out;
      border-radius: 1px;
    }
    
    .navbar-brand:hover::after {
      width: 100%;
    }
    
    .navbar-brand:hover {
      color: #00bcd4 !important;
      transform: scale(1.03);
    }
    
    .nav-link {
      color: #00796b !important;
      font-weight: 500;
      padding: 0.75rem 1rem;
      border-radius: 10px;
      margin: 0 0.25rem;
      transition: all 0.4s ease-in-out;
      position: relative;
      overflow: hidden;
    }
    
    .nav-link::before {
      content: '';
      position: absolute;
      top: 50%;
      left: 50%;
      width: 0;
      height: 0;
      border-radius: 50%;
      background: rgba(0, 188, 212, 0.3);
      transform: translate(-50%, -50%);
      transition: width 0.6s ease-out, height 0.6s ease-out;
    }
    
    .nav-link:active::before,
    .nav-link:focus::before {
      width: 200px;
      height: 200px;
    }
    
    .nav-link:hover {
      color: #00bcd4 !important;
      background: rgba(0, 188, 212, 0.1);
      transform: translateY(-2px);
      box-shadow: 0 4px 15px rgba(0, 188, 212, 0.25);
    }
    
    .nav-link.active {
      color: #00bcd4 !important;
      font-weight: 600;
      background: rgba(0, 188, 212, 0.15);
    }
    
    .nav-link.active::after {
      content: '';
      position: absolute;
      bottom: 0;
      left: 50%;
      width: 0;
      height: 2px;
      background: #00bcd4;
      transition: all 0.4s ease-in-out;
    }
    
    .nav-link.active:hover::after {
      width: 100%;
      left: 0;
    }
    
    .container {
      background: rgba(255, 255, 255, 0.85);
      backdrop-filter: blur(15px);
      border-radius: 20px;
      box-shadow: 
        0 8px 32px rgba(0, 188, 212, 0.15),
        inset 0 1px 0 rgba(255, 255, 255, 0.5);
      border: 1px solid rgba(0, 188, 212, 0.2);
      margin-top: 2.5rem !important;
      margin-bottom: 2.5rem !important;
      padding: 2.5rem;
      transition: all 0.4s ease-in-out;
      position: relative;
    }
    
    .container::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 1px;
      background: linear-gradient(90deg, transparent, rgba(0, 188, 212, 0.4), transparent);
      transform: scaleX(0);
      transition: transform 0.5s ease-in-out;
    }
    
    .container:hover::before {
      transform: scaleX(1);
    }
    
    .container:hover {
      box-shadow: 
        0 12px 40px rgba(0, 188, 212, 0.2),
        inset 0 1px 0 rgba(255, 255, 255, 0.6);
      transform: translateY(-3px);
    }
    
    .alert {
      border: none;
      border-radius: 12px;
      box-shadow: 0 5px 20px rgba(0, 188, 212, 0.25);
      animation: rippleIn 0.6s ease-out;
      border-left: 4px solid #00bcd4;
      backdrop-filter: blur(8px);
    }
    
    .alert-success {
      background: linear-gradient(135deg, #e0f2f1 0%, #b2dfdb 100%);
      color: #00695c;
    }
    
    @keyframes rippleIn {
      from {
        opacity: 0;
        transform: scale(0.9) translateY(-20px);
        box-shadow: 0 0 0 rgba(0, 188, 212, 0);
      }
      to {
        opacity: 1;
        transform: scale(1) translateY(0);
        box-shadow: 0 5px 20px rgba(0, 188, 212, 0.25);
      }
    }
    
    .bi {
      margin-right: 0.5rem;
      transition: all 0.4s ease-in-out;
      filter: drop-shadow(0 1px 2px rgba(0, 188, 212, 0.2));
    }
    
    .nav-link:hover .bi {
      transform: scale(1.1) rotate(10deg);
      filter: drop-shadow(0 2px 4px rgba(0, 188, 212, 0.4));
    }
    
    /* Responsif untuk mobile */
    @media (max-width: 768px) {
      .container {
        margin: 1rem;
        padding: 1.5rem;
        border-radius: 15px;
      }
      
      .navbar-brand {
        font-size: 1.1rem;
      }
      
      .nav-link {
        margin: 0.25rem 0;
        border-radius: 8px;
      }
    }
  </style>
</head>
<body>
  {{-- Navbar --}}
  <nav class="navbar navbar-expand-lg navbar-light">
    <div class="container">
      {{-- Brand --}}
      <a class="navbar-brand" href="{{ route('dashboard') }}">
        <i class="bi bi-droplet-half"></i> Zull Water
      </a>

      {{-- Hamburger --}}
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu"
        aria-controls="navbarMenu" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      {{-- Menu --}}
      <div class="collapse navbar-collapse" id="navbarMenu">
        <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
          <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
              <i class="bi bi-speedometer2"></i> Dashboard
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('transactions.*') ? 'active' : '' }}" href="{{ route('transactions.index') }}">
              <i class="bi bi-cash-coin"></i> Transaksi
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}" href="{{ route('products.index') }}">
              <i class="bi bi-box-seam"></i> Produk
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('suppliers.*') ? 'active' : '' }}" href="{{ route('suppliers.index') }}">
              <i class="bi bi-person-lines-fill"></i> Supplier
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('finance.*') ? 'active' : '' }}" href="{{ route('finance.index') }}">
              <i class="bi bi-wallet2"></i> Keuangan
            </a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  {{-- Main Content --}}
  <div class="container my-4">
    {{-- Alert --}}
    @if(session('success'))
      <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    @endif

    {{-- Page Content --}}
    @yield('content')
  </div>

  {{-- Bootstrap JS --}}
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  @stack('scripts')
</body>
</html>
