<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Admin Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-4">
                        <div class="p-4 bg-gray-50 dark:bg-gray-900 rounded-lg">
                            <p class="text-sm text-gray-500 dark:text-gray-400">Clients</p>
                            <p class="mt-2 text-3xl font-semibold text-gray-900 dark:text-white">{{ $totalClients }}</p>
                        </div>
                        <div class="p-4 bg-gray-50 dark:bg-gray-900 rounded-lg">
                            <p class="text-sm text-gray-500 dark:text-gray-400">Remorqueurs</p>
                            <p class="mt-2 text-3xl font-semibold text-gray-900 dark:text-white">{{ $totalTowing }}</p>
                        </div>
                        <div class="p-4 bg-gray-50 dark:bg-gray-900 rounded-lg">
                            <p class="text-sm text-gray-500 dark:text-gray-400">Interventions</p>
                            <p class="mt-2 text-3xl font-semibold text-gray-900 dark:text-white">{{ $totalInterventions }}</p>
                        </div>
                        <div class="p-4 bg-gray-50 dark:bg-gray-900 rounded-lg">
                            <p class="text-sm text-gray-500 dark:text-gray-400">Commission actuelle</p>
                            <p class="mt-2 text-3xl font-semibold text-gray-900 dark:text-white">{{ $commissionRate ?? 15 }}%</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex justify-end">
                <a href="{{ route('admin.towing-profiles') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 text-white rounded-md hover:bg-gray-700">Gérer les profils remorqueurs</a>
            </div>

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <form action="{{ route('admin.update-commission') }}" method="POST" class="space-y-4">
                        @csrf

                        <div>
                            <label for="commission_rate" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Taux de commission (%)</label>
                            <input id="commission_rate" name="commission_rate" type="number" step="0.01" min="0" max="100" value="{{ old('commission_rate', $commissionRate ?? 15) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-900 dark:border-gray-700 dark:text-white" required>
                        </div>

                        <div>
                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-white hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500">Mettre à jour</button>
                        </div>
                    </form>

                    @if(session('success'))
                        <div class="mt-4 text-sm text-green-600 dark:text-green-400">{{ session('success') }}</div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
