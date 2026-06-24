<x-app-layout>

    <div class="container">

        <h2>Edit Status</h2>

        @if($errors->any())

            <div style="color:red">

                <ul>

                    @foreach($errors->all() as $error)

                        <li>{{ $error }}</li>

                    @endforeach

                </ul>

            </div>

        @endif

        <form
            action="{{ route('statuses.update', $status->id) }}"
            method="POST"
        >

            @csrf
            @method('PUT')

            <label>Name</label>

            <br>

            <input
                type="text"
                name="name"
                value="{{ old('name', $status->name) }}"
            >

            <br><br>

            <label>Color</label>

            <br>

            <input
                type="color"
                name="color"
                value="{{ $status->color }}"
            >

            <br><br>

            <label>Order</label>

            <br>

            <input
                type="number"
                name="order"
                value="{{ $status->order }}"
            >

            <br><br>

            <button type="submit">
                Update Status
            </button>

        </form>

    </div>

</x-app-layout>