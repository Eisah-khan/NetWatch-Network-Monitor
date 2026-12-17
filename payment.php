<?php
session_start(); ?>
<?php include 'header.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Select Payment Plan</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <style>
    body {
      background: linear-gradient(135deg, #667eea, #764ba2);
      min-height: 100vh;
    }
    .plan-card {
      border-radius: 16px;
      box-shadow: 0 4px 16px rgba(102,126,234,0.10);
      padding: 32px 24px;
      margin-bottom: 32px;
      border: 2px solid #f0f0f0;
      transition: border-color 0.2s, box-shadow 0.2s;
      background: #fff;
    }
    .plan-card:hover, .plan-card:focus-within {
      border-color: #10c2dd;
      box-shadow: 0 8px 32px rgba(16,194,221,0.12);
    }
    .plan-title {
      margin-bottom: 12px;
      font-weight: 700;
      font-size: 1.3rem;
      color: #764ba2;
    }
    .plan-price {
      font-size: 2.1rem;
      font-weight: 700;
      color: #10c2dd;
      margin-bottom: 16px;
    }
    .plan-feature {
      text-align: left;
      color: #4c4c4c;
    }
    .btn-primary {
      background: linear-gradient(90deg, #10c2dd 0%, #764ba2 100%);
      border: none;
      font-weight: 600;
      letter-spacing: .02em;
      font-size: 1.09rem;
      border-radius: 10px;
    }
    .btn-primary:hover {
      background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
    }
    .modal-content {
      border-radius: 16px;
      box-shadow: 0 4px 24px rgba(102,126,234,0.14);
    }
    .modal-title {
      color: #10c2dd;
      font-weight: 700;
    }
    .form-label {
      color: #764ba2;
      font-weight: 600;
    }
  </style>
</head>
<body>
<div class="container" style="margin-top:60px;">
  <h2 class="text-center mb-4 fw-bold" style="color:#764ba2;">Choose Your Plan</h2>
  <div class="row justify-content-center">
    <!-- Weekly Plan -->
    <div class="col-md-4 mb-4">
      <div class="plan-card text-center">
        <div class="plan-title">Weekly</div>
        <div class="plan-price">$5</div>
        <ul class="list-unstyled mb-4 plan-feature">
          <li>🔹 Analyze up to <b>10</b> websites/week</li>
          <li>⏰ Valid for 7 days</li>
          <li>📈 Basic analytics features</li>
        </ul>
        <button class="btn btn-primary" onclick="openPaymentModal('weekly', 5)">Choose Weekly</button>
      </div>
    </div>
    <!-- Monthly Plan -->
    <div class="col-md-4 mb-4">
      <div class="plan-card text-center">
        <div class="plan-title">Monthly</div>
        <div class="plan-price">$15</div>
        <ul class="list-unstyled mb-4 plan-feature">
          <li>🔹 Analyze up to <b>100</b> websites/month</li>
          <li>⏰ Valid for 30 days</li>
          <li>📊 Extended analytics features</li>
        </ul>
        <button class="btn btn-primary" onclick="openPaymentModal('monthly', 15)">Choose Monthly</button>
      </div>
    </div>
    <!-- Yearly Plan -->
    <div class="col-md-4 mb-4">
      <div class="plan-card text-center">
        <div class="plan-title">Yearly</div>
        <div class="plan-price">$99</div>
        <ul class="list-unstyled mb-4 plan-feature">
          <li>🔹 Analyze up to <b>1000</b> websites/year</li>
          <li>⏰ Valid for 365 days</li>
          <li>🌟 All analytics features + priority support</li>
        </ul>
        <button class="btn btn-primary" onclick="openPaymentModal('yearly', 99)">Choose Yearly</button>
      </div>
    </div>
  </div>
</div>

<!-- Payment Modal -->
<div class="modal fade" id="paymentModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content p-3">
      <div class="modal-header">
        <h5 class="modal-title">Enter Card Details</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <form id="fakePaymentForm">
          <input type="hidden" id="selectedPlan" name="plan">
          <input type="hidden" id="selectedAmount" name="amount">
          <div class="mb-3">
            <label class="form-label">Cardholder Name</label>
            <input type="text" class="form-control" name="username" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Card Number</label>
            <input type="text" class="form-control" name="card_number" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Expiry</label>
            <input type="text" class="form-control" name="expiry" placeholder="MM/YY" required>
          </div>
          <div class="mb-3">
            <label class="form-label">CVV</label>
            <input type="text" class="form-control" name="cvv" required>
          </div>
          <button type="submit" class="btn btn-success w-100">Pay Now</button>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
  function openPaymentModal(plan, amount) {
    document.getElementById('selectedPlan').value = plan;
    document.getElementById('selectedAmount').value = amount;
    new bootstrap.Modal(document.getElementById('paymentModal')).show();
  }

  document.getElementById('fakePaymentForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const form = e.target;
    const formData = new FormData(form);

    fetch('process_payment.php', {
      method: 'POST',
      body: formData
    })
    .then(response => response.text())
    .then(data => {
      Swal.fire('Success', 'Payment completed successfully!', 'success')
        .then(() => {
          window.location.href = 'mywebiste.php?subscribed=1';
        });
    });
  });

  // Optional: Popup on page load
  window.onload = function() {
    Swal.fire({
      icon: 'info',
      title: 'Choose a Subscription Plan',
      text: 'Unlock more website analyses and features with a paid plan!',
      confirmButtonText: 'OK'
    });
  };
</script>
</body>
</html>
<?php include 'footer.php'; ?>