<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Practice website</title>
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

</head>
<body>
    <nav>
        <ul>
            <li class=""><a class="{{request()->routeIs('eqoluent.index') ? 'active' : ''}}" href="{{route('eqoluent.index')}}" class="text-decoration-none">Eqoluent Crud</a></li>
        </ul>
    </nav>
    @yield('content')
    <footer>this is footer</footer>
</body>
</html>