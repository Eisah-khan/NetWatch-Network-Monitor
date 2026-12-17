<body class="d-flex flex-column min-vh-100">

  <!-- Your main content container -->
  <main class="flex-grow-1">
    <!-- Example content -->
    <div class="container py-5">
      <!-- Page content goes here -->
    </div>
  </main>

  <!-- Footer at bottom -->
  <footer class="site-footer mt-auto" style="background: linear-gradient(135deg, #667eea, #764ba2); color: #fff; box-shadow: 0 -8px 32px 0 rgba(102,126,234,0.10); border-top-left-radius: 24px; border-top-right-radius: 24px;">
    <div class="container text-center py-4">
      <ul class="foote_bottom_ul_amrc list-inline mb-3" style="padding:0;">
        <li class="list-inline-item mx-2"><a href="#" class="text-white fw-semibold">Home</a><span class="circle ms-1"></span></li>
        <li class="list-inline-item mx-2"><a href="#" class="text-white fw-semibold">My Website</a><span class="circle ms-1"></span></li>
        <li class="list-inline-item mx-2"><a href="#" class="text-white fw-semibold">Add Website</a><span class="circle ms-1"></span></li>
        <li class="list-inline-item mx-2"><a href="#" class="text-white fw-semibold">About Us</a></li>
      </ul>
      <ul class="social-icons list-inline mb-3">
        <li class="list-inline-item mx-1">
          <a href="#" class="text-white fs-4" style="transition:color 0.2s;"><i class="bi bi-facebook"></i></a>
        </li>
        <li class="list-inline-item mx-1">
          <a href="#" class="text-white fs-4" style="transition:color 0.2s;"><i class="bi bi-twitter"></i></a>
        </li>
        <li class="list-inline-item mx-1">
          <a href="#" class="text-white fs-4" style="transition:color 0.2s;"><i class="bi bi-instagram"></i></a>
        </li>
      </ul>
      <p class="copyright-text mb-0" style="font-size:1.05rem; letter-spacing:0.03em;">
        © 2025 <span style="font-weight:700; color:#10c2dd;">NetWatch</span>. All Rights Reserved.
      </p>
    </div>
  </footer>

  <!-- Bootstrap icons (if not already included elsewhere) -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

  <!-- Bootstrap Bundle (once is enough) -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

  <style>
    .foote_bottom_ul_amrc .circle {
      display: inline-block;
      width: 7px;
      height: 7px;
      background: #fff;
      border-radius: 50%;
      margin-left: 5px;
      vertical-align: middle;
      opacity: 0.25;
      transition: opacity 0.2s;
    }
    .foote_bottom_ul_amrc li:last-child .circle { display: none; }
    .foote_bottom_ul_amrc a:hover,
    .social-icons a:hover {
      color: #10c2dd !important;
      text-decoration: underline;
    }
    .site-footer {
      font-family: 'Segoe UI', 'Roboto', 'Helvetica Neue', Arial, sans-serif;
      letter-spacing: 0.01em;
    }
    .social-icons a {
      transition: color 0.2s, transform 0.2s;
      display: inline-block;
    }
    .social-icons a:hover {
      color: #ffd86b !important;
      transform: scale(1.14) rotate(-3deg);
    }
  </style>
</body>