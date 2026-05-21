@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold">Tableau de bord remorqueur</h2>
                    <form action="{{ route('towing.toggle-availability') }}" method="POST">
                        @csrf
                        <button type="submit" class="px-4 py-2 rounded {{ $profile->is_available ? 'bg-green-600' : 'bg-gray-500' }} text-white">
                            {{ $profile->is_available ? '🟢 Disponible' : '🔴 Indisponible' }}
                        </button>
                    </form>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
                    <div class="bg-blue-100 p-4 rounded">
                        <p class="text-sm text-gray-600">Demandes en attente</p>
                        <p class="text-2xl font-bold">{{ $pendingInterventions }}</p>
                    </div>
                    <div class="bg-yellow-100 p-4 rounded">
                        <p class="text-sm text-gray-600">Intervention active</p>
                        <p class="text-2xl font-bold">{{ $activeIntervention ? 'Oui' : 'Non' }}</p>
                    </div>
                    <div class="bg-green-100 p-4 rounded">
                        <p class="text-sm text-gray-600">Aujourd'hui (terminées)</p>
                        <p class="text-2xl font-bold">{{ $completedToday }}</p>
                    </div>
                    <div class="bg-purple-100 p-4 rounded">
                        <p class="text-sm text-gray-600">Revenus aujourd'hui</p>
                        <p class="text-2xl font-bold">{{ number_format($todayRevenue, 2) }} €</p>
                    </div>
                </div>

                <div class="mt-4">
                    <a href="{{ route('towing.interventions') }}" class="text-red-600">Voir toutes mes interventions →</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection