<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <title>SaaS POS Guatemala</title>
        <script src="https://cdn.tailwindcss.com"></script>
    </head>
    <body class="min-h-screen bg-slate-100 text-slate-900">
        <div class="mx-auto flex min-h-screen max-w-7xl flex-col px-6 py-10 sm:px-8 lg:px-12">
            <header class="flex flex-col gap-8 lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <a href="/" class="inline-flex items-center gap-3 text-lg font-semibold text-red-600">
                        <span class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-red-100 text-red-700">POS</span>
                        SaaS POS Guatemala
                    </a>
                    <p class="mt-4 max-w-2xl text-sm leading-7 text-slate-600">
                        Plataforma de punto de venta en la nube para negocios guatemaltecos. Facturación, inventario, clientes y ventas desde un solo panel fácil de usar.
                    </p>
                </div>

                <div class="flex flex-wrap gap-3">
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}" class="rounded-full bg-red-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-red-700">Ir al panel</a>
                        @else
                            <a href="{{ route('login') }}" class="rounded-full bg-red-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-red-700">Iniciar sesión</a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="rounded-full border border-slate-300 bg-white px-5 py-2.5 text-sm font-semibold text-slate-900 transition hover:bg-slate-100">Registrarse</a>
                            @endif
                        @endauth
                    @endif
                </div>
            </header>

            <main class="mt-16 grid gap-12 lg:grid-cols-[1.3fr_0.9fr] lg:items-start">
                <section>
                    <span class="inline-flex rounded-full bg-red-100 px-3 py-1 text-sm font-semibold text-red-700">POS para Guatemala</span>
                    <h1 class="mt-6 text-4xl font-bold tracking-tight text-slate-900 sm:text-5xl">Lleva tu negocio al siguiente nivel con el punto de venta en la nube pensado para Guatemala.</h1>
                    <p class="mt-6 max-w-2xl text-lg leading-8 text-slate-600">
                        Controla ventas, inventario, clientes y facturación electrónica. Ideal para tiendas, restaurantes y comercios que buscan una solución simple, segura y lista para FEL.
                    </p>
                    <div class="mt-10 flex flex-wrap items-center gap-4">
                        <a href="{{ route('login') }}" class="inline-flex items-center justify-center rounded-full bg-red-600 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-red-700">Comenzar ahora</a>
                        <a href="{{ route('register') }}" class="inline-flex items-center justify-center rounded-full border border-slate-300 bg-white px-6 py-3 text-sm font-semibold text-slate-900 transition hover:bg-slate-100">Crear cuenta</a>
                    </div>
                </section>

                <aside class="rounded-3xl border border-slate-200 bg-white p-8 shadow-sm">
                    <h2 class="text-xl font-semibold text-slate-900">Perfecto para:</h2>
                    <ul class="mt-6 space-y-4 text-slate-600">
                        <li class="flex gap-3">
                            <span class="mt-1 inline-flex h-8 w-8 items-center justify-center rounded-full bg-red-100 text-red-700">1</span>
                            <span>Comercios locales y pequeñas tiendas con ventas rápidas.</span>
                        </li>
                        <li class="flex gap-3">
                            <span class="mt-1 inline-flex h-8 w-8 items-center justify-center rounded-full bg-red-100 text-red-700">2</span>
                            <span>Restaurantes, cafés y food trucks que requieren gestión de pedidos.</span>
                        </li>
                        <li class="flex gap-3">
                            <span class="mt-1 inline-flex h-8 w-8 items-center justify-center rounded-full bg-red-100 text-red-700">3</span>
                            <span>Negocios que necesitan cumplimiento con facturación electrónica (FEL).</span>
                        </li>
                    </ul>
                </aside>
            </main>

            <section class="mt-16 grid gap-6 lg:grid-cols-3">
                <div class="rounded-3xl border border-slate-200 bg-white p-8 shadow-sm">
                    <h3 class="text-lg font-semibold text-slate-900">Ventas rápidas</h3>
                    <p class="mt-3 text-slate-600">Registra ventas en segundos, imprime tickets y controla tu caja desde cualquier dispositivo.</p>
                </div>
                <div class="rounded-3xl border border-slate-200 bg-white p-8 shadow-sm">
                    <h3 class="text-lg font-semibold text-slate-900">Inventario en tiempo real</h3>
                    <p class="mt-3 text-slate-600">Sigue stock, recibe notificaciones y evita quiebres de inventario con actualizaciones automáticas.</p>
                </div>
                <div class="rounded-3xl border border-slate-200 bg-white p-8 shadow-sm">
                    <h3 class="text-lg font-semibold text-slate-900">Clientes y reportes</h3>
                    <p class="mt-3 text-slate-600">Administra clientes frecuentes, genera reportes de ventas y toma decisiones basadas en datos.</p>
                </div>
            </section>

            <footer class="mt-20 border-t border-slate-200 pt-8 text-sm text-slate-500">
                SaaS POS Guatemala — Solución lista para usar en comercios guatemaltecos. <span class="hidden sm:inline">Desarrollado para crecer con tu negocio.</span>
            </footer>
        </div>
    </body>
</html>
