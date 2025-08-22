<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>NVL Admin - @yield('title','Dashboard')</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet"/>
  <style>
    body{background:#f5f7fb}
    .sidebar{position:fixed;top:0;left:0;height:100vh;width:240px;background:#0f172a;color:#fff;padding:16px}
    .sidebar a{display:block;color:#cbd5e1;text-decoration:none;padding:10px 12px;border-radius:8px;margin:4px 0}
    .sidebar a:hover{background:#1e293b;color:#fff}
    .content{margin-left:260px;padding:20px}
    .card{border-radius:14px}
  </style>
</head>
<body>
  <div class="sidebar">
    <h4 class="mb-3">NVL Admin</h4>
    <a href="{{ route('admin.dashboard') }}"><i class="fa fa-gauge"></i> Dashboard</a>
    <a href="{{ route('teams.index') }}"><i class="fa fa-users"></i> Teams</a>
    <a href="{{ route('players.index') }}"><i class="fa fa-user"></i> Players</a>
    <a href="{{ route('matches.index') }}"><i class="fa fa-table"></i> Matches</a>
  </div>
  <div class="content">
    @if(session('ok'))<div class="alert alert-info">{{ session('ok') }}</div>@endif
    @yield('content')
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
