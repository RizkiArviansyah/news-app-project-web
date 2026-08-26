<!DOCTYPE html>
<html lang="en">
  <head>
    <title>AdminX - Login</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <link rel="stylesheet" type="text/css" href="backend/dist/css/adminx.css" media="screen" />
  </head>
  <body>
    <div class="adminx-container d-flex justify-content-center align-items-center">
      <div class="page-login">
        <div class="text-center">
          <a class="navbar-brand mb-4 h1" href="login.html">
            <img src="frontend/assets/img/logo/logo.png" style="width: 150px;" >
          </a>
        </div>
        
        <div class="card mb-0">
          <div class="card-body">
            <form action="{{ url('/login-post') }}" method="POST">
                @csrf
              <div class="form-group">
                <label for="exampleDropdownFormEmail1" class="form-label">Email or username</label>
                <input type="email" class="form-control" id="input-email" placeholder="Masukan Email atau Username" name="email-username">
                @error('email-username')
                <small id="error-email" class="text-danger">{{ $message }}</small>
                @enderror
           
              <div class="form-group">
                <label for="exampleDropdownFormPassword1" class="form-label">Password</label>
                <input type="password" class="form-control" id="input-password" placeholder="Password" name="password">
                @error('password')
                <small id="error-password" class="text-danger">{{ $message }}</small>
                @enderror
              </div>

              <div class="form-group">
                <div class="custom-control custom-checkbox">
                  <input type="checkbox" class="custom-control-input" id="customCheck1">
                  <label class="custom-control-label" for="customCheck1">Remember me</label>
                </div>
              </div>
              <button type="submit" class="btn btn-sm btn-block btn-danger">Sign in</button>
            </form>
          </div>
        </div>
      </div>
    </div>

    <!-- If you prefer jQuery these are the required scripts -->
    <script src="https://code.jquery.com/jquery-3.2.1.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.3/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0-beta.2/js/bootstrap.min.js"></script>
    <script src="backend/dist/js/vendor.js"></script>
    <script src="backend/dist/js/adminx.js"></script>
    <script>
    $(document).ready(function () {
      $('#input-email').on('input', function () {
        $('#error-email').hide();
      });

      $('#input-password').on('input', function () {
        $('#error-password').hide();
      });
    });
  </script>


    <!-- If you prefer vanilla JS these are the only required scripts -->
    <!-- script src="backend/dist/js/vendor.js"></script>
    <script src="backend/dist/js/adminx.vanilla.js"></script-->
  </body>
</html>