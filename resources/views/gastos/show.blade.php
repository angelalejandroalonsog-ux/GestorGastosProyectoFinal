<x-layouts::app title="Detalle del gasto">

    <div class="p-6 max-w-3xl mx-auto w-full">

        <h1 class="text-2xl font-bold mb-6">
            Detalle del gasto
        </h1>

        @if (session('success'))
            <div class="bg-green-500/10 text-green-500 p-4 rounded-lg mb-4">
                {{ session('success') }}
            </div>
        @endif

        <div class="border border-zinc-500 rounded-xl p-6 space-y-4">

            <div>
                <p class="text-sm text-zinc-500">Monto</p>

                <p class="text-3xl font-bold">
                    ${{ number_format($gasto->monto, 2) }} MXN
                </p>
            </div>

            <p>
                <strong>Fecha:</strong>
                {{ $gasto->fecha }}
            </p>

            <p>
                <strong>Descripción:</strong>
                {{ $gasto->descripcion }}
            </p>

            <p>
                <strong>Forma de pago:</strong>
                {{ ucfirst($gasto->forma_pago) }}
            </p>

            <div>
                <strong>Categorías:</strong>

                <div class="flex flex-wrap gap-2 mt-2">

                    @forelse ($gasto->categorias as $categoria)
                        <span class="rounded-lg bg-zinc-200 dark:bg-zinc-700 px-3 py-1">
                            {{ $categoria->nombre }}
                        </span>
                    @empty
                        <p>Sin categoría</p>
                    @endforelse

                </div>
            </div>

            @if ($gasto->imagen)

                <div>
                    <strong>Imagen del gasto:</strong>

                    <img
                        src="{{ route('gastos.imagen', $gasto) }}"
                        alt="Comprobante del gasto"
                        class="max-w-full max-h-96 rounded-lg mt-3"
                    >
                </div>

            @else
                <p class="text-zinc-500">
                    No hay imagen adjunta.
                </p>
            @endif

        </div>

       

        <div class="flex flex-wrap gap-3 mt-6">

            <flux:button :href="route('gastos.index')">
                Regresar
            </flux:button>

            @can('update', $gasto)

                <flux:button
                    variant="primary"
                    :href="route('gastos.edit', $gasto)"
                >
                    Editar
                </flux:button>

            @endcan

            @can('delete', $gasto)

                <form
                    action="{{ route('gastos.destroy', $gasto) }}"
                    method="POST"
                    onsubmit="return confirm('¿Seguro que deseas eliminar este gasto?')"
                >
                    @csrf
                    @method('DELETE')

                    <flux:button type="submit" variant="danger">
                        Eliminar
                    </flux:button>

                </form>

            @endcan

        </div>



    </div>

</x-layouts::app>
