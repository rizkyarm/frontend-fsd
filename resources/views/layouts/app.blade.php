<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My App</title>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <a class="navbar-brand" href="#">My App</a>
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav ml-auto">
                @if (session('user') && session('user') ['name'])
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('products.index') }}">Products</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('tasks.index') }}">Task</a>
                    </li>
                @endif
                 
                @if(session('api_token'))
                    <li class="nav-item">
                        <a class="nav-link" href="/">{{ session('user')['name'] }}</a>
                    </li>
                    <li class="nav-item">
                        <form action="{{ route('logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-link nav-link">Logout</button>
                        </form>
                    </li>
                @else
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('login') }}">Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('register') }}">Register</a>
                    </li>
                @endif
            </ul>
        </div>
    </nav>  

    @if(session('success'))
        <div class="container mt-4">
            <div class="alert alert-success">
                <span class="font-weight-bold">Success!</span> {{ session('success') }}
            </div>
        </div>
    @endif

        @if($errors->any())
            <div class="container mt-4">
                <div class="alert alert-danger">
                    <span class="font-weight-bold">Error!</span> {{ $errors->first() }}
                </div>
            </div>
        @endif
    <div class="container mt-4">
        @yield('content')
    </div>
    <script>
        setTimeout(() => {
            const alert = document.querySelector('.alert');
            if (alert) {
                alert.remove();
            }
        }, 5000);
    </script>
</body>
</html>