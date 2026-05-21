@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <h2 class="text-2xl font-bold mb-4">Gestion des interventions</h2>

                @if($interventions->count())
                    <div class="overflow-x-auto">
                        <table class="min-w-full bg-white">
                            <thead>
                                <tr>
                                    <th class="py-2 px-4 border-b">Date</th>
                                    <th class="py-2 px-4 border-b">Client</th>
                                    <th class="py-2 px-4 border-b">Lieu</th>
                                    <th class="py-2 px-4 border-b">Statut</th>
                                    <th class="py-2 px-4 border-b">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($interventions as $intervention)
                                <tr>
                                    <td class="py-2 px-4 border-b">{{ $intervention->created_at->format('d/m/Y H:i') }}</td>
                                    <td class="py-2 px-4 border-b">{{ $intervention->client->name }}</td>
                                    <td class="py-2 px-4 border-b">{{ \Str::limit($intervention->pickup_address, 30) }}</td>
                                    <td class="py-2 px-4 border-b">{{ $intervention->status }}</td>
                                    <td class="py-2 px-4 border-b">
                                        @if($intervention->status === 'pending')
                                            <button onclick="acceptIntervention({{ $intervention->id }})" class="bg-green-600 text-white px-3 py-1 rounded text-sm">Accepter</button>
                                            <button onclick="rejectIntervention({{ $intervention->id }})" class="bg-red-600 text-white px-3 py-1 rounded text-sm">Refuser</button>
                                        @elseif(in_array($intervention->status, ['accepted', 'en_route', 'arrived', 'in_progress']))
                                            <select onchange="updateStatus({{ $intervention->id }}, this.value)" class="border rounded px-2 py-1 text-sm">
                                                <option value="accepted" {{ $intervention->status === 'accepted' ? 'selected' : '' }}>Acceptée</option>
                                                <option value="en_route" {{ $intervention->status === 'en_route' ? 'selected' : '' }}>En route</option>
                                                <option value="arrived" {{ $intervention->status === 'arrived' ? 'selected' : '' }}>Arrivé</option>
                                                <option value="in_progress" {{ $intervention->status === 'in_progress' ? 'selected' : '' }}>En cours</option>
                                                <option value="completed" {{ $intervention->status === 'completed' ? 'selected' : '' }}>Terminé</option>
                                            </select>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    {{ $interventions->links() }}
                @else
                    <p>Aucune intervention.</p>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
function acceptIntervention(id) {
    if(confirm('Accepter cette intervention ?')) {
        fetch(`/towing/accept/${id}`, { method: 'POST', headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' } })
            .then(res => res.json())
            .then(data => { if(data.success) location.reload(); else alert('Erreur'); });
    }
}
function rejectIntervention(id) {
    if(confirm('Refuser cette intervention ?')) {
        fetch(`/towing/reject/${id}`, { method: 'POST', headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' } })
            .then(res => res.json())
            .then(data => { if(data.success) location.reload(); else alert('Erreur'); });
    }
}
function updateStatus(id, status) {
    fetch(`/towing/update-status/${id}`, { 
        method: 'POST', 
        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Content-Type': 'application/json', 'Accept': 'application/json' },
        body: JSON.stringify({ status: status })
    }).then(res => res.json()).then(data => { if(data.success) location.reload(); else alert('Erreur'); });
}
</script>
@endsection