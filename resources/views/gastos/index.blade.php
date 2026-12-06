<x-layouts::app title="Mis gastos">

    <div class="p-6">

        
    <div class="flex flex-wrap justify-between items-center gap-3 mb-6">

        <h1 class="text-2xl font-bold">
            Mis gastos
        </h1>

        <div class="flex flex-wrap gap-3">

            <form action="{{ route('gastos.reporte') }}" method="POST">
                @csrf

                <flux:button type="submit" icon="envelope">
                    Enviar reporte mensual
                </flux:button>
            </form>

            <flux:button
                variant="primary"
                icon="plus"
                :href="route('gastos.create')"
            >
                Nuevo gasto
            </flux:button>

        </div>

</div>


        @if (session('success'))
            <div class="bg-green-500/10 text-green-500 p-4 rounded-lg mb-4">
                {{ session('success') }}
            </div>
        @endif

        <div class="overflow-x-auto rounded-lg border border-zinc-300 dark:border-zinc-700">

            <table class="w-full text-left">

                <thead class="bg-zinc-100 dark:bg-zinc-800">
                    <tr>
                        <th class="p-3">Fecha</th>
                        <th class="p-3">Descripción</th>
                        <th class="p-3">Forma de pago</th>
                        <th class="p-3">Monto</th>
                        <th class="p-3">Categorías</th>
                        <th class="p-3">Acciones</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($gastos as $gasto)

                        <tr class="border-b border-zinc-200 dark:border-zinc-700">

                            <td class="p-3">
                                {{ $gasto->fecha }}
                            </td>

                            <td class="p-3">
                                {{ $gasto->descripcion }}
                            </td>

                            <td class="p-3">
                                {{ ucfirst($gasto->forma_pago) }}
                            </td>

                            <td class="p-3">
                                ${{ number_format($gasto->monto, 2) }}
                            </td>

                            <td class="p-3">
                                {{ $gasto->categorias->pluck('nombre')->implode(', ') ?: 'Sin categoría' }}
                            </td>

                            <td class="p-3">
                                @can('view', $gasto)
                                    <flux:button
                                        size="sm"
                                        :href="route('gastos.show', $gasto)"
                                    >
                                        Ver detalle
                                @endcan
                                </flux:button>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="p-6 text-center">
                                No tienes gastos registrados.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</x-layouts::app>
