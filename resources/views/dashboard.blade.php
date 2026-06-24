<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            CRM Dashboard
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Header -->
            <div class="bg-white shadow-sm rounded-xl border border-gray-200 p-6 mb-8">

                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

                    <div>
                        <h1 class="text-3xl font-bold text-gray-800">
                            CRM Dashboard
                        </h1>

                        <p class="text-gray-500 mt-1">
                            Manage leads, follow-ups and conversions.
                        </p>
                    </div>

                    <div class="flex justify-end gap-2">
                        <a href="{{ route('leads.index') }}"
                            class="inline-flex items-center px-5 py-3 bg-gray-800 text-white rounded-lg font-medium shadow hover:bg-gray-900 transition">
                            Manage Leads
                        </a>
                        <a href="{{ route('leads.create') }}"
                            class="inline-flex items-center px-6 py-3 bg-blue-600 text-white rounded-lg font-medium shadow hover:bg-blue-700 transition">

                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 4v16m8-8H4" />
                            </svg>

                            Add New Lead
                        </a>
                    </div>

                </div>

            </div>

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">

                <div class="bg-white shadow-md rounded-xl p-6 border border-gray-200">
                    <p class="text-sm text-gray-500">
                        Total Leads
                    </p>

                    <h3 class="text-4xl font-bold text-blue-600 mt-2">
                        {{ $totalLeads }}
                    </h3>
                </div>

                <div class="bg-white shadow-md rounded-xl p-6 border border-gray-200">
                    <p class="text-sm text-gray-500">
                        Converted Leads
                    </p>

                    <h3 class="text-4xl font-bold text-green-600 mt-2">
                        {{ $convertedLeads }}
                    </h3>
                </div>

                <div class="bg-white shadow-md rounded-xl p-6 border border-gray-200">
                    <p class="text-sm text-gray-500">
                        Today's Leads
                    </p>

                    <h3 class="text-4xl font-bold text-purple-600 mt-2">
                        {{ $todayLeads }}
                    </h3>
                </div>

                <div class="bg-white shadow-md rounded-xl p-6 border border-gray-200">
                    <p class="text-sm text-gray-500">
                        Pending Follow-ups
                    </p>

                    <h3 class="text-4xl font-bold text-red-600 mt-2">
                        {{ $pendingFollowups }}
                    </h3>
                </div>

            </div>

            <!-- Recent Leads -->
            <div class="mt-10 bg-white shadow-md rounded-xl border border-gray-200">

                <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">

                    <h2 class="text-xl font-semibold text-gray-800">
                        Recent Leads
                    </h2>

                    <a href="{{ route('leads.index') }}" class="text-blue-600 hover:text-blue-800 font-medium">
                        View All
                    </a>

                </div>

                <div class="overflow-x-auto">

                    <table class="min-w-full divide-y divide-gray-200">

                        <thead class="bg-gray-50">

                            <tr>

                                <th
                                    class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-600">
                                    Name
                                </th>

                                <th
                                    class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-600">
                                    Phone
                                </th>

                                <th
                                    class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-600">
                                    Date
                                </th>

                                <th
                                    class="px-6 py-3 text-right text-xs font-semibold uppercase tracking-wider text-gray-600">
                                    Action
                                </th>

                            </tr>

                        </thead>

                        <tbody class="bg-white divide-y divide-gray-200">

                            @forelse($recentLeads as $lead)

                                <tr class="hover:bg-gray-50">

                                    <td class="px-6 py-4 whitespace-nowrap text-gray-800">
                                        {{ $lead->name }}
                                    </td>

                                    <td class="px-6 py-4 whitespace-nowrap text-gray-600">
                                        {{ $lead->phone }}
                                    </td>

                                    <td class="px-6 py-4 whitespace-nowrap text-gray-600">
                                        {{ $lead->created_at->format('d M Y') }}
                                    </td>

                                    <td class="px-6 py-4 text-right">

                                        <div class="flex justify-end gap-2">

                                            <a href="{{ route('leads.show', $lead->id) }}"
                                                class="px-3 py-1.5 text-sm bg-blue-100 text-blue-700 rounded-lg hover:bg-blue-200 transition">
                                                View
                                            </a>

                                            <a href="{{ route('leads.edit', $lead->id) }}"
                                                class="px-3 py-1.5 text-sm bg-amber-100 text-amber-700 rounded-lg hover:bg-amber-200 transition">
                                                Edit
                                            </a>

                                        </div>

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="4" class="px-6 py-8 text-center text-gray-500">
                                        No leads found.
                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>
    </div>

</x-app-layout>