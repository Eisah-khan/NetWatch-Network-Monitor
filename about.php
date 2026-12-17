<?php
session_start(); ?>
<?php include('header.php'); ?>
<style>
  :root {
    --primary-color: #1c2d61;
    --secondary-color: #667eea;
    --accent-color: #764ba2;
    --light-bg: #f8f9fa;
    --text-dark: #2d3748;
    --text-light: #718096;
    --gradient: linear-gradient(135deg, #667eea, #764ba2);
  }

  body {
    font-family: 'Segoe UI', 'Roboto', 'Helvetica Neue', Arial, sans-serif;
    background: var(--gradient);
    letter-spacing: 0.02em;
  }

  .about-hero {
    background: var(--gradient);
    color: #fff;
    padding: 100px 20px 90px 20px;
    text-align: center;
    position: relative;
    overflow: hidden;
    border-bottom-left-radius: 40px;
    border-bottom-right-radius: 40px;
    box-shadow: 0 12px 40px 0 rgba(102,126,234,0.12);
  }
  .about-hero h1 {
    font-size: 3.1rem;
    font-weight: 800;
    margin-bottom: 1rem;
    animation: fadeInDown 1s;
    letter-spacing: 1px;
    text-shadow: 0 3px 16px rgba(118,75,162,0.10);
  }
  .about-hero .lead {
    font-size: 1.35rem;
    max-width: 800px;
    margin: 0 auto;
    opacity: 0.93;
    font-weight: 500;
    animation: fadeInUp 1.1s;
  }

  .about-content {
    background: #fff;
    padding: 60px 45px 40px 45px;
    border-radius: 28px;
    box-shadow: 0 10px 48px rgba(102,126,234,0.11);
    margin-top: -54px;
    z-index: 1;
    position: relative;
    animation: fadeInUp 1.1s;
  }

  .about-card {
    background: var(--light-bg);
    padding: 32px 18px 26px 18px;
    border-radius: 16px;
    transition: all 0.35s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    height: 100%;
    border: 1.5px solid #f3e9fc;
    box-shadow: 0 4px 15px rgba(118,75,162,0.07);
  }
  .about-card:hover {
    box-shadow: 0 18px 36px rgba(118,75,162,0.16);
    transform: translateY(-10px) scale(1.025);
    background: #fff;
    border: 1.5px solid var(--accent-color);
  }

  .icon-box {
    font-size: 42px;
    color: var(--secondary-color);
    margin-bottom: 20px;
    transition: transform 0.3s, color 0.3s;
    filter: drop-shadow(0 3px 12px rgba(118,75,162,0.09));
  }
  .about-card:hover .icon-box {
    transform: scale(1.14) rotate(-3deg);
    color: var(--accent-color);
  }

  .about-card h5 {
    font-size: 1.45rem;
    margin-bottom: 15px;
    color: var(--primary-color);
    font-weight: 700;
    letter-spacing: 0.5px;
  }
  .about-card p {
    color: var(--text-light);
    line-height: 1.67;
    font-size: 1.08rem;
    font-weight: 500;
  }

  .team-section {
    padding: 76px 0 30px 0;
  }
  .team-section h3 {
    font-size: 2.25rem;
    margin-bottom: 48px;
    color: var(--primary-color);
    position: relative;
    display: inline-block;
    font-weight: 800;
    letter-spacing: 1px;
  }
  .team-section h3::after {
    content: '';
    position: absolute;
    bottom: -15px;
    left: 50%;
    transform: translateX(-50%);
    width: 66px;
    height: 4px;
    background: var(--secondary-color);
    border-radius: 2px;
  }
  .team-member {
    margin-bottom: 30px;
    transition: all 0.3s;
  }
  .team-member:hover {
    transform: translateY(-7px) scale(1.025);
  }
  .team-member img {
    width: 185px;
    height: 185px;
    object-fit: cover;
    border-radius: 50%;
    border: 6px solid #fff;
    box-shadow: 0 10px 30px rgba(102,126,234,0.10);
    transition: all 0.3s;
    background: #fff;
  }
  .team-member:hover img {
    border-color: var(--secondary-color);
    box-shadow: 0 15px 50px rgba(118,75,162,0.14);
  }
  .team-member h5 {
    margin-top: 21px;
    font-size: 1.18rem;
    color: var(--text-dark);
    font-weight: 700;
    letter-spacing: 0.3px;
  }
  .team-member p {
    color: var(--accent-color);
    font-weight: 600;
    font-size: 1.08rem;
    margin-bottom: 0;
    margin-top: 4px;
    letter-spacing: 0.1px;
  }
  @media (max-width: 768px) {
    .about-hero {
      padding: 66px 8px 60px 8px;
      border-radius: 0 0 30px 30px;
    }
    .about-hero h1 {
      font-size: 2.2rem;
    }
    .about-content {
      padding: 25px 7px 22px 7px;
      margin-top: -36px;
    }
    .team-section {
      padding: 40px 0 10px 0;
    }
    .team-section h3 {
      font-size: 1.45rem;
      margin-bottom: 27px;
    }
    .team-member img {
      width: 115px;
      height: 115px;
    }
  }

  @keyframes fadeInDown {
    from { opacity: 0; transform: translateY(-36px);}
    to   { opacity: 1; transform: translateY(0);}
  }
  @keyframes fadeInUp {
    from { opacity: 0; transform: translateY(36px);}
    to   { opacity: 1; transform: translateY(0);}
  }
</style>

<!-- Hero Section -->
<div class="about-hero">
  <div class="container">
    <h1>About Our Company</h1>
    <p class="lead">We build better experiences with passion, innovation, and integrity to transform your digital journey.</p>
  </div>
</div>

<!-- About Content -->
<div class="container about-content">
  <div class="row text-center mb-5">
    <div class="col-md-4 mb-4 mb-md-0">
      <div class="about-card">
        <div class="icon-box"><i class="fas fa-bullseye"></i></div>
        <h5>Our Mission</h5>
        <p>To empower users by delivering top-notch services with integrity, simplicity, and care through innovative solutions.</p>
      </div>
    </div>
    <div class="col-md-4 mb-4 mb-md-0">
      <div class="about-card">
        <div class="icon-box"><i class="fas fa-lightbulb"></i></div>
        <h5>Our Vision</h5>
        <p>To be a global leader in user-centric platforms that inspire trust, creativity, and technological advancement.</p>
      </div>
    </div>
    <div class="col-md-4">
      <div class="about-card">
        <div class="icon-box"><i class="fas fa-users"></i></div>
        <h5>Our Values</h5>
        <p>We believe in transparency, excellence, collaboration, and lifelong learning to drive meaningful impact.</p>
      </div>
    </div>
  </div>

  <!-- Team Section -->
  <div class="team-section text-center">
    <h3 class="mb-5">Meet Our Team</h3>
    <div class="row justify-content-center">
      <div class="col-md-4 team-member">
        <img src="./images/member3.jpeg" alt="Eisah Khan - Developer" class="img-fluid">
        <h5>Eisah Khan</h5>
        <p>Developer</p>
      </div>
    </div>
  </div>
</div>

<?php include('footer.php'); ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</body>
</html>