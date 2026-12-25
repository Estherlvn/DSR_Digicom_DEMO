<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <!-- Directive pour empêcher l’indexation -->
    <meta name="robots" content="noindex, nofollow">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <title>@yield('title') | Administration</title>
</head>


<body class="bg-gradient-custom text-gray-800">

   @if(session('success'))
   <div class="mb-4 rounded-md border border-green-300 bg-green-100 px-4 py-3 text-sm text-green-800">
      {{ session('success') }}
   </div>
   @endif

    <div class="max-w-7xl mx-auto px-4 py-8">
        @yield('content')
    </div>

</body>
</html>

