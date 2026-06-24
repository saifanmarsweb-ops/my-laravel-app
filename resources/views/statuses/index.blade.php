<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Status Management
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-700 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <div class="mb-4">
                <a href="{{ route('statuses.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded">
                    Add Status
                </a>
            </div>

            <div class="bg-white shadow rounded p-6">

                <table class="w-full border">

                    <thead>
                        <tr>
                            <th class="border p-2">ID</th>
                            <th class="border p-2">Name</th>
                            <th class="border p-2">Color</th>
                            <th class="border p-2">Order</th>
                            <th class="border p-2">Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($statuses as $status)

                            <tr>

                                <td class="border p-2">
                                    {{ $status->id }}
                                </td>

                                <td class="border p-2">
                                    {{ $status->name }}
                                </td>

                                <td class="border p-2">

                                    <span style="width:20px;
                                                height:20px;
                                                display:inline-block;
                                                background:{{ $status->color }};
                                            ">
                                    </span>

                                    {{ $status->color }}

                                </td>

                                <td class="border p-2">
                                    {{ $status->order }}
                                </td>

                                <td class="border p-2">

                                    <a href="{{ route('statuses.edit', $status->id) }}" class="text-blue-600">
                                        Edit
                                    </a>

                                    <form action="{{ route('statuses.destroy', $status->id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" onclick="return confirm('Delete Status?')"
                                            class="text-red-600 ml-2">
                                            Delete
                                        </button>

                                    </form>

                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        </div>
    </div>

</x-app-layout>