@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <h2 class="text-2xl font-bold mb-4">Suivi de l'intervention</h2>
                
                <div class="mb-6">
                    <div class="flex items-center justify-between">
                        <div class="flex-1">
                            <div class="relative">
                                <div class="flex items-center justify-between">
                                    <div class="flex flex-col items-center status-step" data-status="pending">
                                        <div class="w-10 h-10 bg-gray-300 rounded-full flex items-center justify-center">1</div>
                                        <span class="mt-2 text-sm">En attente</span>
                                    </div>
                                    <div class="flex flex-col items-center status-step" data-status="accepted">
                                        <div class="w-10 h-10 bg-gray-300 rounded-full flex items-center justify-center">2</div>
                                        <span class="mt-2 text-sm">Acceptée</span>
                                    </div>
                                    <div class="flex flex-col items-center status-step" data-status="en_route">
                                        <div class="w-10 h-10 bg-gray-300 rounded-full flex items-center justify-center">3</div>
                                        <span class="mt-2 text-sm">En route</span>
                                    </div>
                                    <div class="flex flex-col items-center status-step" data-status="arrived">
                                        <div class="w-10 h-10 bg-gray-300 rounded-full flex items-center justify-center">4</div>
                                        <span class="mt-2 text-sm">Arrivé</span>
                                    </div>
                                    <div class="flex flex-col items-center status-step" data-status="completed">
                                        <div class="w-10 h-10 bg-gray-300 rounded-full flex items-center justify-center">5</div>
                                        <span class="mt-2 text-sm">Terminé</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div id="map" style="height: 400px;" class="rounded-lg mb-4"></div>
                
                <div id="statusInfo" class="mt-4 p-4 bg-gray-100 rounded-lg">
                    <h3 class="font-bold">Statut actuel: <span id="currentStatus" class="text-red-600"></span></h3>
                    <p id="towingInfo" class="mt-2"></p>
                </div>

                <div class="mt-6 bg-white border border-gray-200 rounded-lg p-4 shadow-sm">
                    <h3 class="text-xl font-bold mb-4">Discussion avec le remorqueur</h3>
                    <div id="chatMessages" class="h-64 overflow-y-auto rounded-lg border border-gray-200 p-4 bg-gray-50"></div>
                    <form id="chatForm" class="mt-4">
                        @csrf
                        <div class="mb-3">
                            <label for="message_content" class="block text-sm font-medium text-gray-700">Message</label>
                            <textarea id="message_content" name="message_content" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required></textarea>
                        </div>
                        <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700">Envoyer</button>
                    </form>
                </div>
                
                @if($intervention->status == 'completed')
                <div class="mt-6">
                    <h3 class="text-xl font-bold mb-4">Évaluer le service</h3>
                    <form action="{{ route('client.rate', $intervention->id) }}" method="POST">
                        @csrf
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700">Note</label>
                            <div class="flex space-x-2 mt-2">
                                @for($i = 1; $i <= 5; $i++)
                                <label class="flex items-center">
                                    <input type="radio" name="rating" value="{{ $i }}" required class="mr-1">
                                    <span>{{ $i }} ★</span>
                                </label>
                                @endfor
                            </div>
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700">Commentaire</label>
                            <textarea name="comment" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"></textarea>
                        </div>
                        <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700">Envoyer l'évaluation</button>
                    </form>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
let map;
let towingMarker;
let updateInterval;

function updateStatus() {
    fetch(`/client/intervention-status/{{ $intervention->id }}`)
        .then(response => response.json())
        .then(intervention => {
            document.getElementById('currentStatus').textContent = getStatusText(intervention.status);
            
            document.querySelectorAll('.status-step').forEach(step => {
                const stepStatus = step.dataset.status;
                const circle = step.querySelector('.w-10');
                if (getStatusOrder(intervention.status) >= getStatusOrder(stepStatus)) {
                    circle.classList.remove('bg-gray-300');
                    circle.classList.add('bg-green-500', 'text-white');
                } else {
                    circle.classList.remove('bg-green-500', 'text-white');
                    circle.classList.add('bg-gray-300');
                }
            });
            
            if (intervention.towing && intervention.towing.towing_profile) {
                document.getElementById('towingInfo').innerHTML = `
                    <strong>Remorqueur:</strong> ${intervention.towing.name}<br>
                    <strong>Société:</strong> ${intervention.towing.towing_profile.company_name}<br>
                    <strong>Téléphone:</strong> <a href="tel:${intervention.towing.phone}" class="text-blue-600">${intervention.towing.phone}</a>
                `;
                
                if (intervention.status === 'en_route' && intervention.towing.towing_profile) {
                    updateTowingLocation(intervention.towing.towing_profile.latitude, intervention.towing.towing_profile.longitude);
                }
            }
            
            if (intervention.status === 'completed' && updateInterval) {
                clearInterval(updateInterval);
            }
        });
}

