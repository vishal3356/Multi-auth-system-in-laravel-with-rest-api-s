<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>@yield('title','User')</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  @vite('resources/js/app.js')
</head>
<body class="bg-light">
  <nav class="navbar navbar-expand-lg navbar-light bg-primary">
    <div class="container">
      <a class="navbar-brand text-white" href="{{ route('user.login') }}">User Portal</a>
    </div>
  </nav>

  <div class="container py-5">
    @yield('content')
  </div>
</body>
</html>