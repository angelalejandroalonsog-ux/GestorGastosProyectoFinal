<!DOCTYPE html>
<html lang="es" class="dark">

<head>
    @include('partials.head')
</head>

<body class="min-h-screen bg-zinc-50 text-zinc-900 dark:bg-zinc-950 dark:text-zinc-100">

    <header class="max-w-6xl mx-auto px-6 py-6">

        <nav class="flex flex-wrap items-center justify-between gap-4">

            <div class="flex items-center gap-3">

                <x-app-logo-icon class="size-8" />

                <span class="text-xl font-bold">
                    Gestor de Gastos
                </span>

            </div>

            <div class="flex items-center gap-4">

                @auth

                    <a href="{{ route('dashboard') }}"
                       class="rounded-lg bg-zinc-900 text-white dark:bg-white dark:text-zinc-900 px-5 py-2">
                        Mi panel
                    </a>

                @else

                    <a href="{{ route('login') }}"
                       class="hover:underline">
                        Iniciar sesión
                    </a>

                    @if (Route::has('register'))

                        <a href="{{ route('register') }}"
                           class="rounded-lg bg-zinc-900 text-white dark:bg-white dark:text-zinc-900 px-5 py-2">
                            Registrarse
                        </a>

                    @endif

                @endauth

            </div>

        </nav>

    </header>

    <main class="max-w-6xl mx-auto px-6">

        <section class="text-center py-20 md:py-28">

            <p class="text-sm font-semibold tracking-widest text-indigo-500 uppercase mb-4">
                Finanzas personales
            </p>

            <h1 class="text-4xl md:text-6xl font-bold mb-6">
                Toma el control de tus gastos.
            </h1>

            <p class="text-lg text-zinc-500 dark:text-zinc-400 max-w-2xl mx-auto mb-10">
                Organiza tus movimientos, conoce tus hábitos
                de consumo y consulta tus finanzas desde
                un solo lugar.
            </p>

            @auth

                <a href="{{ route('dashboard') }}"
                   class="inline-block bg-indigo-600 hover:bg-indigo-700 text-white px-8 py-3 rounded-xl font-semibold">
                    Consultar mis finanzas
                </a>

            @else

                <a href="{{ route('register') }}"
                   class="inline-block bg-indigo-600 hover:bg-indigo-700 text-white px-8 py-3 rounded-xl font-semibold">
                    Comenzar ahora
                </a>

            @endauth

        </section>

        <section class="grid grid-cols-1 md:grid-cols-3 gap-6 pb-16">

            <div class="border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 rounded-xl p-6">

                <h2 class="text-xl font-bold mb-3">
                    Registra tus gastos
                </h2>

                <p class="text-zinc-500 dark:text-zinc-400">
                    Guarda tus movimientos, clasifícalos
                    en distintas categorías y adjunta
                    sus comprobantes.
                </p>

            </div>

            <div class="border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 rounded-xl p-6">

                <h2 class="text-xl font-bold mb-3">
                    Analiza tus finanzas
                </h2>

                <p class="text-zinc-500 dark:text-zinc-400">
                    Consulta tus gastos mensuales, promedios,
                    estadísticas y movimientos recientes.
                </p>

            </div>

            <div class="border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 rounded-xl p-6">

                <h2 class="text-xl font-bold mb-3">
                    Recibe reportes
                </h2>

                <p class="text-zinc-500 dark:text-zinc-400">
                    Obtén un resumen mensual de tus gastos
                    directamente en tu correo electrónico.
                </p>

            </div>

        </section>

    </main>

    <footer class="border-t border-zinc-200 dark:border-zinc-800 text-center text-sm text-zinc-500 py-8">

        <p>Gestor de Gastos &copy; {{ now()->year }}</p>

        <p class="mt-2">
            Proyecto de Programación para Internet
        </p>

    </footer>

</body>
</html>
