<!DOCTYPE html>
<html>
<head>
    <title>Posts App</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-3">
    <div class="container">
        <a class="navbar-brand" href="{{ route('posts.index') }}">All Posts</a>
        <a class="btn btn-success" href="{{ route('posts.create') }}">Create Post</a>
    </div>
</nav>
<div class="container">
    @yield('content')
</div>
</body>
</html>
