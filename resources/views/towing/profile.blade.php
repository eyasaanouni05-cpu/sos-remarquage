@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <h2 class="text-2xl font-bold mb-6">Mon profil remorqueur</h2>

                <form method="POST" action="{{ route('towing.update-profile') }}">
                    @csrf

                    <h3 class="text-lg font-semibold mt-4 mb-2">Informations personnelles</h3>
                    <div class="mb-4">
                        <label>Nom complet</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" class="w-full border rounded px-3 py-2" required>
                    </div>

                    <h3 class="text-lg font-semibold mt-4 mb-2">Informations professionnelles</h3>
                    <div class="mb-4">
                        <label>Nom de la société</label>
                        <input type="text" name="company_name" value="{{ old('company_name', $profile->company_name ?? '') }}" class="w-full border rounded px-3 py-2" required>
                    </div>
                    <div class="mb-4">
                        <label>Numéro SIRET</label>
                        <input type="text" name="siret_number" value="{{ old('siret_number', $profile->siret_number ?? '') }}" class="w-full border rounded px-3 py-2" required>
                    </div>
                    <div class="mb-4">
                        <label>Adresse (dépôt)</label>
                        <input type="text" name="address" value="{{ old('address', $profile->address ?? '') }}" class="w-full border rounded px-3 py-2" required>
                    </div>

                    <h3 class="text-lg font-semibold mt-4 mb-2">Coordonnées GPS</h3>
                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div><label>Latitude</label><input type="number" step="any" name="latitude" value="{{ old('latitude', $profile->latitude ?? 36.8065) }}" class="w-full border rounded px-3 py-2" required></div>
                        <div><label>Longitude</label><input type="number" step="any" name="longitude" value="{{ old('longitude', $profile->longitude ?? 10.1815) }}" class="w-full border rounded px-3 py-2" required></div>
                    </div>

                    <h3 class="text-lg font-semibold mt-4 mb-2">Tarifs</h3>
                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div><label>Prix de base (€)</label><input type="number" step="0.01" name="base_price" value="{{ old('base_price', $profile->base_price ?? 50) }}" class="w-full border rounded px-3 py-2" required></div>
                        <div><label>Prix par km (€)</label><input type="number" step="0.01" name="price_per_km" value="{{ old('price_per_km', $profile->price_per_km ?? 2.5) }}" class="w-full border rounded px-3 py-2" required></div>
                    </div>

                    <div class="flex justify-end">
                        <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">Mettre à jour</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection