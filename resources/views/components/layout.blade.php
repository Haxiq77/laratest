<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Home Page</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
    }

    /* Navbar */
    .navbar-custom {
      background-color: #9bbde5ff;
      height: 60px;
    }

    /* Welcome text */
    .welcome-text {
      margin-top: 200px;
      text-align: center;
      font-size: 3rem;
      font-weight: bold;
    }

    /* Caption */
    .welcome-caption {
      margin-top: 15px;
      text-align: center;
      font-size: 1.5rem;
      color: #181414ff;
    }
  </style>
</head>
<body>

  <!-- Navbar -->
  <nav class="navbar navbar-custom d-flex justify-content-end align-items-center px-3">
    <button class="btn btn-light  me-2">Log In</button>
    <button class="btn btn-info">Sign Up</button>
  </nav>

 
    {{ $slot }}
</body>
</html>