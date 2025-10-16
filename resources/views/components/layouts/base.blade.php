<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titulo')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    @include('partials.menu')
    <div class="container mt-4">
        @yield('contenido')
    </div>
    <table class="table table-dark">
        <thead>
            Usuarios
        </thead>
        <tbody>
            <tr class="table-active">
                <th scope="row">1</th>
                <td>christ</td>
                <td>Doe</td>
                <td class="table-active">@social</td>
            </tr>
            <tr>
                <th scope="row">2</th>
                <td>Paul</td>
                <td>doeg</td>
                <td class="table-active">@social</td>
            </tr>
            <tr>
                <th scope="row">3</th>
                <td>John</td>
                <td>Doe</td>
                <td class="table-active">@social</td>
            </tr>
        </tbody>
    </table>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
