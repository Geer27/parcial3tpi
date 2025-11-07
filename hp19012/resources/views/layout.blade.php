<!DOCTYPE html>
<html>
<head>
    <title>HP19012</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; padding: 20px; }
        nav { background: #333; padding: 10px; margin-bottom: 20px; }
        nav a { color: white; padding: 10px; text-decoration: none; display: inline-block; }
        nav a:hover { background: #555; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background: #f2f2f2; }
        form { max-width: 500px; }
        label { display: block; margin-top: 10px; }
        input, select { width: 100%; padding: 8px; margin-top: 5px; }
        button { padding: 10px 20px; margin-top: 10px; cursor: pointer; }
        .error { color: red; font-size: 0.9em; }
    </style>
</head>
<body>
    <nav>
        <a href="/">Inicio</a>
        <a href="{{ route('credito.index') }}">Simulador Crédito</a>
        <a href="{{ route('departamentos.index') }}">Departamentos</a>
        <a href="{{ route('clientes.index') }}">Clientes</a>
    </nav>

    @yield('content')
</body>
</html>
