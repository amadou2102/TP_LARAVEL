<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <title>Student Manager - AMADOU TIDIANE DIALLO</title>
 <!--    <style>
        body { font-family: sans-serif; margin: 0; padding-top: 60px; }
        header, footer { background: #333; color: white; padding: 10px; position: fixed; width: 100%; }
        header { top: 0; }
        footer { bottom: 0; text-align: center; }
        nav a { color: white; margin-right: 15px; text-decoration: none; }
        .container { max-width: 1200px; margin: 20px auto; padding: 0 15px; }
        .alert { padding: 10px; margin-bottom: 20px; border-radius: 4px; }
        .alert-success { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alert-error { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
    </style>-->
</head>
<body class="d-flex flex-column min-vh-100">

    <header class="bg-dark text-white p-3 mb-4 fixed-top">
    
        <h1>BIENVENUE DANS LA GESTION STUDENT MANAGER</h1>
        <nav class="mt-2">
            <a href="{{ route('filieres.index') }}">Filières</a>
            <a href="{{ route('etudiants.index') }}">Étudiants</a>
        </nav>
    </header>

   <main class="flex-grow-1">
     <div class="container mt-4">
            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif
            @if (session('error'))
                <div class="alert alert-error">
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')
        </div>
   </main>

    <footer class="bg-dark text-white text-center py-3">
        <p>&copy; 2025 Student Manager AMADOU TIDIANE DIALLO</p>
    </footer>

</body>
</html>