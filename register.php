<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Sign Up</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet"/>
  <!-- Country Select CSS -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/country-select-js/2.0.1/css/countrySelect.min.css"/>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <style>
    body {
      background: linear-gradient(135deg, #667eea, #764ba2);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: 'Segoe UI', 'Roboto', 'Helvetica Neue', Arial, sans-serif;
      letter-spacing: 0.01em;
    }
    .signup-card {
      background-color: #ffffff;
      padding: 36px 28px 30px 28px;
      border-radius: 20px;
      box-shadow: 0 8px 32px rgba(102,126,234,0.14);
      width: 100%;
      max-width: 410px;
      animation: fadeInUp 1.1s;
    }
    .signup-card h2 {
      color: #764ba2;
      font-weight: 800;
      letter-spacing: 1px;
      margin-bottom: 1.7rem;
      text-shadow: 0 2px 12px rgba(118,75,162,0.09);
    }
    .form-label {
      color: #667eea;
      font-weight: 600;
      letter-spacing: 0.04em;
    }
    .form-control {
      border-radius: 8px;
      border: 1.5px solid #eaecef;
      font-weight: 500;
      font-size: 1.07rem;
      transition: box-shadow 0.18s;
    }
    .form-control:focus {
      box-shadow: 0 2px 16px 0 rgba(102, 126, 234, 0.13);
      border-color: #764ba2;
    }
    .btn-sky {
      background: linear-gradient(90deg, #10c2dd 0%, #764ba2 100%);
      border: none;
      color: white;
      font-weight: 700;
      font-size: 1.07rem;
      border-radius: 9px;
      transition: background 0.22s, box-shadow 0.22s;
      box-shadow: 0 2px 10px 0 rgba(102, 126, 234, 0.10);
    }
    .btn-sky:hover, .btn-sky:focus {
      background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
      color: #fff;
      box-shadow: 0 6px 24px 0 rgba(118, 75, 162, 0.18);
    }
    .btn-outline-secondary {
      border-radius: 9px;
      font-weight: 600;
      font-size: 1.07rem;
    }
    @keyframes fadeInUp {
      from { opacity: 0; transform: translateY(32px);}
      to   { opacity: 1; transform: translateY(0);}
    }
    @media (max-width: 540px) {
      .signup-card {
        padding: 1em 0.7em 1em 0.7em;
        min-width: 0;
      }
      .d-flex.justify-content-between {
        flex-direction: column;
        gap: 8px;
      }
      .btn-sky, .btn-outline-secondary { width: 100% !important; }
    }
  </style>
</head>
<body>

<div class="signup-card">
  <h2 class="text-center mb-4">Create Account</h2>
  <form id="signupForm" method="POST">
    <div class="mb-3">
      <label class="form-label">Username</label>
      <input type="text" name="username" class="form-control" placeholder="Enter username" required />
    </div>
    <div class="mb-3">
      <label class="form-label">Email</label>
      <input type="email" name="email" class="form-control" placeholder="Enter email" required />
    </div>
    <div class="mb-3">
      <label class="form-label">Password</label>
      <input type="password" name="password" class="form-control" placeholder="Enter password" required />
    </div>
    <div class="mb-3">
      <label class="form-label">Confirm Password</label>
      <input type="password" name="confirm_password" class="form-control" placeholder="Confirm password" required />
    </div>
    <div class="mb-3">
      <label class="form-label">Country</label>
      <br>
      <!-- Country select-js input -->
      <input id="country_selector" name="country" class="form-control" placeholder="Select Country" required type="text" autocomplete="off">
    </div>
    <div class="mb-3">
      <label class="form-label">Industry</label>
      <select name="industry" class="form-control">
        <option value="">Select industry</option>
        <option value="Technology">Technology</option>
        <option value="E-commerce">E-commerce</option>
        <option value="Education">Education</option>
        <option value="Fashion">Fashion</option>
        <option value="Health">Health</option>
        <option value="Travel">Travel</option>
        <option value="Finance">Finance</option>
        <option value="Entertainment">Entertainment</option>
        <option value="Others">Others</option>
      </select>
    </div>
    <div class="mb-3">
      <label class="form-label">Phone (optional)</label>
      <input type="text" name="phone" class="form-control" placeholder="Enter phone number" />
    </div>
    <div class="d-flex justify-content-between">
      <button type="submit" class="btn btn-sky w-25 me-2">Sign Up</button>
      <button type="button" class="btn btn-outline-secondary w-75" onclick="window.location.href='login.php'">Already registered?</button>
    </div>
  </form>
</div>

<!-- Country Select JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/country-select-js/2.0.1/js/countrySelect.min.js"></script>
<script>
  // Initialize the country selector with all countries and default set to Australia
  $("#country_selector").countrySelect({
    defaultCountry: "au" // ISO 2-letter code for Australia
    // By default, all countries will be shown
  });

  document.getElementById("signupForm").addEventListener("submit", function (e) {
    e.preventDefault(); // prevent default form submission

    const formData = new FormData(this);

    fetch("registerdata.php", {
      method: "POST",
      body: formData
    })
    .then(response => response.json())
    .then(data => {
      Swal.fire({
        icon: data.status === "success" ? "success" : "error",
        title: data.message,
        showConfirmButton: true,
        confirmButtonText: "OK",
        allowOutsideClick: false
      }).then(() => {
        if (data.status === "success") {
          window.location.href = "login.php";
        }
      });
    })
    .catch(() => {
      Swal.fire("Error", "Something went wrong.", "error");
    });
  });
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>