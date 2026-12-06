<div class="space-y-5">

    @if ($errors->any())
        <div class="rounded-lg bg-red-500/10 text-red-500 p-4">
            <strong>Revisa los siguientes errores:</strong>

            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div>
        <label for="fecha" class="block mb-2">
            Fecha
        </label>

        <input
            type="date"
            name="fecha"
            id="fecha"
            value="{{ old('fecha', $gasto->fecha ?? now()->toDateString()) }}"
            class="w-full rounded-lg border border-zinc-500 bg-transparent p-3"
            required
        >
    </div>

    <div>
        <label for="descripcion" class="block mb-2">
            Descripción
        </label>

        <textarea
            name="descripcion"
            id="descripcion"
            rows="3"
            maxlength="1000"
            class="w-full rounded-lg border border-zinc-500 bg-transparent p-3"
            required
        >{{ old('descripcion', $gasto->descripcion) }}</textarea>
    </div>

    <div>
        <label for="forma_pago" class="block mb-2">
            Forma de pago
        </label>

        <select
            name="forma_pago"
            id="forma_pago"
            class="w-full rounded-lg border border-zinc-500 bg-white dark:bg-zinc-900 p-3"
            required
        >
            <option value="">Selecciona una opción</option>

            <option value="efectivo"
                @selected(old('forma_pago', $gasto->forma_pago) === 'efectivo')>
                Efectivo
            </option>

            <option value="credito"
                @selected(old('forma_pago', $gasto->forma_pago) === 'credito')>
                Crédito
            </option>

            <option value="debito"
                @selected(old('forma_pago', $gasto->forma_pago) === 'debito')>
                Débito
            </option>
        </select>
    </div>

    <div>
        <label for="monto" class="block mb-2">
            Monto ($ MXN)
        </label>

        <input
            type="number"
            name="monto"
            id="monto"
            step="0.01"
            min="0.01"
            max="99999999.99"
            value="{{ old('monto', $gasto->monto) }}"
            class="w-full rounded-lg border border-zinc-500 bg-transparent p-3"
            required
        >
    </div>

    <div>
        <label for="categorias" class="block mb-2">
            Categorías
        </label>

        <select
            name="categorias[]"
            id="categorias"
            multiple
            required
            size="5"
            class="w-full rounded-lg border border-zinc-500 bg-white dark:bg-zinc-900 p-3"
        >
            @foreach ($categorias as $categoria)
                <option
                    value="{{ $categoria->id }}"
                    @selected(in_array(
                        $categoria->id,
                        old('categorias', $gasto->categorias->modelKeys())
                    ))
                >
                    {{ $categoria->nombre }}
                </option>
            @endforeach
        </select>

        <p class="text-sm text-zinc-500 mt-2">
            Mantén presionada la tecla Ctrl para seleccionar varias categorías.
        </p>
    </div>

    <div>
        <label for="imagen" class="block mb-2">
            Imagen del gasto (opcional)
        </label>

        <input
            type="file"
            name="imagen"
            id="imagen"
            accept="image/*"
            class="w-full rounded-lg border border-zinc-500 p-3"
        >

        <p class="text-sm text-zinc-500 mt-2">
            Tamaño máximo: 10 MB.
        </p>

        @if ($gasto->imagen)
            <p class="mt-3">Imagen actual:</p>

            <img
                src="{{ route('gastos.imagen', $gasto) }}"
                alt="Imagen actual"
                class="max-h-48 rounded-lg mt-2"
            >
        @endif
    </div>

</div>
