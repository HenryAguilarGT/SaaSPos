<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <title>SaaS POS Guatemala</title>
        <script src="https://cdn.tailwindcss.com"></script>
        <style>
            body {
                background: radial-gradient(circle at top left, rgba(255, 255, 255, 0.16), transparent 20%),
                            linear-gradient(180deg, #f7f7f7 0%, #eef2f7 100%);
                color: #0f172a;
            }
            .brand-glow {
                box-shadow: 0 25px 80px rgba(15, 23, 42, 0.08);
            }
            .glass-card {
                background: rgba(255, 255, 255, 0.82);
                border: 1px solid rgba(15, 23, 42, 0.08);
                backdrop-filter: blur(18px);
            }
        </style>
    </head>
    <body class="min-h-screen text-slate-900">
        <div class="relative overflow-hidden">
            <div class="absolute inset-x-0 top-0 h-48 bg-[radial-gradient(circle_at_top,rgba(255,255,255,0.9),transparent_55%)]"></div>
            <div class="absolute left-6 top-24 h-80 w-80 rounded-full bg-slate-200/50 blur-3xl"></div>
            <div class="absolute right-0 top-32 h-72 w-72 rounded-full bg-amber-100/40 blur-3xl"></div>

            <div class="relative mx-auto min-h-screen max-w-7xl px-6 py-10 sm:px-8 lg:px-12">
                <header class="flex flex-col gap-8 lg:flex-row lg:items-center lg:justify-between">
                    <div>
                        <a href="/" class="inline-flex items-center gap-3 text-lg font-semibold text-slate-900">
                            <span class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-slate-900 text-white">POS</span>
                            SaaS POS Guatemala
                        </a>
                        <p class="mt-4 max-w-2xl text-sm leading-7 text-slate-600">
                            Un punto de venta minimalista y confiable, pensado para comercios guatemaltecos que requieren facturación electrónica y control preciso.
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-3">
                        @if (Route::has('login'))
                            @auth
                                <a href="{{ url('/dashboard') }}" class="rounded-full bg-slate-900 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-slate-800">Ir al panel</a>
                            @else
                                <a href="{{ route('login') }}" class="rounded-full bg-slate-900 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-slate-800">Iniciar sesión</a>
                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="rounded-full border border-slate-300 bg-white px-5 py-2.5 text-sm font-semibold text-slate-900 transition hover:bg-slate-50">Registrarse</a>
                                @endif
                            @endauth
                        @endif
                    </div>
                </header>

                <main class="mt-16 grid gap-12 lg:grid-cols-[1.4fr_0.9fr] lg:items-start">
                    <section class="relative z-10">
                        <span class="inline-flex rounded-full bg-slate-100 px-3 py-1 text-sm font-semibold text-slate-900">SaaS POS elegante</span>
                        <h1 class="mt-6 text-5xl font-semibold tracking-tight text-slate-950 sm:text-6xl">Tu negocio con una imagen clara, profesional y moderna.</h1>
                        <p class="mt-6 max-w-2xl text-lg leading-8 text-slate-600">
                            Una plataforma de ventas que combina simplicidad, cumplimiento FEL y una experiencia limpia para dueños y cajeros.
                        </p>
                        <div class="mt-10 flex flex-wrap items-center gap-4">
                            <a href="{{ route('register') }}" class="inline-flex items-center justify-center rounded-full bg-slate-900 px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-slate-900/10 transition hover:bg-slate-800">Crear cuenta</a>
                            <a href="{{ route('login') }}" class="inline-flex items-center justify-center rounded-full border border-slate-300 bg-white px-6 py-3 text-sm font-semibold text-slate-900 transition hover:bg-slate-50">Iniciar sesión</a>
                        </div>
                    </section>

                    <aside class="glass-card relative z-10 rounded-[2rem] p-8 shadow-lg shadow-slate-950/5">
                        <h2 class="text-xl font-semibold text-slate-950">Perfecto para comercios que buscan:</h2>
                        <ul class="mt-6 space-y-4 text-slate-700">
                            <li class="flex gap-4">
                                <span class="mt-1 inline-flex h-10 w-10 items-center justify-center rounded-full bg-slate-900 text-white">1</span>
                                <div>
                                    <strong class="block text-slate-950">Procesos simples</strong>
                                    <span>Ventas, clientes y facturas en una experiencia fluida.</span>
                                </div>
                            </li>
                            <li class="flex gap-4">
                                <span class="mt-1 inline-flex h-10 w-10 items-center justify-center rounded-full bg-slate-900 text-white">2</span>
                                <div>
                                    <strong class="block text-slate-950">Cumplimiento seguro</strong>
                                    <span>FEL integrado para facturación electrónica sin dolores de cabeza.</span>
                                </div>
                            </li>
                            <li class="flex gap-4">
                                <span class="mt-1 inline-flex h-10 w-10 items-center justify-center rounded-full bg-slate-900 text-white">3</span>
                                <div>
                                    <strong class="block text-slate-950">Imagen profesional</strong>
                                    <span>Una presencia digital sobria que transmite confianza.</span>
                                </div>
                            </li>
                        </ul>
                    </aside>
                </main>

                <section class="mt-16 grid gap-6 lg:grid-cols-3">
                    <div class="glass-card rounded-[1.75rem] p-8 shadow-lg shadow-slate-950/5">
                        <h3 class="text-lg font-semibold text-slate-950">Ventas más fluidas</h3>
                        <p class="mt-3 text-slate-600">Atiende más rápido y simplifica el flujo de caja con un POS sencillo y confiable.</p>
                    </div>
                    <div class="glass-card rounded-[1.75rem] p-8 shadow-lg shadow-slate-950/5">
                        <h3 class="text-lg font-semibold text-slate-950">Reportes claros</h3>
                        <p class="mt-3 text-slate-600">Accede a datos precisos de ventas y clientes desde un panel amigable.</p>
                    </div>
                    <div class="glass-card rounded-[1.75rem] p-8 shadow-lg shadow-slate-950/5">
                        <h3 class="text-lg font-semibold text-slate-950">Diseño corporativo</h3>
                        <p class="mt-3 text-slate-600">Atractivo sin estridencias, ideal para negocios que buscan confianza y elegancia.</p>
                    </div>
                </section>

                <footer class="mt-20 border-t border-slate-200/70 pt-8 text-sm text-slate-500">
                    SaaS POS Guatemala — punto de venta con estilo corporativo y preparado para facturación electrónica.
                </footer>
            </div>
        </div>
    </body>
</html>
