<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Amplify</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
</head>
<body class="bg-dark">
<script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>

<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container">

    <a class="navbar-brand fw-semibold" href="#">Amplify</a>

    <div id="menu" class="collapse navbar-collapse">
      <ul class="navbar-nav ms-5">
        <li class="nav-item">
            <a class="nav-link text-white" href="#">Home</a>
        </li>
        <li class="nav-item">
            <a class="nav-link text-white" href="#">Work</a>
        </li>
        <li class="nav-item">
            <a class="nav-link text-white" href="#">Process</a>
        </li>
        <li class="nav-item">
            <a class="nav-link text-white" href="#">Contact</a>
        </li>
      </ul>
      <div class="ms-auto">
        <button class="btn btn-dark px-4">Login</button>
      </div>
    </div>
  </div>
</nav>
<div class="container mt-5">
  <div class="row align-items-center">
    <div class="col-lg-6 text-white">
      <h1 class="mb-4">We do things right</h1>

      <p class="text-white-50">
        Lorem ipsum dolor, sit amet consectetur adipisicing elit. Sunt odit iure magni.
        Atque repellendus sapiente mollitia officiis minima! Earum eveniet sed blanditiis,
        beatae rerum mollitia minus aliquid alias et. Quod! Lorem ipsum dolor sit amet
        consectetur adipisicing elit.
      </p>
      <button class="btn btn-outline-light">
        GET STARTED
      </button>
    </div>

    <div class="col-lg-6 mt-4 mt-lg-0 ">
      <div class="p-1 text-center">
        <img src="./img/fondo.png" class="img-fluid" alt="">

      </div>
    </div>
  </div>
</div>
</body>
</html>