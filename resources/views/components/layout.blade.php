<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Home Page</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- ✅ Font Awesome for star icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
    }

    /* Navbar */
    .navbar-custom {
      background-color: #ffffff;   /* White navbar */
      height: 60px;
      border-bottom: 2px solid #000000; /* Black line under navbar */
      position: relative;
      z-index: 2; /* keep navbar above video */
    }

    /* Auth Buttons */
    .btn-auth {
      background-color: #ffffff;  /* White background */
      color: #000000;             /* Black text */
      border: 1px solid #000000;  /* Black border */
      transition: all 0.3s ease;
      border-radius: 6px;         /* Rounded corners */
      padding: 5px 15px;
    }

    .btn-auth:hover,
    .btn-auth:focus {
      background-color: #000000; /* Black background */
      color: #ffffff;            /* White text */
    }

    /* Welcome text */
    .welcome-text {
      text-align: left;
      font-size: 2.5rem;
      font-weight: bold;
      margin-top: 50px;
      color: #ffffff;   /* bright white */
    }

    /* Caption */
    .welcome-caption {
      text-align: left;
      font-size: 1.5rem;
      color: #f1f1f1;   /* softer white */
      margin-top: 10px;
    }

    /* Logo */
    .navbar-logo {
      height: 40px;
    }

    /* Fullscreen background video */
    #bg-video {
      position: fixed;
      top: 0;
      left: 0;
      min-width: 100%;
      min-height: 100%;
      object-fit: cover;
      z-index: -1; /* behind everything */
    }

    /* Content overlay */
    .home-section {
      position: relative;
      z-index: 1;
      min-height: 100vh;
      padding: 40px;
    }
  </style>
</head>
<body>

  <!-- Background Video -->
  <video autoplay muted loop playsinline id="bg-video">
    <source src="{{ asset('videos/background.mp4') }}" type="video/mp4">
    Your browser does not support the video tag.
  </video>

<!-- Navbar -->
<nav class="navbar navbar-custom d-flex justify-content-between align-items-center px-3">
  <!-- Left: Logo -->
  <a href="/" class="d-flex align-items-center">
    <img src="/images/home button.png" alt="Home Button Logo" class="navbar-logo">
  </a>

  <!-- Right: Auth Section -->
  <div class="d-flex align-items-center">
      @auth
          <span class="me-3 fw-bold text-dark">{{ auth()->user()->name }}</span>
          <form method="POST" action="/logout" class="d-inline">
              @csrf
              <button type="submit" class="btn btn-auth">Logout</button>
          </form>
      @else
          <a href="/signin" class="btn btn-auth me-2">Sign In</a>
          <a href="/register" class="btn btn-auth">Sign Up</a>
      @endauth
  </div>
</nav>


  <!-- Page Content -->
  <div class="container-fluid home-section">
    {{ $slot }}
  </div>

</body>
</html>