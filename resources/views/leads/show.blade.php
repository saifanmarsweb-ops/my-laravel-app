<x-app-layout>

    <div class="py-8">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Header -->
            <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6">

                <div>
                    <h1 class="text-3xl font-bold text-gray-800">
                        Lead Details
                    </h1>

                    <p class="text-gray-500 mt-1">
                        View lead information and activity history.
                    </p>
                </div>

                <div class="flex gap-3 mt-4 md:mt-0">

                    <a href="{{ route('leads.index') }}"
                       class="px-5 py-2.5 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition">
                        Back
                    </a>

                    <a href="{{ route('leads.edit', $lead->id) }}"
                       class="px-5 py-2.5 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600 transition">
                        Edit Lead
                    </a>

                </div>

            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                <!-- Lead Details -->
                <div class="lg:col-span-1">

                    <div class="bg-white rounded-xl shadow-md border border-gray-200">

                        <div class="p-6 border-b border-gray-200">

                            <h2 class="text-xl font-semibold text-gray-800">
                                Lead Information
                            </h2>

                        </div>

                        <div class="p-6 space-y-5">

                            <div>
                                <p class="text-sm text-gray-500">
                                    Name
                                </p>

                                <p class="font-medium text-gray-900">
                                    {{ $lead->name }}
                                </p>
                            </div>

                            <div>
                                <p class="text-sm text-gray-500">
                                    Email
                                </p>

                                <p class="font-medium text-gray-900">
                                    {{ $lead->email }}
                                </p>
                            </div>

                            <div>
                                <p class="text-sm text-gray-500">
                                    Phone
                                </p>

                                <p class="font-medium text-gray-900">
                                    {{ $lead->phone }}
                                </p>
                            </div>

                            <div>
                                <p class="text-sm text-gray-500">
                                    Source
                                </p>

                                <p class="font-medium text-gray-900">
                                    {{ $lead->source->name ?? 'N/A' }}
                                </p>
                            </div>

                            <div>
                                <p class="text-sm text-gray-500">
                                    Status
                                </p>

                                <span class="inline-flex px-3 py-1 rounded-full bg-green-100 text-green-700 text-sm">
                                    {{ $lead->status->name ?? 'N/A' }}
                                </span>
                            </div>

                            <div>
                                <p class="text-sm text-gray-500">
                                    Assigned To
                                </p>

                                <p class="font-medium text-gray-900">
                                    {{ $lead->assignedUser->name ?? 'N/A' }}
                                </p>
                            </div>

                            @if($lead->follow_up_date)
                                <div>
                                    <p class="text-sm text-gray-500">
                                        Follow Up Date
                                    </p>

                                    <p class="font-medium text-gray-900">
                                        {{ $lead->follow_up_date }}
                                    </p>
                                </div>
                            @endif

                            @if($lead->notes)
                                <div>
                                    <p class="text-sm text-gray-500">
                                        Notes
                                    </p>

                                    <p class="text-gray-700">
                                        {{ $lead->notes }}
                                    </p>
                                </div>
                            @endif

                        </div>

                    </div>

                </div>

                <!-- Activities -->
                <div class="lg:col-span-2">

                    <!-- Add Activity -->
                    <div class="bg-white rounded-xl shadow-md border border-gray-200 mb-6">

                        <div class="p-6 border-b border-gray-200">

                            <h2 class="text-xl font-semibold text-gray-800">
                                Add Activity
                            </h2>

                        </div>

                        <form action="{{ route('activities.store') }}"
                              method="POST"
                              class="p-6">

                            @csrf

                            <input
                                type="hidden"
                                name="lead_id"
                                value="{{ $lead->id }}">

                            <div class="mb-4">

                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Activity Type
                                </label>

                                <select
                                    name="type"
                                    class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">

                                    <option value="">
                                        Select Activity Type
                                    </option>

                                    <option value="call">
                                        Call
                                    </option>

                                    <option value="email">
                                        Email
                                    </option>

                                    <option value="meeting">
                                        Meeting
                                    </option>

                                </select>

                            </div>

                            <div class="mb-4">

                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Notes
                                </label>

                                <textarea
                                    name="notes"
                                    rows="4"
                                    placeholder="Add notes..."
                                    class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"></textarea>

                            </div>

                            <button
                                type="submit"
                                class="px-5 py-2.5 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">

                                Save Activity

                            </button>

                        </form>

                    </div>

                    <!-- Activity Timeline -->
                    <div class="bg-white rounded-xl shadow-md border border-gray-200">

                        <div class="p-6 border-b border-gray-200">

                            <h2 class="text-xl font-semibold text-gray-800">
                                Activity History
                            </h2>

                        </div>

                        <div class="p-6">

                            @forelse($lead->activities as $activity)

                                <div class="border-l-4 border-blue-500 pl-5 pb-6 mb-6">

                                    <div class="flex items-center justify-between">

                                        <h4 class="font-semibold text-gray-800">
                                            {{ ucfirst($activity->type) }}
                                        </h4>

                                        <span class="text-sm text-gray-500">
                                            {{ $activity->created_at->diffForHumans() }}
                                        </span>

                                    </div>

                                    @if($activity->notes)
                                        <p class="mt-2 text-gray-700">
                                            {{ $activity->notes }}
                                        </p>
                                    @endif

                                    <p class="mt-2 text-sm text-gray-500">
                                        By {{ $activity->user->name }}
                                    </p>

                                </div>

                            @empty

                                <div class="text-center py-10 text-gray-500">
                                    No activities recorded yet.
                                </div>

                            @endforelse

                        </div>

                    </div>

                </div>

            </div>

        </div>
    </div>

</x-app-layout>