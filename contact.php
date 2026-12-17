<?php
session_start(); ?><!-- Contact Us Section -->
<?php include('header.php'); ?>
<style>
  .contact-hero {
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: #fff;
    padding: 70px 0 40px 0;
    text-align: center;
    border-bottom-left-radius: 40px;
    border-bottom-right-radius: 40px;
    box-shadow: 0 8px 32px 0 rgba(102,126,234,0.10);
    animation: fadeInDown 1s;
  }
  .contact-hero h2 {
    font-weight: 800;
    font-size: 2.5rem;
    letter-spacing: 1px;
    margin-bottom: 8px;
    text-shadow: 0 3px 16px rgba(118,75,162,0.09);
  }
  .contact-hero p {
    opacity: 0.92;
    font-size: 1.13rem;
    font-weight: 500;
    margin-bottom: 0;
  }
  .contact-form-card {
    padding: 2.25rem 2.2rem 2.2rem 2.2rem;
    border-radius: 18px;
    background: #fff;
    box-shadow: 0 8px 32px 0 rgba(31,38,135,0.11);
    margin-top: -50px;
    animation: fadeInUp 1s;
  }
  .form-label {
    font-weight: 600;
    color: #764ba2;
    letter-spacing: 0.04em;
  }
  .form-control {
    border-radius: 8px !important;
    border: 1.5px solid #eaecef !important;
    font-weight: 500;
    font-size: 1.07rem;
    transition: box-shadow 0.2s;
  }
  .form-control:focus {
    box-shadow: 0 2px 16px 0 rgba(102, 126, 234, 0.13);
    border-color: #764ba2;
  }
  .btn-contact {
    background: linear-gradient(90deg, #10c2dd 0%, #764ba2 100%);
    color: #fff;
    font-weight: 700;
    font-size: 1.13rem;
    padding: 10px 34px;
    border-radius: 9px;
    border: none;
    box-shadow: 0 2px 10px 0 rgba(102, 126, 234, 0.10);
    transition: background 0.25s, box-shadow 0.25s;
  }
  .btn-contact:hover, .btn-contact:focus {
    background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
    box-shadow: 0 6px 24px 0 rgba(118, 75, 162, 0.18);
  }
  @keyframes fadeInDown {
    from { opacity: 0; transform: translateY(-36px);}
    to   { opacity: 1; transform: translateY(0);}
  }
  @keyframes fadeInUp {
    from { opacity: 0; transform: translateY(36px);}
    to   { opacity: 1; transform: translateY(0);}
  }
  @media (max-width: 768px) {
    .contact-hero {
      padding: 38px 0 22px 0;
      border-radius: 0 0 24px 24px;
    }
    .contact-hero h2 {
      font-size: 1.45rem;
    }
    .contact-form-card {
      padding: 1em 0.5em 1em 0.5em;
      margin-top: -22px;
    }
  }
</style>

<div class="contact-hero">
  <div class="container">
    <h2>Contact Us</h2>
    <p>Have questions, feedback, or need support? Our team is here to help you anytime!</p>
  </div>
</div>

<div class="container">
  <div class="row justify-content-center">
    <div class="col-lg-7 col-md-9">
      <div class="contact-form-card mt-4">
        <form method="post" action="contact_action.php" autocomplete="off">
          <div class="mb-3">
            <label class="form-label" for="name">Your Name</label>
            <input type="text" name="name" id="name" class="form-control" required placeholder="Enter your name">
          </div>
          <div class="mb-3">
            <label class="form-label" for="email">Your Email</label>
            <input type="email" name="email" id="email" class="form-control" required placeholder="Enter your email">
          </div>
          <div class="mb-3">
            <label class="form-label" for="message">Message</label>
            <textarea name="message" id="message" class="form-control" rows="5" required placeholder="Type your message here"></textarea>
          </div>
          <div class="d-grid">
            <button type="submit" class="btn btn-contact">Send Message</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<?php include('footer.php'); ?>