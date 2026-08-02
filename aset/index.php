<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="generator" content="Jekyll v4.1.1">
    <title>LOGIN</title>

    <link rel="canonical" href="https://getbootstrap.com/docs/4.5/examples/floating-labels/">

    <!-- Bootstrap core CSS -->
<link href="assets/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
      .bd-placeholder-img {
        font-size: 1.125rem;
        text-anchor: middle;
        -webkit-user-select: none;
        -moz-user-select: none;
        -ms-user-select: none;
        user-select: none;
      }

      @media (min-width: 768px) {
        .bd-placeholder-img-lg {
          font-size: 3.5rem;
        }
      }
    </style>
    <!-- Custom styles for this template -->
    <link href="assets/dist/css/floating-labels.css" rel="stylesheet">
  </head>
  <body>
    <form class="form-signin" method="POST" action="cek_login.php">
  <div class="text-center mb-4">
    <img class="mb-4" src="logo/nusput.png" alt="" width="100" height="100">
    <h1 class="h3 mb-3 font-weight-normal">LOGIN</h1>
    <p>Masukan Username dan Password</p>
  </div>

  <div class="form-label-group">
    <input type="text" class="form-control" name="username" placeholder="Masukan Username Anda" required autofocus>
    <label>Masukan Username Anda</label>
  </div>

  <div class="form-label-group">
    <input type="password" class="form-control" name="password" placeholder="Masukan Password Anda" required>
    <label>Masukan Password Anda</label>
  </div>
  
  <div class="form-label-group">
    <select class="form-control" name="level">
	<option value="Admin">Admin</option>
	<option value="TK">TK</option>
	<option value="SD">SD</option>
	<option value="SMP">SMP</option>
	<option value="SMA">SMA</option>
	<option value="SMK1">SMK 1</option>
	<option value="SMK2">SMK 2</option>
	<option value="STIFERA">Stifera</option>
  </div>

  <div class="checkbox mb-3">
    <label>
      <input type="checkbox" value="remember-me"> Remember me
    </label>
  </div>
  <button class="btn btn-lg btn-primary btn-block" type="submit">Login</button>
  <p class="mt-5 mb-3 text-muted text-center">&copy; Nusaputera 2022</p>
</form>
</body>
</html>
