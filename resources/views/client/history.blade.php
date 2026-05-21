@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <h2 class="text-2xl font-bold mb-4">Historique des interventions</h2>

                @if($interventions->count())
                    <div class="overflow-x-auto">
                        <table class="min-w-full bg-white">
                            <thead>
                                <tr>
                                    <th class="py-2 px-4 border-b">Date</th>
                                    <th class="py-2 px-4 border-b">Remorqueur</th>
                                    <th class="py-2 px-4 border-b">Adresse</th>
                                    <th class="py-2 px-4 border-b">Prix final</th>
                                    <th class="py-2 px-4 border-b">Statut</th>
                                    <th class="py-2 px-4 border-b">Paiement</th>
                                    <th class="py-2 px-4 border-b">Note</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($interventions as $intervention)
                                <tr>
                                    <td class="py-2 px-4 border-b">{{ $intervention->created_at->format('d/m/Y') }}</td>
                                    <td class="py-2 px-4 border-b">{{ $intervention->towing->name ?? '-' }}</td>
                                    <td class="py-2 px-4 border-b">{{ \Str::limit($intervention->pickup_address, 40) }}</td>
                                    <td class="py-2 px-4 border-b">{{ $intervention->final_price ?? 'Non défini' }} €</td>
                                    <td class="py-2 px-4 border-b">{{ $intervention->status }}</td>
                                    <td class="py-2 px-4 border-b">
                                        @if($intervention->status === 'completed')
                                            @if($intervention->payment && $intervention->payment->status === 'completed')
                                                Payé
                                            @else
                                                <form action="{{ route('client.pay', $intervention->id) }}" method="POST">
                                                    @csrf
                                                    <button type="submit" class="text-blue-600">Payer</button>
                                                </form>
                                            @endif
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td class="py-2 px-4 border-b">
                                        @if($intervention->status === 'completed' && !$intervention->rating)
                                            <a href="{{ route('client.track', $intervention->id) }}" class="text-yellow-600">Évaluer</a>
                                        @elseif($intervention->rating)
                                            {{ $intervention->rating->rating }}/5
                                        @else
                                            -
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    {{ $interventions->links() }}
                @else
                    <p>Aucune intervention trouvée.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection