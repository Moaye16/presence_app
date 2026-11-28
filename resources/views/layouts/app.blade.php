
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <title>@yield('title') - Gestion des présences</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen flex flex-col bg-gray-100 text-gray-800">

    <!-- HEADER -->
    <header class="bg-blue-600 text-white shadow-md">
        <div class="max-w-7xl mx-auto px-6 py-5 flex justify-between items-center">

            <h1 class="text-xl font-bold">
                Gestion des présences
            </h1>

            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700">
                    <i class="bi bi-box-arrow-right mr-2"></i>
                    Déconnexion
                </button>
            </form>
        </div>
    </header>

    <!-- CONTENU -->
    <main class="flex-1 m-6">
            {{-- MESSAGE DE SUCCÈS --}}
            @if(session('success'))
                <div class="max-w-7xl mx-auto px-6">
                    <div class="bg-green-100 border border-green-300 text-green-700 px-4 py-3 rounded-lg">
                        {{ session('success') }}
                    </div>
                </div>
            @endif

            {{-- MESSAGES D'ERREUR --}}
            @if($errors->any())
                <div class="max-w-7xl mx-auto px-6">
                    <div class="bg-red-100 border border-red-300 text-red-700 px-4 py-3 rounded-lg">
                        <ul class="list-disc pl-5">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif
        @yield('content')
    </main>

    <!-- FOOTER -->
    <footer class="bg-white border-t border-gray-200 py-5">
        <p class="text-center text-sm text-gray-500">
            Application de gestion des présences © {{ date('Y') }}
        </p>
    </footer>

</body>
</html>
