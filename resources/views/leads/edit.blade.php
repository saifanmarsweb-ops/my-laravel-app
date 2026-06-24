<x-app-layout>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="bg-white shadow-md rounded-xl border border-gray-200">

                <!-- Header -->
                <div class="px-6 py-5 border-b border-gray-200">
                    <h1 class="text-2xl font-bold text-gray-800">
                        Edit Lead
                    </h1>

                    <p class="text-sm text-gray-500 mt-1">
                        Update lead information and assignment details.
                    </p>
                </div>

                <!-- Validation Errors -->
                @if ($errors->any())
                    <div class="m-6 p-4 rounded-lg bg-red-50 border border-red-200">
                        <ul class="list-disc list-inside text-red-600 text-sm space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Form -->
                <form action="{{ route('leads.update', $lead->id) }}" method="POST" class="p-6">

                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        <!-- Name -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Name
                            </label>

                            <input
                                type="text"
                                name="name"
                                value="{{ old('name', $lead->name) }}"
                                required
                                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        </div>

                        <!-- Email -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Email
                            </label>

                            <input
                                type="email"
                                name="email"
                                value="{{ old('email', $lead->email) }}"
                                required
                                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        </div>

                        <!-- Phone -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Phone
                            </label>

                            <input
                                type="text"
                                name="phone"
                                value="{{ old('phone', $lead->phone) }}"
                                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        </div>

                        <!-- Source -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Source
                            </label>

                            <select
                                name="source_id"
                                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">

                                @foreach($sources as $source)
                                    <option
                                        value="{{ $source->id }}"
                                        {{ old('source_id', $lead->source_id) == $source->id ? 'selected' : '' }}>
                                        {{ $source->name }}
                                    </option>
                                @endforeach

                            </select>
                        </div>

                        <!-- Status -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Status
                            </label>

                            <select
                                name="status_id"
                                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">

                                @foreach($statuses as $status)
                                    <option
                                        value="{{ $status->id }}"
                                        {{ old('status_id', $lead->status_id) == $status->id ? 'selected' : '' }}>
                                        {{ $status->name }}
                                    </option>
                                @endforeach

                            </select>
                        </div>

                        <!-- Assign To -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Assign To
                            </label>

                            <select
                                name="assigned_to"
                                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">

                                <option value="">
                                    Select User
                                </option>

                                @foreach($users as $user)
                                    <option
                                        value="{{ $user->id }}"
                                        {{ old('assigned_to', $lead->assigned_to) == $user->id ? 'selected' : '' }}>
                                        {{ $user->name }}
                                    </option>
                                @endforeach

                            </select>
                        </div>

                        <!-- Follow Up Date -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Follow Up Date
                            </label>

                            <input
                                type="date"
                                name="follow_up_date"
                                value="{{ old('follow_up_date', optional($lead->follow_up_date)->format('Y-m-d')) }}"
                                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        </div>

                        <!-- Notes -->
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Notes
                            </label>

                            <textarea
                                name="notes"
                                rows="5"
                                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('notes', $lead->notes) }}</textarea>
                        </div>

                    </div>

                    <!-- Buttons -->
                    <div class="flex items-center justify-end gap-3 mt-8 pt-6 border-t border-gray-200">

                        <a href="{{ route('leads.index') }}"
                           class="px-5 py-2.5 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50 transition">
                            Cancel
                        </a>

                        <button
                            type="submit"
                            class="px-6 py-2.5 bg-blue-600 text-white rounded-lg font-medium hover:bg-blue-700 shadow-sm transition">
                            Update Lead
                        </button>

                    </div>

                </form>

            </div>

        </div>
    </div>

</x-app-layout>