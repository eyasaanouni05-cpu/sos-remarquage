<x-guest-layout>
    <div class="py-6 text-center">
        <!-- Badge -->
        <span class="bg-red-100 text-red-600 px-4 py-1.5 rounded-full text-xs font-semibold uppercase tracking-wider">
            Rejoignez SOS Remorquage
        </span>

        <h2 class="mt-4 text-3xl font-extrabold text-gray-900 dark:text-white tracking-tight">
            Choisissez votre type de compte
        </h2>
        <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">
            Pour commencer, dites-nous qui vous êtes afin de vous offrir l'expérience adaptée.
        </p>

        <!-- Cards Grid -->
        <div class="mt-8 grid md:grid-cols-2 gap-6 max-w-2xl mx-auto">
            
            <!-- CLIENT CARD (Conducteur) -->
            <a href="{{ route('register', ['role' => 'client']) }}" 
               class="group relative overflow-hidden bg-white dark:bg-gray-800 border-2 border-gray-200 dark:border-gray-700 rounded-3xl p-8 text-center transition-all duration-300 hover:border-red-500 hover:shadow-xl hover:-translate-y-1 flex flex-col justify-between items-center min-h-[300px]">
                
                <!-- Background Gradient Decoration -->
                <div class="absolute inset-0 bg-gradient-to-br from-red-500/5 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                
                <div class="relative z-10 flex flex-col items-center">
                    <!-- Icon Bubble -->
                    <div class="w-16 h-16 bg-red-50 dark:bg-red-900/30 rounded-2xl flex items-center justify-center text-4xl group-hover:scale-110 transition-transform duration-300">
                        🚗
                    </div>
                    
                    <h3 class="mt-6 text-xl font-bold text-gray-900 dark:text-white">
                        Conducteur
                    </h3>
                    <p class="mt-2 text-xs text-gray-500 dark:text-gray-400 leading-relaxed">
                        Vous êtes en panne, vous avez eu un accident, ou vous souhaitez simplement prévoir une assistance routière rapide et transparente.
                    </p>
                </div>

                <div class="relative z-10 w-full mt-6">
                    <span class="inline-flex items-center justify-center w-full px-5 py-2.5 text-xs font-bold text-red-600 bg-red-50 dark:bg-red-950/40 rounded-full group-hover:bg-red-600 group-hover:text-white transition-all duration-300">
                        Besoin d'aide maintenant &rarr;
                    </span>
                </div>
            </a>

            <!-- TOWING CARD (Remorqueur) -->
            <a href="{{ route('register', ['role' => 'towing']) }}" 
               class="group relative overflow-hidden bg-white dark:bg-gray-800 border-2 border-gray-200 dark:border-gray-700 rounded-3xl p-8 text-center transition-all duration-300 hover:border-red-500 hover:shadow-xl hover:-translate-y-1 flex flex-col justify-between items-center min-h-[300px]">
                
                <!-- Background Gradient Decoration -->
                <div class="absolute inset-0 bg-gradient-to-br from-red-500/5 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>

                <div class="relative z-10 flex flex-col items-center">
                    <!-- Icon Bubble -->
                    <div class="w-16 h-16 bg-red-50 dark:bg-red-900/30 rounded-2xl flex items-center justify-center text-4xl group-hover:scale-110 transition-transform duration-300">
                        🚛
                    </div>
                    
                    <h3 class="mt-6 text-xl font-bold text-gray-900 dark:text-white">
                        Remorqueur
                    </h3>
                    <p class="mt-2 text-xs text-gray-500 dark:text-gray-400 leading-relaxed">
                        Vous êtes un professionnel du remorquage, vous possédez une dépanneuse et vous souhaitez recevoir des demandes et accroître vos revenus.
                    </p>
                </div>

                <div class="relative z-10 w-full mt-6">
                    <span class="inline-flex items-center justify-center w-full px-5 py-2.5 text-xs font-bold text-red-600 bg-red-50 dark:bg-red-950/40 rounded-full group-hover:bg-red-600 group-hover:text-white transition-all duration-300">
                        Proposer mes services &rarr;
                    </span>
                </div>
            </a>

        </div>

        <div class="mt-8">
            <a href="{{ route('login') }}" class="text-xs text-gray-500 hover:text-red-500 transition-colors">
                Déjà inscrit ? <span class="font-semibold underline">Se connecter</span>
            </a>
        </div>
    </div>
</x-guest-layout>