function getStatusText(status) {
    const statuses = {
        'pending': 'En attente de confirmation',
        'accepted': 'Acceptée - Le remorqueur arrive',
        'en_route': 'En route vers vous',
        'arrived': 'Arrivé sur place',
        'in_progress': 'Intervention en cours',
        'completed': 'Terminée',
        'cancelled': 'Annulée'
    };
    return statuses[status] || status;
}

function getStatusOrder(status) {
    const orders = {
        'pending': 1,
        'accepted': 2,
        'en_route': 3,
        'arrived': 4,
        'in_progress': 4,
        'completed': 5
    };
    return orders[status] || 0;
}

function initMap() {
    map = L.map('map').setView([{{ $intervention->pickup_latitude }}, {{ $intervention->pickup_longitude }}], 13);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors'
    }).addTo(map);
    
    L.marker([{{ $intervention->pickup_latitude }}, {{ $intervention->pickup_longitude }}]).addTo(map)
        .bindPopup('Votre position')
        .openPopup();
}

function updateTowingLocation(lat, lng) {
    if (towingMarker) {
        map.removeLayer(towingMarker);
    }
    towingMarker = L.marker([lat, lng]).addTo(map)
        .bindPopup('Position du remorqueur');
    
    map.fitBounds([
        [{{ $intervention->pickup_latitude }}, {{ $intervention->pickup_longitude }}],
        [lat, lng]
    ]);
}

async function loadChatMessages() {
    try {
        const response = await fetch(`/intervention/{{ $intervention->id }}/chat/messages`);
        const data = await response.json();
        if (data.status === 'success') {
            renderChatMessages(data.messages);
        }
    } catch (error) {
        console.error('Erreur chargement chat:', error);
    }
}

function renderChatMessages(messages) {
    const container = document.getElementById('chatMessages');
    if (!messages.length) {
        container.innerHTML = '<p class="text-gray-500">Aucun message pour l\'instant.</p>';
        return;
    }

    container.innerHTML = messages.map(message => {
        const isMine = message.sender_id === {{ Auth::id() }};
        return `
            <div class="mb-3 ${isMine ? 'text-right' : 'text-left'}">
                <div class="inline-block rounded-xl px-4 py-3 ${isMine ? 'bg-red-600 text-white' : 'bg-gray-100 text-gray-900'}">
                    <div class="text-xs font-semibold mb-1">${message.sender.name}</div>
                    <div>${message.message_content}</div>
                    <div class="mt-1 text-[10px] text-gray-500">${new Date(message.created_at).toLocaleString()}</div>
                </div>
            </div>
        `;
    }).join('');
    container.scrollTop = container.scrollHeight;
}

document.getElementById('chatForm').addEventListener('submit', async function(event) {
    event.preventDefault();
    const content = document.getElementById('message_content').value.trim();
    if (!content) {
        return;
    }

    try {
        const response = await fetch(`/intervention/{{ $intervention->id }}/chat/send`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json',
            },
            body: JSON.stringify({ message_content: content })
        });
        const data = await response.json();
        if (data.status === 'success') {
            document.getElementById('message_content').value = '';
            loadChatMessages();
        } else {
            alert('Erreur envoi message.');
        }
    } catch (error) {
        console.error(error);
        alert('Erreur envoi message.');
    }
});

document.addEventListener('DOMContentLoaded', function() {
    initMap();
    updateStatus();
    loadChatMessages();
    updateInterval = setInterval(updateStatus, 5000);
    setInterval(loadChatMessages, 7000);
});
</script>
@endsection