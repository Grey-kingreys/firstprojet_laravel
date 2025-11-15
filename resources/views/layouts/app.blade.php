<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Mon Application')</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        /* Reset des styles par défaut */
        ul, li {
            list-style: none !important;
            padding: 0 !important;
            margin: 0 !important;
        }
        
        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        }
        
        main {
            flex: 1;
            padding-top: 80px;
        }
    </style>
</head>
<body>
    <!-- Inclure la navbar -->
    @include('layouts.navbar')
    
    <!-- Le contenu de chaque page sera injecté ici -->
    <main class="container-fluid">
        @yield('content')
    </main>
    
    <!-- Footer si vous en avez -->
    @include('layouts.footer')
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Vos scripts JS ici -->
    @yield('scripts')
</body>
</html>