

<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Students List</title>

  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" crossorigin="anonymous">
</head>
<body>
<div class="container mt-5">
@if(session('error'))
    <p style="color:red">{{ session('error') }}</p>
@endif
<h2>Login</h2>
<p>(email: 1234@gmail.com) (password:1234qwe) it have addmin access</p>
<p>(email: disha@gmail.com) (password:dishanta) it have user access</p>
<form method="POST" action="{{ route('login') }}">
        @csrf
  <div class="form-row">
    <div class="form-group col-md-6">
      <label for="inputEmail4">Email</label>
      <input type="email" name="email" class="form-control" id="inputEmail4">
    </div>
    <div class="form-group col-md-6">
      <label for="inputPassword4">Password</label>
      <input type="password" name="password" class="form-control" id="inputPassword4">
    </div>
  </div>

  <button type="submit" class="btn btn-primary">Sign in</button>
</form>
<p>Don't have an account? <a href="{{ route('register') }}">Register</a></p>
</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
