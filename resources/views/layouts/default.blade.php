<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield("title", "To Do List")</title>
    <link href="{{asset('assets/css/bootstrap.min.css')}}" rel="">
    @yield('style')
  </head>
  <body class="d-flex align-items-center py-4 bg-body-tertiary">
  <div>
    @yield('content')
  </div>
    <script src="{{asset('assets/js/bootstrap.bundle.min.js')}}"></script>
  </body>
</html>