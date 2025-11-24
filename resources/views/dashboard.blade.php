{{-- resources/views/vaultx.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-indigo-500 to-cyan-500 shadow-lg">
                    <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 19a2 2 0 01-2-2V7a2 2 0 012-2h4l2 2h4a2 2 0 012 2v1M5 19h14a2 2 0 002-2v-5a2 2 0 00-2-2H9a2 2 0 00-2 2v5a2 2 0 01-2 2z" />
                    </svg>
                </div>
                <div>
                    <h2 class="font-bold text-xl text-gray-900 dark:text-gray-100">
                        Vaultx
                    </h2>
                    <p class="text-xs text-gray-500 dark:text-gray-400">Panel de almacenamiento</p>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <div class="hidden sm:flex items-center gap-2 rounded-lg bg-gray-100 px-3 py-1.5 dark:bg-gray-800">
                    <svg class="h-4 w-4 text-emerald-500" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                    </svg>
                    <span class="text-xs font-medium text-gray-700 dark:text-gray-300">Seguro</span>
                </div>
                @if(auth()->user()?->role === 'admin')
                <a href="/admin" class="inline-flex items-center gap-2 rounded-lg border border-indigo-200 bg-gradient-to-r from-indigo-50 to-cyan-50 px-4 py-2 text-sm font-semibold text-indigo-700 shadow-sm transition hover:shadow-md dark:border-indigo-700/50 dark:from-indigo-900/30 dark:to-cyan-900/30 dark:text-indigo-300">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    Admin
                </a>
                @endif
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl space-y-6 sm:px-6 lg:px-8">

            {{-- Toast mejorado con animación --}}
            <div id="toast" class="fixed top-4 right-4 z-50 hidden max-w-md transform transition-all duration-300 ease-out"></div>

            {{-- Métricas de almacenamiento con diseño moderno --}}
            <section class="grid gap-3 sm:grid-cols-3">
                <!-- Almacenamiento -->
                <article class="relative overflow-hidden rounded-lg border border-gray-200 bg-white p-4 dark:border-gray-700 dark:bg-gray-800">
                    <div class="flex items-start justify-between">
                        <div class="flex items-center gap-2.5">
                            <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-indigo-100 dark:bg-indigo-900/30">
                                <svg class="h-4 w-4 text-indigo-600 dark:text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-xs font-medium text-gray-500 dark:text-gray-400">Almacenamiento</h3>
                                <p id="usedTxt" class="text-xl font-semibold text-gray-900 dark:text-white">119.0 KB</p>
                            </div>
                        </div>
                        <span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2 py-0.5 text-[10px] font-medium text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400">
                            <span class="h-1 w-1 animate-pulse rounded-full bg-emerald-500"></span>
                            Live
                        </span>
                    </div>
                    <div class="mt-3">
                        <div class="flex items-center justify-between text-xs">
                            <span class="text-gray-500 dark:text-gray-400">de <span id="quotaTxtInline" class="font-medium text-gray-700 dark:text-gray-300">50 MB</span></span>
                            <span id="percentTxt" class="font-semibold text-indigo-600 dark:text-indigo-400">0%</span>
                        </div>
                        <div class="">
                            <div id="usedBar"
                                style="--used:10%">
                            </div>
                        </div>
                    </div>
                </article>

                <!-- Cuota asignada -->
                <article class="rounded-lg border border-gray-200 bg-white p-4 dark:border-gray-700 dark:bg-gray-800">
                    <div class="flex items-center gap-2.5">
                        <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-amber-100 dark:bg-amber-900/30">
                            <svg class="h-4 w-4 text-amber-600 dark:text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-xs font-medium text-gray-500 dark:text-gray-400">Cuota asignada</h3>
                            <p id="quotaTxt" class="text-xl font-semibold text-gray-900 dark:text-white">50 MB</p>
                        </div>
                    </div>
                    <div class="mt-3 flex items-center gap-1.5 text-[11px] text-gray-500 dark:text-gray-400">
                        <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>Usuario › Grupo › Global</span>
                    </div>
                </article>

                <!-- Archivos -->
                <article class="rounded-lg border border-gray-200 bg-white p-4 dark:border-gray-700 dark:bg-gray-800">
                    <div class="flex items-center gap-2.5">
                        <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-emerald-100 dark:bg-emerald-900/30">
                            <svg class="h-4 w-4 text-emerald-600 dark:text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-xs font-medium text-gray-500 dark:text-gray-400">Archivos</h3>
                            <p id="countTxt" class="text-xl font-semibold text-gray-900 dark:text-white">2</p>
                        </div>
                    </div>
                    <p class="mt-3 text-[11px] text-gray-500 dark:text-gray-400">Archivos subidos por ti</p>
                </article>
            </section>

            {{-- Uploader mejorado --}}
            <section class="rounded-2xl border border-gray-200/60 bg-gradient-to-br from-white to-gray-50/30 p-6 shadow-sm dark:border-gray-700/60 dark:from-gray-800 dark:to-gray-800/50">
                <div class="mb-6 flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-indigo-500 to-cyan-500 shadow-lg">
                        <svg class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white">Subir archivo</h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Arrastra y suelta o selecciona un archivo</p>
                    </div>
                </div>

                <div id="drop" class="group relative overflow-hidden rounded-2xl border-2 border-dashed border-gray-300 bg-gradient-to-br from-gray-50 to-white p-8 text-center transition-all hover:border-indigo-400 hover:bg-gradient-to-br hover:from-indigo-50/50 hover:to-cyan-50/50 dark:border-gray-600 dark:from-gray-900/30 dark:to-gray-800/30 dark:hover:border-indigo-500">
                    <div class="absolute inset-0 bg-gradient-to-br from-indigo-500/0 to-cyan-500/0 opacity-0 transition-opacity group-hover:opacity-10"></div>

                    <div class="relative">
                        <div id="uploadIcon" class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-gradient-to-br from-indigo-100 to-cyan-100 transition-transform group-hover:scale-110 dark:from-indigo-900/30 dark:to-cyan-900/30">
                            <svg class="h-8 w-8 text-indigo-600 dark:text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                            </svg>
                        </div>

                        <div id="uploadContent">
                            <p class="mb-2 text-base font-medium text-gray-700 dark:text-gray-200">
                                Arrastra tu archivo aquí
                            </p>
                            <p class="mb-4 text-sm text-gray-500 dark:text-gray-400">
                                o
                                <label class="cursor-pointer font-semibold text-indigo-600 underline decoration-2 underline-offset-2 transition hover:text-indigo-700 dark:text-indigo-400 dark:hover:text-indigo-300">
                                    explora tus archivos
                                    <input id="fileInput" type="file" class="sr-only" />
                                </label>
                            </p>

                            <div id="filePreview" class="hidden mb-4 rounded-xl border border-gray-200 bg-white p-4 dark:border-gray-700 dark:bg-gray-800">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-lg bg-gradient-to-br from-indigo-500 to-cyan-500">
                                        <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                        </svg>
                                    </div>
                                    <div class="flex-1 text-left">
                                        <p id="fileName" class="font-semibold text-gray-900 dark:text-white"></p>
                                        <p id="fileSize" class="text-sm text-gray-500 dark:text-gray-400"></p>
                                    </div>
                                    <button id="clearFile" type="button" class="flex h-8 w-8 items-center justify-center rounded-lg text-gray-400 transition hover:bg-gray-100 hover:text-gray-600 dark:hover:bg-gray-700 dark:hover:text-gray-300">
                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                        </svg>
                                    </button>
                                </div>
                            </div>

                            <button
                                id="btnUpload"
                                class="group relative inline-flex items-center gap-2 rounded-xl
                                bg-gradient-to-r from-indigo-100 via-violet-100 to-cyan-100
                                px-6 py-3 text-sm font-semibold text-gray-800 shadow-md
                                transition-all duration-300 hover:scale-[1.02] hover:shadow-lg
                                hover:from-indigo-200 hover:via-violet-200 hover:to-cyan-200
                                focus:outline-none focus:ring-2 focus:ring-indigo-400 focus:ring-offset-2
                                disabled:cursor-not-allowed disabled:opacity-60">

                                <svg class="h-5 w-5 stroke-[1.5]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 16V8m0 0l-3 3m3-3l3 3M6 20h12a2 2 0 002-2v-3M4 15v3a2 2 0 002 2" />
                                </svg>

                                <span>Subir archivo</span>
                            </button>


                        </div>

                        <div id="uploadingState" class="hidden flex flex-col items-center justify-center space-y-3">
                            <div class="relative h-14 w-14">
                                <!-- Brillo de fondo -->
                                <div class="absolute inset-0 rounded-full bg-gradient-to-r from-indigo-500 to-cyan-500 opacity-20 blur-md animate-pulse"></div>

                                <!-- Íconos -->
                                <div class="relative flex h-full w-full items-center justify-center">
                                    <svg class="absolute h-10 w-10 animate-spin text-indigo-600 dark:text-indigo-400" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                                    </svg>
                                    <svg class="relative h-6 w-6 text-indigo-600 dark:text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                                    </svg>
                                </div>
                            </div>

                            <div class="text-center">
                                <p class="text-sm font-medium text-gray-900 dark:text-white">Subiendo archivo...</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">Por favor espera</p>
                            </div>

                            <!-- Barra de progreso -->
                            <div class="w-48">
                                <div class="flex items-center justify-between text-[11px] text-gray-600 dark:text-gray-300 mb-1">
                                    <span>Progreso</span>
                                    <span id="uploadPercent" class="font-semibold text-indigo-600 dark:text-indigo-400">0%</span>
                                </div>

                                <div class="relative h-2 w-full overflow-hidden rounded-full bg-gray-200 shadow-inner dark:bg-gray-700">
                                    <div id="progressBar"
                                        class="h-full w-0 rounded-full bg-gradient-to-r from-indigo-500 via-purple-500 to-cyan-500
                  shadow-md transition-all duration-500 ease-out">
                                        <div class="absolute inset-0 bg-white opacity-30 animate-shimmer"></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

                <div class="mt-4 flex items-start gap-2 rounded-lg bg-blue-50 px-4 py-3 dark:bg-blue-900/20">
                    <svg class="mt-0.5 h-5 w-5 flex-shrink-0 text-blue-600 dark:text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <p class="text-xs text-blue-700 dark:text-blue-300">
                        <span class="font-semibold">Validaciones activas:</span> Cuota total, extensiones prohibidas y escaneo de contenidos ZIP.
                    </p>
                </div>
            </section>

            {{-- Tabla de archivos mejorada --}}
            <section class="rounded-2xl border border-gray-200/60 bg-gradient-to-br from-white to-gray-50/30 p-6 shadow-sm dark:border-gray-700/60 dark:from-gray-800 dark:to-gray-800/50">
                <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-emerald-500 to-teal-600 shadow-lg">
                            <svg class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900 dark:text-white">Mis archivos</h3>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Gestiona tus archivos subidos</p>
                        </div>
                    </div>
                    <div class="relative">
                        <input
                            id="search"
                            type="search"
                            placeholder="Buscar archivos..."
                            class="w-full rounded-lg border border-gray-300 bg-white py-2 pl-10 pr-4 text-sm text-gray-900 placeholder-gray-500 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-100 dark:placeholder-gray-400 sm:w-64" />
                    </div>
                </div>

                <div class="overflow-hidden rounded-xl border border-gray-200 shadow-sm dark:border-gray-700">
                    <div class="overflow-x-auto">
                        <table class="w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead class="bg-gradient-to-r from-gray-50 to-gray-100 dark:from-gray-900 dark:to-gray-800">
                                <tr>
                                    <th scope="col" class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-gray-600 dark:text-gray-300">#</th>
                                    <th scope="col" class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-gray-600 dark:text-gray-300">Nombre</th>
                                    <th scope="col" class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-gray-600 dark:text-gray-300">Tamaño</th>
                                    <th scope="col" class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-gray-600 dark:text-gray-300">Tipo</th>
                                    <th scope="col" class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-gray-600 dark:text-gray-300">Fecha</th>
                                    <th scope="col" class="px-6 py-4 text-center text-xs font-bold uppercase tracking-wider text-gray-600 dark:text-gray-300">Acciones</th>
                                </tr>
                            </thead>
                            <tbody id="tbody" class="divide-y divide-gray-100 bg-white dark:divide-gray-700/50 dark:bg-gray-800"></tbody>
                        </table>
                    </div>
                </div>

                <div id="empty" class="mt-6 hidden rounded-xl border border-gray-200 bg-gradient-to-br from-gray-50 to-white p-8 text-center dark:border-gray-700 dark:from-gray-900/30 dark:to-gray-800/30">
                    <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-gray-100 dark:bg-gray-800">
                        <svg class="h-8 w-8 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 13h6m-3-3v6m-9 1V7a2 2 0 012-2h6l2 2h6a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2z" />
                        </svg>
                    </div>
                    <h4 class="mb-2 text-lg font-semibold text-gray-900 dark:text-white">No hay archivos todavía</h4>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Comienza subiendo tu primer archivo usando el panel de arriba</p>
                </div>
            </section>

        </div>
    </div>

    <script>
        const $ = (q) => document.querySelector(q);
        const csrf = document.querySelector('meta[name="csrf-token"]').content;

        const state = {
            files: [],
            usage: {
                used_bytes: 0,
                quota_mb: 0
            },
            uploading: false
        };

        function fmtBytes(n) {
            const u = ['B', 'KB', 'MB', 'GB', 'TB'];
            let i = 0,
                x = Number(n || 0);
            while (x >= 1024 && i < u.length - 1) {
                x /= 1024;
                i++;
            }
            return `${x.toFixed(i ? 1 : 0)} ${u[i]}`;
        }

        function pct(used, quotaMb) {
            const q = Math.max(1, Number(quotaMb || 0) * 1024 * 1024);
            return Math.min(100, Math.round((Number(used || 0) / q) * 100));
        }

        // Toast mejorado con animación
        function toast(msg, type = 'success') {
            const t = $('#toast');
            t.innerHTML = '';

            const icon = type === 'success' ?
                '<svg class="h-5 w-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>' :
                '<svg class="h-5 w-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>';

            const bgColor = type === 'success' ?
                'bg-emerald-50 border-emerald-200 text-emerald-900 dark:bg-emerald-900/30 dark:border-emerald-700/50 dark:text-emerald-100' :
                'bg-red-50 border-red-200 text-red-900 dark:bg-red-900/30 dark:border-red-700/50 dark:text-red-100';

            const iconColor = type === 'success' ? 'text-emerald-500' : 'text-red-500';

            t.className = `fixed top-4 right-4 z-50 flex items-center gap-3 rounded-xl border px-4 py-3 shadow-lg backdrop-blur-sm ${bgColor} animate-slide-in-right`;
            t.innerHTML = `
                <div class="${iconColor}">${icon}</div>
                <p class="text-sm font-medium">${msg}</p>
            `;
            t.classList.remove('hidden');

            clearTimeout(t._tid);
            t._tid = setTimeout(() => {
                t.classList.add('opacity-0', 'translate-x-8');
                setTimeout(() => t.classList.add('hidden'), 300);
            }, 4000);
        }

        async function fetchList() {
            try {
                const r = await fetch('/me/files', {
                    headers: {
                        'Accept': 'application/json'
                    }
                });

                if (!r.ok) {
                    const errorData = await r.json().catch(() => ({}));
                    throw new Error(errorData.error || `Error ${r.status}`);
                }

                const j = await r.json();

                if (!j.ok) {
                    toast(j.error || 'Error al cargar archivos', 'error');
                    return;
                }

                state.files = j.data || [];
                state.usage = j.usage || {
                    used_bytes: 0,
                    quota_mb: 0
                };
                render();
            } catch (err) {
                toast('Error al cargar archivos: ' + err.message, 'error');
            }
        }

        function render() {
            $('#usedTxt').textContent = fmtBytes(state.usage.used_bytes);
            $('#quotaTxt').textContent = `${state.usage.quota_mb} MB`;
            $('#quotaTxtInline').textContent = `${state.usage.quota_mb} MB`;
            $('#countTxt').textContent = state.files.length;

            const percent = pct(state.usage.used_bytes, state.usage.quota_mb);
            $('#percentTxt').textContent = percent + '%';
            const bar = document.getElementById('usedBar');
            bar.style.removeProperty('width'); // limpiar cualquier width directo
            bar.style.setProperty('--used', percent + '%'); // aplicar variable

            const q = ($('#search').value || '').toLowerCase().trim();
            const rows = q ? state.files.filter(f => (f.original_name || '').toLowerCase().includes(q)) : state.files;

            const tb = $('#tbody');
            tb.innerHTML = '';

            rows.forEach(f => {
                const tr = document.createElement('tr');
                tr.className = 'transition-colors hover:bg-indigo-50/50 dark:hover:bg-indigo-900/10';
                tr.innerHTML = `
                    <td class="whitespace-nowrap px-6 py-5 text-sm font-semibold text-gray-600 dark:text-gray-400">#${f.id}</td>
                    <td class="px-6 py-5">
                        <div class="flex items-center gap-3">
                            <div class="flex h-11 w-11 flex-shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-indigo-500 to-cyan-500 shadow-md">
                                <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-semibold text-gray-900 dark:text-white" title="${f.original_name}">${f.original_name}</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">${f.mime || 'N/A'}</p>
                            </div>
                        </div>
                    </td>
                    <td class="whitespace-nowrap px-6 py-5">
                        <span class="text-sm font-semibold text-gray-900 dark:text-white">${fmtBytes(f.size_bytes)}</span>
                    </td>
                    <td class="whitespace-nowrap px-6 py-5">
                        <span class="inline-flex items-center rounded-lg bg-indigo-50 px-3 py-1.5 text-xs font-semibold text-indigo-700 ring-1 ring-inset ring-indigo-200 dark:bg-indigo-900/30 dark:text-indigo-300 dark:ring-indigo-800/50">${f.mime || 'N/A'}</span>
                    </td>
                    <td class="whitespace-nowrap px-6 py-5">
                        <div class="text-sm text-gray-600 dark:text-gray-400">
                            <div class="font-medium">${new Date(f.created_at).toLocaleDateString('es-ES', { day: '2-digit', month: 'short', year: 'numeric' })}</div>
                            <div class="text-xs text-gray-500 dark:text-gray-500">${new Date(f.created_at).toLocaleTimeString('es-ES', { hour: '2-digit', minute: '2-digit' })}</div>
                        </div>
                    </td>
                    <td class="whitespace-nowrap px-6 py-5">
                        <div class="flex items-center justify-center gap-2">
                           <a
                                href="/files/${f.id}/download"
                                class="inline-flex items-center gap-1.5 rounded-lg bg-gray-100 px-4 py-2 text-sm font-semibold text-gray-800 shadow-sm transition-all hover:bg-gray-200 hover:text-indigo-700"
                                >
                                <svg
                                    class="h-4 w-4"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                >
                                    <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"
                                    />
                                </svg>
                                Descargar
                                </a>
                            <button data-del="${f.id}" class="inline-flex items-center gap-1.5 rounded-lg border-2 border-red-200 bg-white px-4 py-2 text-sm font-semibold text-red-600 transition-all hover:border-red-300 hover:bg-red-50 dark:border-red-800/50 dark:bg-gray-800 dark:text-red-400 dark:hover:border-red-700 dark:hover:bg-red-900/20">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                                Eliminar
                            </button>
                        </div>
                    </td>
                `;
                tb.appendChild(tr);
            });

            $('#empty').classList.toggle('hidden', rows.length !== 0);
        }

        function updateFilePreview(file) {
            if (file) {
                $('#fileName').textContent = file.name;
                $('#fileSize').textContent = fmtBytes(file.size);
                $('#filePreview').classList.remove('hidden');
            } else {
                $('#filePreview').classList.add('hidden');
            }
        }

        function setUploadingState(uploading) {
            state.uploading = uploading;
            $('#uploadContent').classList.toggle('hidden', uploading);
            $('#uploadingState').classList.toggle('hidden', !uploading);
            $('#btnUpload').disabled = uploading;
        }

        // File input change
        $('#fileInput').addEventListener('change', e => {
            const f = e.target.files[0];
            updateFilePreview(f);
        });

        // Clear file
        $('#clearFile').addEventListener('click', () => {
            $('#fileInput').value = '';
            updateFilePreview(null);
        });

        // Drag & Drop
        ['dragenter', 'dragover'].forEach(evt => {
            $('#drop').addEventListener(evt, e => {
                e.preventDefault();
                e.stopPropagation();
                $('#drop').classList.add('border-indigo-500', 'bg-indigo-50/50', 'dark:border-indigo-400', 'dark:bg-indigo-900/20');
            });
        });

        ['dragleave', 'drop'].forEach(evt => {
            $('#drop').addEventListener(evt, e => {
                e.preventDefault();
                e.stopPropagation();
                $('#drop').classList.remove('border-indigo-500', 'bg-indigo-50/50', 'dark:border-indigo-400', 'dark:bg-indigo-900/20');
            });
        });

        $('#drop').addEventListener('drop', e => {
            const f = e.dataTransfer.files?.[0];
            if (!f) return;
            const dt = new DataTransfer();
            dt.items.add(f);
            $('#fileInput').files = dt.files;
            updateFilePreview(f);
        });

        // Delete file
        document.addEventListener('click', async ev => {
            const btn = ev.target.closest('button[data-del]');
            if (!btn) return;

            const id = btn.getAttribute('data-del');
            const filename = btn.closest('tr').querySelector('[title]')?.getAttribute('title') || 'este archivo';

            if (!confirm(`¿Estás seguro de eliminar "${filename}"?`)) return;

            btn.disabled = true;
            btn.classList.add('opacity-50');

            try {
                const r = await fetch(`/files/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': csrf,
                        'Accept': 'application/json'
                    }
                });

                if (!r.ok) {
                    const errorData = await r.json().catch(() => ({}));
                    throw new Error(errorData.error || `Error ${r.status}`);
                }

                const j = await r.json();

                if (j.ok) {
                    toast('Archivo eliminado correctamente', 'success');
                    await fetchList();
                } else {
                    throw new Error(j.error || 'No se pudo eliminar');
                }
            } catch (err) {
                toast(err.message, 'error');
                btn.disabled = false;
                btn.classList.remove('opacity-50');
            }
        });

        // Upload file
        async function upload() {
            const file = $('#fileInput').files[0];
            if (!file) {
                toast('Por favor selecciona un archivo', 'error');
                return;
            }

            setUploadingState(true);
            $('#progressBar').style.width = '0%';
            $('#uploadPercent').textContent = '0%';

            try {
                await new Promise((resolve, reject) => {
                    const xhr = new XMLHttpRequest();

                    xhr.upload.onprogress = (ev) => {
                        if (ev.lengthComputable) {
                            const percent = Math.round((ev.loaded / ev.total) * 100);
                            $('#progressBar').style.width = percent + '%';
                            $('#uploadPercent').textContent = percent + '%';
                        }
                    };

                    xhr.onload = () => {
                        let res = {};
                        try {
                            res = JSON.parse(xhr.responseText);
                        } catch (e) {
                            reject(new Error('Error al procesar la respuesta del servidor'));
                            return;
                        }

                        if (xhr.status >= 200 && xhr.status < 300 && res.ok) {
                            toast(`✓ Archivo "${res.file?.name || file.name}" subido correctamente`, 'success');
                            resolve();
                        } else {
                            reject(new Error(res.error || `Error ${xhr.status}: ${xhr.statusText}`));
                        }
                    };

                    xhr.onerror = () => {
                        reject(new Error('Error de conexión. Verifica tu red e intenta nuevamente.'));
                    };

                    xhr.ontimeout = () => {
                        reject(new Error('Tiempo de espera agotado. El archivo puede ser demasiado grande.'));
                    };

                    xhr.open('POST', '/upload', true);
                    xhr.setRequestHeader('X-CSRF-TOKEN', csrf);
                    xhr.timeout = 60000; // 60 segundos

                    const fd = new FormData();
                    fd.append('file', file);
                    xhr.send(fd);
                });

                // Limpiar
                $('#fileInput').value = '';
                updateFilePreview(null);
                await fetchList();

            } catch (err) {
                toast(err.message, 'error');
            } finally {
                setUploadingState(false);
            }
        }

        $('#btnUpload').addEventListener('click', upload);
        $('#search').addEventListener('input', render);

        // Initial load
        fetchList();
    </script>

    <style>
        @keyframes slide-in-right {
            from {
                transform: translateX(100%);
                opacity: 0;
            }

            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        @keyframes shimmer {
            0% {
                transform: translateX(-100%);
            }

            100% {
                transform: translateX(100%);
            }
        }

        .animate-slide-in-right {
            animation: slide-in-right 0.3s ease-out;
        }

        .animate-shimmer {
            animation: shimmer 2s infinite;
        }

        #toast {
            transition: opacity 0.3s ease, transform 0.3s ease;
        }

        progress {
            appearance: none;
            -webkit-appearance: none;
        }

        progress::-webkit-progress-bar {
            background-color: #e5e7eb;
            border-radius: 9999px;
        }

        progress::-webkit-progress-value {
            background: linear-gradient(to right, #6366f1, #06b6d4);
            border-radius: 9999px;
        }

        progress::-moz-progress-bar {
            background: linear-gradient(to right, #6366f1, #06b6d4);
            border-radius: 9999px;
        }

        /* Smooth scroll */
        html {
            scroll-behavior: smooth;
        }

        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f5f9;
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb {
            background: linear-gradient(to bottom, #6366f1, #06b6d4);
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(to bottom, #4f46e5, #0891b2);
        }

        .dark ::-webkit-scrollbar-track {
            background: #1f2937;
        }

        #drop svg,
        #uploadingState svg,
        [x-app-layout] svg {
            max-width: 100%;
            height: auto;
        }

        #usedBar {
            width: var(--used, 0%) !important;
            transition: width .5s ease;
        }
    </style>

</x-app-layout>
