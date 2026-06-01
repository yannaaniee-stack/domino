<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Domino’s Admin Panel</title>

  <script src="https://cdn.tailwindcss.com"></script>

  <style>
    :root {
      --dominos-blue: #0B2A6F;
      --dominos-red: #E31837;
    }

    body {
      margin: 0;
      font-family: 'Poppins', system-ui, -apple-system, Segoe UI, Roboto, Arial;
      color: #fff;
    }

    /* BACKGROUND IMAGE */
    .bg-layer {
      position: fixed;
      inset: 0;
      background-image: url('/images/dominos-products.png'); /* Replace with your product showcase image */
      background-size: cover;
      background-position: center;
      filter: brightness(0.85) saturate(1.05);
    }

    /* DARK OVERLAY */
    .overlay {
      position: fixed;
      inset: 0;
      background: rgba(0,0,0,0.65);
    }

    /* GLASS EFFECT */
    .glass {
      background: rgba(255,255,255,0.08);
      backdrop-filter: blur(14px);
      -webkit-backdrop-filter: blur(14px);
      border: 1px solid rgba(255,255,255,0.12);
      box-shadow: 0 4px 12px rgba(0,0,0,0.25);
    }

    /* BUTTONS */
    .btn-red {
      background: var(--dominos-red);
    }

    .btn-red:hover {
      background: #c4162f;
      transition: 0.3s ease;
    }

    /* NAVBAR */
    .navbar {
      background-color: var(--dominos-blue);
    }

    /* FOOTER */
    .footer {
      background-color: var(--dominos-red);
    }

    /* NAV LINKS */
    nav a {
      color: #e5e5e5;
      transition: color 0.3s ease;
    }

    nav a:hover {
      color: #fff;
    }
  </style>
</head>

<body>

<!-- BACKGROUND -->
<div class="bg-layer"></div>
<div class="overlay"></div>

<!-- CONTENT -->
<div class="relative z-10 min-h-screen flex flex-col">

  <!-- NAVBAR -->
  <nav class="navbar flex items-center justify-between px-8 py-4 shadow-lg text-white">
    <div class="flex items-center gap-3">
      <!-- Domino’s Logo -->
      <img src="/images/dominos_logo.jpg" alt="Domino’s Logo" class="w-10 h-10">
      <h1 class="text-xl font-bold tracking-wide">Domino’s Admin Panel</h1>
    </div>

   
  </nav>

  <!-- HERO -->
  <section class="flex-1 flex items-center justify-center px-6 py-20 text-center">
    <div class="glass max-w-2xl w-full p-10 rounded-xl">
      <h2 class="text-4xl md:text-5xl font-extrabold">
        Welcome, Admin 👨‍💼
      </h2>
      <p class="mt-4 text-gray-200 text-lg">
        Manage <span class="text-red font-semibold">orders, products, and sales</span>
        in a streamlined Domino’s dashboard system.
      </p>
      <a href="{{ route('admin.dashboard') }}"
         class="inline-block mt-6 btn-red text-white font-bold px-8 py-3 rounded-lg shadow-md">
        🚀 Enter Dashboard
      </a>
    </div>
  </section>

  <!-- FEATURES -->
  <section class="grid grid-cols-1 md:grid-cols-3 gap-6 px-10 pb-12">
    <div class="glass p-6 rounded-lg hover:scale-[1.02] transition">
      <h3 class="text-lg font-bold text-red">📦 Order Management</h3>
      <p class="text-sm text-gray-200 mt-2">
        Track customer orders, delivery status, and preparation flow.
      </p>
    </div>

    <div class="glass p-6 rounded-lg hover:scale-[1.02] transition">
      <h3 class="text-lg font-bold text-red">🍕 Product Control</h3>
      <p class="text-sm text-gray-200 mt-2">
        Manage menu items, pricing, and availability.
      </p>
    </div>

     <div class="glass p-6 rounded-lg hover:scale-[1.02] transition">
    <h3 class="text-lg font-bold text-red">📦 Inventory Management</h3>
    <p class="text-sm text-gray-200 mt-2">
        Ensure product availability.
    </p>
  </div>
  </section>

  <!-- FOOTER -->
  <footer class="footer text-center text-xs text-white py-4">
    © {{ date('Y') }} Domino’s Pizza Admin System • Internal Operations
  </footer>

</div>

</body>
</html>
