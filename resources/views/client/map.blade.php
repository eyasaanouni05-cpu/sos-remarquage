@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <h2 class="text-2xl font-bold mb-4">🚛 Trouver un remorqueur</h2>
                <div id="map" style="height: 500px;" class="rounded-lg mb-4"></div>
                <div id="towingList" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4"></div>
            </div>
        </div>
    </div>
</div>

<!-- Modal -->
<div id="reservationModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-lg p-6 w-full max-w-md">
        <h3 class="text-lg font-bold mb-4">Réserver une intervention</h3>
        <form id="reservationForm">
            @csrf
            <input type="hidden" id="towing_id">
            <input type="hidden" id="pickup_latitude">
            <input type="hidden" id="pickup_longitude">
            <div class="mb-4">
                <label class="block text-sm font-medium">Adresse</label>
                <input type="text" id="pickup_address" class="w-full border rounded px-3 py-2" required>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium">Type de panne</label>
                <select id="breakdown_type" class="w-full border rounded px-3 py-2">
                    <option value="engine">Moteur</option>
                    <option value="flat_tire">Pneu crevé</option>
                    <option value="battery">Batterie</option>
                    <option value="accident">Accident</option>
                    <option value="other">Autre</option>
                </select>
            </div>
            <textarea id="description" rows="2" class="w-full border rounded px-3 py-2 mb-4" placeholder="Détails..."></textarea>
            <div class="flex justify-end gap-2">
                <button type="button" onclick="closeModal()" class="px-4 py-2 bg-gray-300 rounded">Annuler</button>
                <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded">Confirmer</button>
            </div>
        </form>
    </div>
</div>

<script>
let map, userMarker, towingMarkers = [];

function initMap() {
    navigator.geolocation.getCurrentPosition(pos => {
        const { latitude, longitude } = pos.coords;
        map = L.map('map').setView([latitude, longitude], 13);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);
        userMarker = L.marker([latitude, longitude]).addTo(map).bindPopup('Vous êtes ici').openPopup();
        loadTowings(latitude, longitude);
    }, () => alert('Géolocalisation refusée'));
}

function loadTowings(lat, lng) {
    fetch(`/client/nearby-towing?lat=${lat}&lng=${lng}&radius=20`)
        .then(res => res.json())
        .then(towings => {
            towingMarkers.forEach(m => map.removeLayer(m));
            towingMarkers = [];
            const container = document.getElementById('towingList');
            if (!towings.length) {
                container.innerHTML = '<p class="text-gray-500">Aucun remorqueur disponible à proximité.</p>';
                return;
            }
            container.innerHTML = towings.map(t => {
                const rating = t.average_rating !== null && t.average_rating !== undefined ? t.average_rating.toFixed(1) : '0.0';
                const totalRatings = t.total_ratings ?? 0;
                const phone = t.user?.phone ?? '';
                return `
                <div class="border rounded-lg p-4 shadow">
                    <h3 class="font-bold text-lg">${t.company_name}</h3>
                    <p class="text-gray-600">${t.user.name}</p>
                    <p>⭐ ${rating} (${totalRatings})</p>
                    <p>📏 ${t.distance.toFixed(1)} km</p>
                    <p>💰 ${t.base_price}€ + ${t.price_per_km}€/km</p>
                    <div class="flex gap-2 mt-3">
                        <button onclick="openReservationModal(${t.user_id}, '${t.company_name}')" class="bg-red-600 text-white px-3 py-1 rounded">Réserver</button>
                        <button ${phone ? `onclick="window.location.href='tel:${phone}'"` : 'disabled'} class="bg-blue-600 text-white px-3 py-1 rounded ${phone ? '' : 'opacity-50 cursor-not-allowed'}">Appeler</button>
                    </div>
                </div>
                `;
            }).join('');
            towings.forEach(t => {
                let m = L.marker([t.latitude, t.longitude]).addTo(map).bindPopup(`${t.company_name}<br>${t.distance.toFixed(1)} km`);
                towingMarkers.push(m);
            });
        });
}

function openReservationModal(towingId, company) {
    document.getElementById('towing_id').value = towingId;
    navigator.geolocation.getCurrentPosition(pos => {
        document.getElementById('pickup_latitude').value = pos.coords.latitude;
        document.getElementById('pickup_longitude').value = pos.coords.longitude;
        fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${pos.coords.latitude}&lon=${pos.coords.longitude}`)
            .then(r => r.json())
            .then(d => document.getElementById('pickup_address').value = d.display_name);
    });
    document.getElementById('reservationModal').classList.remove('hidden');
    document.getElementById('reservationModal').style.display = 'flex';
}

function closeModal() {
    document.getElementById('reservationModal').classList.add('hidden');
    document.getElementById('reservationModal').style.display = 'none';
}

document.getElementById('reservationForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    const formData = new FormData(e.target);
    const res = await fetch('/client/create-intervention', {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
        body: formData
    });
    const data = await res.json();
    if (data.success) {
        alert('Demande envoyée !');
        closeModal();
        window.location.href = `/client/track/${data.intervention.id}`;
    } else {
        alert('Erreur : ' + (data.message || 'Réessayez'));
    }
});

document.addEventListener('DOMContentLoaded', initMap);
</script>
@endsection