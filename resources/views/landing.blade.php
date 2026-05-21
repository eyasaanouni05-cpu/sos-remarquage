<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SOS Remorquage</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-50 text-gray-900 font-sans">

<!-- NAVBAR -->
<nav class="bg-white shadow-sm border-b border-gray-100 sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">

        <h1 class="text-2xl font-extrabold text-red-600 tracking-tight">
            SOS Remorquage
        </h1>

        <div class="flex items-center gap-3 text-sm font-medium">

            <a href="/login"
               class="px-4 py-2 rounded-full border border-red-500 text-red-600 hover:bg-red-50 transition duration-300">
                Se connecter
            </a>

            <a href="/register"
               class="px-4 py-2 rounded-full bg-red-600 text-white hover:bg-red-700 transition duration-300 shadow-sm">
                Créer un compte
            </a>

        </div>
    </div>
</nav>

<!-- HERO -->
<section class="relative overflow-hidden">

    <div class="absolute inset-0 bg-gradient-to-r from-red-500 to-red-700 opacity-10"></div>

    <div class="max-w-7xl mx-auto px-6 py-28 relative">

        <div class="grid lg:grid-cols-2 gap-16 items-center">

            <!-- LEFT -->
            <div>

                <span class="bg-red-100 text-red-600 px-4 py-2 rounded-full text-sm font-semibold">
                    Assistance routière 24h/24
                </span>

                <h2 class="mt-7 text-5xl md:text-6xl font-extrabold leading-tight text-gray-900">
                    Une assistance rapide pour tous vos problèmes routiers 🚗
                </h2>

                <p class="mt-7 text-lg text-gray-600 leading-relaxed max-w-xl">
                    SOS Remorquage connecte instantanément les clients avec les remorqueurs disponibles les plus proches pour une intervention rapide, fiable et sécurisée.
                </p>

                <div class="mt-10 flex items-center gap-4">

                    <a href="/register"
                       class="bg-red-600 text-white px-6 py-3 rounded-full text-sm font-semibold hover:bg-red-700 transition shadow-md">
                        Créer un compte
                    </a>

                    <a href="/login"
                       class="border border-red-500 text-red-600 px-6 py-3 rounded-full text-sm font-semibold hover:bg-red-50 transition">
                        Se connecter
                    </a>

                </div>

            </div>

            <!-- RIGHT -->
            <div class="flex justify-center">

                <div class="bg-white rounded-3xl shadow-xl p-10 border border-gray-100 w-full max-w-md">

                    <div class="w-28 h-28 bg-red-100 rounded-full flex items-center justify-center mx-auto text-5xl">
                        🚘
                    </div>

                    <h3 class="text-2xl font-bold text-center mt-6">
                        Assistance immédiate
                    </h3>

                    <p class="text-gray-500 text-center mt-3 leading-relaxed">
                        Trouvez rapidement un remorqueur disponible près de votre position.
                    </p>

                    <div class="mt-8 grid grid-cols-2 gap-4 text-center">

                        <div class="bg-gray-50 rounded-2xl p-4">
                            <h4 class="text-2xl font-bold text-red-600">24/7</h4>
                            <p class="text-sm text-gray-500 mt-1">Disponible</p>
                        </div>

                        <div class="bg-gray-50 rounded-2xl p-4">
                            <h4 class="text-2xl font-bold text-red-600">+500</h4>
                            <p class="text-sm text-gray-500 mt-1">Remorqueurs</p>
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>
</section>

<!-- SERVICES -->
<section class="py-24 bg-white">

    <div class="max-w-7xl mx-auto px-6">

        <div class="text-center mb-16">

            <h3 class="text-4xl font-bold text-gray-900">
                Pourquoi choisir SOS Remorquage ?
            </h3>

            <p class="text-gray-500 mt-4 text-lg">
                Une plateforme moderne pensée pour les urgences routières.
            </p>

        </div>

        <!-- CARDS -->
        <div class="flex flex-wrap justify-center gap-8">

            <!-- CARD -->
            <div class="bg-gray-50 rounded-3xl p-8 shadow-sm hover:shadow-xl transition duration-300 border border-gray-100 text-center w-80">

                <div class="text-5xl mb-5">
                    🚨
                </div>

                <h4 class="text-xl font-bold text-gray-900">
                    Intervention rapide
                </h4>

                <p class="text-gray-500 mt-4 leading-relaxed">
                    Trouvez un remorqueur disponible immédiatement près de votre position.
                </p>

            </div>

            <!-- CARD -->
            <div class="bg-gray-50 rounded-3xl p-8 shadow-sm hover:shadow-xl transition duration-300 border border-gray-100 text-center w-80">

                <div class="text-5xl mb-5">
                    📍
                </div>

                <h4 class="text-xl font-bold text-gray-900">
                    Géolocalisation intelligente
                </h4>

                <p class="text-gray-500 mt-4 leading-relaxed">
                    Les remorqueurs les plus proches sont détectés automatiquement.
                </p>

            </div>

            <!-- CARD -->
            <div class="bg-gray-50 rounded-3xl p-8 shadow-sm hover:shadow-xl transition duration-300 border border-gray-100 text-center w-80">

                <div class="text-5xl mb-5">
                    ⭐
                </div>

                <h4 class="text-xl font-bold text-gray-900">
                    Système fiable
                </h4>

                <p class="text-gray-500 mt-4 leading-relaxed">
                    Consultez les avis et évaluations avant chaque intervention.
                </p>

            </div>

        </div>

    </div>

</section>

<!-- HOW IT WORKS -->
<section class="py-24 bg-gray-50">

    <div class="max-w-7xl mx-auto px-6">

        <div class="text-center mb-16">

            <h3 class="text-4xl font-bold text-gray-900">
                Comment ça marche
            </h3>

        </div>

        <div class="grid md:grid-cols-3 gap-8">

            <!-- STEP -->
            <div class="bg-white rounded-3xl p-8 shadow-sm border border-gray-100">

                <div class="w-14 h-14 bg-red-600 text-white rounded-full flex items-center justify-center text-xl font-bold">
                    1
                </div>

                <h4 class="mt-6 text-xl font-bold">
                    Créer un compte
                </h4>

                <p class="mt-4 text-gray-500 leading-relaxed">
                    Choisissez votre rôle : client ou remorqueur.
                </p>

            </div>

            <!-- STEP -->
            <div class="bg-white rounded-3xl p-8 shadow-sm border border-gray-100">

                <div class="w-14 h-14 bg-red-600 text-white rounded-full flex items-center justify-center text-xl font-bold">
                    2
                </div>

                <h4 class="mt-6 text-xl font-bold">
                    Envoyer une demande
                </h4>

                <p class="mt-4 text-gray-500 leading-relaxed">
                    Décrivez rapidement votre panne ou votre urgence.
                </p>

            </div>

            <!-- STEP -->
            <div class="bg-white rounded-3xl p-8 shadow-sm border border-gray-100">

                <div class="w-14 h-14 bg-red-600 text-white rounded-full flex items-center justify-center text-xl font-bold">
                    3
                </div>

                <h4 class="mt-6 text-xl font-bold">
                    Intervention
                </h4>

                <p class="mt-4 text-gray-500 leading-relaxed">
                    Le remorqueur le plus proche arrive rapidement.
                </p>

            </div>

        </div>

    </div>

</section>

<!-- REVIEWS -->
<section class="py-24 bg-white">

    <div class="max-w-7xl mx-auto px-6">

        <div class="text-center mb-16">

            <h3 class="text-4xl font-bold text-gray-900">
                Avis des utilisateurs
            </h3>

        </div>

        <div class="grid md:grid-cols-3 gap-8">

            <!-- REVIEW -->
            <div class="bg-gray-50 rounded-3xl p-8 border border-gray-100 shadow-sm hover:shadow-lg transition">

                <div class="text-red-500 text-xl">
                    ★★★★★
                </div>

                <p class="text-gray-600 mt-5 leading-relaxed italic">
                    “Service très rapide. Le remorqueur est arrivé en moins de 15 minutes.”
                </p>

                <div class="mt-6">
                    <h4 class="font-bold">Ahmed B.</h4>
                    <p class="text-sm text-gray-500">Client</p>
                </div>

            </div>

            <!-- REVIEW -->
            <div class="bg-gray-50 rounded-3xl p-8 border border-gray-100 shadow-sm hover:shadow-lg transition">

                <div class="text-red-500 text-xl">
                    ★★★★★
                </div>

                <p class="text-gray-600 mt-5 leading-relaxed italic">
                    “Application simple et efficace. Très bonne expérience utilisateur.”
                </p>

                <div class="mt-6">
                    <h4 class="font-bold">Sonia K.</h4>
                    <p class="text-sm text-gray-500">Cliente</p>
                </div>

            </div>

            <!-- REVIEW -->
            <div class="bg-gray-50 rounded-3xl p-8 border border-gray-100 shadow-sm hover:shadow-lg transition">

                <div class="text-red-500 text-xl">
                    ★★★★★
                </div>

                <p class="text-gray-600 mt-5 leading-relaxed italic">
                    “Très pratique pour trouver rapidement une assistance routière.”
                </p>

                <div class="mt-6">
                    <h4 class="font-bold">Karim M.</h4>
                    <p class="text-sm text-gray-500">Utilisateur</p>
                </div>

            </div>

        </div>

    </div>

</section>

<!-- CTA -->
<section class="py-16 bg-red-600 text-white">

    <div class="max-w-4xl mx-auto px-6 text-center">

        <div class="bg-red-500 rounded-3xl py-10 px-8 shadow-xl">

            <h3 class="text-3xl font-bold">
                Besoin d’une assistance rapide ?
            </h3>

            <p class="mt-4 text-red-100 max-w-2xl mx-auto leading-relaxed">
                Rejoignez dès maintenant la plateforme SOS Remorquage et trouvez une aide immédiate.
            </p>

            <a href="/register"
               class="inline-block mt-7 bg-white text-red-600 px-6 py-3 rounded-full text-sm font-semibold hover:scale-105 transition">
                S’inscrire maintenant
            </a>

        </div>

    </div>

</section>

<!-- FOOTER -->
<footer class="bg-white border-t border-gray-100 py-8">

    <div class="max-w-7xl mx-auto px-6 flex flex-col md:flex-row items-center justify-between gap-6">

        <div>
            <h4 class="text-xl font-bold text-red-600">
                SOS Remorquage
            </h4>

            <p class="text-gray-500 text-sm mt-2">
                Assistance routière moderne et rapide.
            </p>
        </div>

        <div class="flex items-center gap-8 text-sm text-gray-600">

            <a href="#" class="hover:text-red-600 transition">
                À propos
            </a>

            <a href="#" class="hover:text-red-600 transition">
                Contact
            </a>

            <a href="#" class="hover:text-red-600 transition">
                Confidentialité
            </a>

        </div>

    </div>

</footer>

</body>
</html>