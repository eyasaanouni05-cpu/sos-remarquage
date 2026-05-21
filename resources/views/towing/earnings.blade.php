@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <h2 class="text-2xl font-bold mb-4">Mes revenus</h2>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
                    <div class="bg-green-100 p-4 rounded">
                        <p class="text-sm text-gray-600">Total brut</p>
                        <p class="text-2xl font-bold">{{ number_format($totalEarnings, 2) }} €</p>
                    </div>
                    <div class="bg-red-100 p-4 rounded">
                        <p class="text-sm text-gray-600">Commission (15%)</p>
                        <p class="text-2xl font-bold">{{ number_format($totalCommission, 2) }} €</p>
                    </div>
                    <div class="bg-blue-100 p-4 rounded">
                        <p class="text-sm text-gray-600">Net perçu</p>
                        <p class="text-2xl font-bold">{{ number_format($netEarnings, 2) }} €</p>
                    </div>
                </div>

                <h3 class="text-xl font-semibold mb-3">Détail par jour</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full bg-white">
                        <thead>
                            <tr>
                                <th class="py-2 px-4 border-b">Date</th>
                                <th class="py-2 px-4 border-b">Total interventions</th>
                                <th class="py-2 px-4 border-b">Montant</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($earnings as $earning)
                            <tr>
                                <td class="py-2 px-4 border-b">{{ \Carbon\Carbon::parse($earning->date)->format('d/m/Y') }}</td>
                                <td class="py-2 px-4 border-b">{{ $earning->total_count ?? '-' }}</td>
                                <td class="py-2 px-4 border-b">{{ number_format($earning->total, 2) }} €</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                {{ $earnings->links() }}
            </div>
        </div>
    </div>
</div>
@endsection