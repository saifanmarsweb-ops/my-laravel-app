<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Create Status
        </h2>
    </x-slot>

    <div class="py-6">

        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow rounded p-6">

                @if($errors->any())

                    <div class="mb-4 text-red-600">

                        <ul>

                            @foreach($errors->all() as $error)

                                <li>{{ $error }}</li>

                            @endforeach

                        </ul>

                    </div>

                @endif

                <form action="{{ route('statuses.store') }}" method="POST">

                    @csrf

                    <div class="mb-4">

                        <label>Name</label>

                        <input
                            type="text"
                            name="name"
                            value="{{ old('name') }}"
                            class="w-full border rounded mt-1"
                        >

                    </div>

                    <div class="mb-4">

                        <label>Color</label>

                        <input
                            type="color"
                            name="color"
                            value="#3b82f6"
                        >

                    </div>

                    <div class="mb-4">

                        <label>Order</label>

                        <input
                            type="number"
                            name="order"
                            value="0"
                            class="w-full border rounded mt-1"
                        >

                    </div>

                    <button
                        type="submit"
                        class="px-4 py-2 bg-green-600 text-white rounded"
                    >
                        Save Status
                    </button>

                </form>

            </div>

        </div>

    </div>

</x-app-layout>