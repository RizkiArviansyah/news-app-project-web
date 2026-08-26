<!DOCTYPE html>
<html lang="en">
  <head>
    <title>AdminX - The last Admin template you'll ever need</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @include('part_be.css')
    @stack('css')
  </head>
  <body>
   
    <div class="adminx-container">
    @include('part_be.navbar')
    @include('part_be.sidebar')
      <!-- adminx-content-aside -->
      <div class="adminx-content">
        <div class="adminx-main-content">
            @yield('content')
            
        </div>
      </div>
    </div>

    <!-- If you prefer jQuery these are the required scripts -->

    @include('part_be.js')
    <!-- If you prefer vanilla JS these are the only required scripts -->
    <!-- script src="backend/dist/js/vendor.js"></script>
    <script src="backend/dist/js/adminx.vanilla.js"></script-->
    @stack('js')
  </body>
</html>