<x-layouts::app title="Registrar gasto">

    <div class="p-6 max-w-3xl mx-auto w-full">

        <h1 class="text-2xl font-bold mb-6">
            Registrar gasto
        </h1>

        <form
            action="{{ route('gastos.store') }}"
            method="POST"
            enctype="multipart/form-data"
        >
            @csrf

            @include('gastos.formulario')

            <div class="flex gap-3 mt-6">

                <flux:button type="submit" variant="primary">
                    Guardar gasto
                </flux:button>

                <flux:button :href="route('gastos.index')">
                    Cancelar
                </flux:button>

            </div>

        </form>

    </div>

</x-layouts::app>
