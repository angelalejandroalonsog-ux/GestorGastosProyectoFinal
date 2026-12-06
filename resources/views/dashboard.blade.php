<x-layouts::app title="Resumen financiero">

    <div class="p-6 space-y-6 w-full">

        <div class="flex flex-wrap items-center justify-between gap-4">

            <div>
                <h1 class="text-3xl font-bold">
                    Resumen financiero
                </h1>

                <p class="text-zinc-500 mt-1">
                    {{ ucfirst($mes) }}
                </p>
            </div>

            <flux:button
                variant="primary"
                icon="plus"
                :href="route('gastos.create')"
            >
                Nuevo gasto
            </flux:button>

        </div>

        {{-- Tarjetas de estadísticas --}}

        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">

            <div class="border border-zinc-500/40 rounded-xl p-5">
                <p class="text-zinc-500">Total del mes</p>

                <p class="text-3xl font-bold mt-2">
                    ${{ number_format($total, 2) }}
                </p>

                <p class="text-sm text-zinc-500 mt-2">MXN</p>
            </div>

            <div class="border border-zinc-500/40 rounded-xl p-5">
                <p class="text-zinc-500">Gastos del mes</p>

                <p class="text-3xl font-bold mt-2">
                    {{ $cantidad }}
                </p>

                <p class="text-sm text-zinc-500 mt-2">
                    Registros
                </p>
            </div>

            <div class="border border-zinc-500/40 rounded-xl p-5">
                <p class="text-zinc-500">Promedio por gasto</p>

                <p class="text-3xl font-bold mt-2">
                    ${{ number_format($promedio, 2) }}
                </p>

                <p class="text-sm text-zinc-500 mt-2">MXN</p>
            </div>

            <div class="border border-zinc-500/40 rounded-xl p-5">
                <p class="text-zinc-500">Gasto más alto</p>

                <p class="text-3xl font-bold mt-2">
                    ${{ number_format($mayor, 2) }}
                </p>

                <p class="text-sm text-zinc-500 mt-2">MXN</p>
            </div>

        </div>

        {{-- Distribución por categorías --}}

        <div class="border border-zinc-500/40 rounded-xl p-6">

            <h2 class="text-xl font-bold mb-5">
                Gastos por categoría
            </h2>

            <div class="space-y-5">

                @forelse ($porCategoria as $nombre => $monto)

                    @php
                        $porcentaje = $total > 0
                            ? ($monto / $total) * 100
                            : 0;
                    @endphp

                    <div>

                        <div class="flex justify-between gap-2 mb-2">

                            <span>{{ $nombre }}</span>

                            <span>
                                ${{ number_format($monto, 2) }}
                                ({{ number_format($porcentaje, 1) }}%)
                            </span>

                        </div>

                        <div class="w-full bg-zinc-200 dark:bg-zinc-700 rounded-full h-3 overflow-hidden">

                            <div
                                class="bg-indigo-500 rounded-full h-3"
                                style="width: {{ min(100, $porcentaje) }}%"
                            ></div>

                        </div>

                    </div>

                @empty

                    <p class="text-zinc-500">
                        Todavía no tienes gastos clasificados este mes.
                    </p>

                @endforelse

            </div>

            <p class="text-sm text-zinc-500 mt-5">
                Un gasto puede pertenecer a varias categorías,
                por lo que los porcentajes pueden sumar más del 100%.
            </p>

        </div>

        {{-- Últimos movimientos --}}

        <div class="border border-zinc-500/40 rounded-xl p-6">

            <div class="flex flex-wrap items-center justify-between gap-3 mb-5">

                <h2 class="text-xl font-bold">
                    Últimos movimientos
                </h2>

                <flux:button :href="route('gastos.index')" size="sm">
                    Ver todos
                </flux:button>

            </div>

            <div class="divide-y divide-zinc-500/30">

                @forelse ($ultimosGastos as $gasto)

                    <div class="flex flex-wrap items-center justify-between gap-4 py-4">

                        <div class="flex-1 min-w-0">

                            <p class="font-medium break-words">
                                {{ $gasto->descripcion }}
                            </p>

                            <p class="text-sm text-zinc-500">

                                {{ $gasto->fecha }}

                                ·

                                {{ $gasto->categorias->pluck('nombre')->implode(', ') ?: 'Sin categoría' }}

                            </p>

                        </div>

                        <p class="font-bold">
                            ${{ number_format($gasto->monto, 2) }}
                        </p>

                        <flux:button
                            size="sm"
                            :href="route('gastos.show', $gasto)"
                        >
                            Detalle
                        </flux:button>

                    </div>

                @empty

                    <p class="text-zinc-500">
                        Todavía no tienes gastos registrados.
                    </p>

                @endforelse

            </div>

        </div>

        {{-- Reporte mensual --}}

        <div class="border border-zinc-500/40 rounded-xl p-6">

            <h2 class="text-xl font-bold mb-2">
                Reporte mensual
            </h2>

            <p class="text-zinc-500 mb-4">
                Recibe un resumen de tus gastos del mes
                en tu correo electrónico.
            </p>

            <form action="{{ route('gastos.reporte') }}" method="POST">
                @csrf

                <flux:button icon="envelope" type="submit">
                    Enviar reporte
                </flux:button>

            </form>

        </div>

    </div>

</x-layouts::app>
