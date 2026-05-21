<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold text-gray-900">
            🚗 Dashboard Client
        </h2>
    </x-slot>

    <div class="py-10 bg-gray-50 min-h-screen">

        <div class="max-w-6xl mx-auto space-y-6">

            {{-- QUICK ACTION / ACTIVE INTERVENTION --}}
            @if($activeIntervention)
                <div class="bg-gradient-to-r from-yellow-500 to-amber-600 text-white p-6 rounded-2xl shadow-lg flex flex-col md:flex-row justify-between items-center animate-pulse">
                    <div>
                        <span class="bg-yellow-400/30 text-white text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider">Intervention Active</span>
                        <h3 class="text-xl font-bold mt-2">Un remorqueur s'occupe de vous</h3>
                        <p class="text-sm opacity-90 mt-1">
                            Statut : <span class="font-extrabold uppercase">{{ __($activeIntervention->status) }}</span> | Type : {{ __($activeIntervention->breakdown_type) }}
                        </p>
                    </div>
                    <a href="{{ route('client.track', $activeIntervention->id) }}"
                       class="mt-4 md:mt-0 bg-white text-amber-600 px-6 py-3 rounded-full font-bold hover:scale-105 transition shadow-md">
                        📍 Suivre en direct &rarr;
                    </a>
                </div>
            @else
                <div class="bg-gradient-to-r from-red-500 to-pink-500 text-white p-6 rounded-2xl shadow-lg">
                    <h3 class="text-xl font-bold">Besoin d’aide maintenant ?</h3>
                    <p class="opacity-90">Trouver un remorqueur proche de vous en un clic</p>

                    <a href="{{ route('client.map') }}"
                       class="inline-block mt-4 bg-white text-red-600 px-5 py-2 rounded-full font-bold hover:scale-105 transition shadow-md">
                        🚨 Demander assistance
                    </a>
                </div>
            @endif

            {{-- STATS --}}
            <div class="grid md:grid-cols-3 gap-4">

                <div class="bg-white p-6 rounded-xl shadow text-center">
                    <p class="text-gray-500 text-sm font-medium">Interventions totales</p>
                    <h2 class="text-3xl font-bold text-red-600 mt-2">{{ $totalInterventions }}</h2>
                </div>

                <div class="bg-white p-6 rounded-xl shadow text-center">
                    <p class="text-gray-500 text-sm font-medium">En cours</p>
                    <h2 class="text-3xl font-bold text-yellow-500 mt-2">{{ $activeCount }}</h2>
                </div>

                <div class="bg-white p-6 rounded-xl shadow text-center">
                    <p class="text-gray-500 text-sm font-medium">Terminées</p>
                    <h2 class="text-3xl font-bold text-green-600 mt-2">{{ $completedCount }}</h2>
                </div>

            </div>

        </div>
    </div>
</x-app-layout>