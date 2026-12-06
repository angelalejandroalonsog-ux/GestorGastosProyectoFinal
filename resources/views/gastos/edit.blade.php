<x-layouts::app title="Editar gasto">

    <div class="p-6 max-w-3xl mx-auto w-full">

        <h1 class="text-2xl font-bold mb-6">
            Editar gasto
        </h1>

        <form
            action="{{ route('gastos.update', $gasto) }}"
            method="POST"
            enctype="multipart/form-data"
        >
            @csrf
            @method('PATCH')

            @include('gastos.formulario')

            <div class="flex gap-3 mt-6">

                <flux:button type="submit" variant="primary">
                    Guardar cambios
                </flux:button>

                <flux:button :href="route('gastos.show', $gasto)">
                    Cancelar
                </flux:button>

            </div>

        </form>

    </div>

</x-layouts::app>
