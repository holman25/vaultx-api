<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-4">
                <div class="relative">
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-indigo-600 via-purple-600 to-cyan-600 shadow-xl shadow-indigo-500/30">
                        <svg class="h-7 w-7 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 19a2 2 0 01-2-2V7a2 2 0 012-2h4l2 2h4a2 2 0 012 2v1M5 19h14a2 2 0 002-2v-5a2 2 0 00-2-2H9a2 2 0 00-2 2v5a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                    <div class="absolute -bottom-1 -right-1 h-4 w-4 rounded-full bg-emerald-500 border-2 border-white dark:border-gray-900"></div>
                </div>
                <div>
                    <h2 class="font-bold text-2xl text-gray-900 dark:text-gray-100 tracking-tight">
                        Vaultx Admin
                    </h2>
                    <p class="text-sm text-gray-500 dark:text-gray-400 flex items-center gap-2">
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        Panel de configuración y administración
                    </p>
                </div>
            </div>
            <a href="/app"
                class="inline-flex items-center gap-2 rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 shadow-sm transition-all hover:bg-gray-50 hover:shadow dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200 dark:hover:bg-gray-700">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Volver a usuario
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl space-y-8 sm:px-6 lg:px-8">

            @if (session('msg'))
            <div class="animate-in fade-in slide-in-from-top-2 duration-300 rounded-2xl border border-emerald-200 bg-gradient-to-r from-emerald-50 to-teal-50 px-5 py-4 shadow-sm dark:border-emerald-700/40 dark:from-emerald-900/20 dark:to-teal-900/20">
                <div class="flex items-center gap-3">
                    <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-emerald-500 shadow-sm">
                        <svg class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>
                    <p class="font-medium text-emerald-900 dark:text-emerald-100">{{ session('msg') }}</p>
                </div>
            </div>
            @endif

            {{-- Resumen rápido --}}
            <div class="grid gap-6 sm:grid-cols-3">
                <div class="group relative overflow-hidden rounded-2xl border border-gray-200 bg-white p-6 shadow-sm transition-all hover:shadow-md dark:border-gray-700 dark:bg-gray-800">
                    <div class="absolute right-0 top-0 h-24 w-24 translate-x-8 -translate-y-8 rounded-full bg-gradient-to-br from-indigo-500 to-purple-500 opacity-10 blur-2xl"></div>
                    <div class="relative">
                        <div class="mb-3 flex items-center justify-between">
                            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-100 dark:bg-indigo-900/30">
                                <svg class="h-5 w-5 text-indigo-600 dark:text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                </svg>
                            </div>
                        </div>
                        <div class="text-sm font-medium text-gray-500 dark:text-gray-400">Grupos activos</div>
                        <div class="mt-1 text-3xl font-bold text-gray-900 dark:text-white">{{ $groups->count() }}</div>
                    </div>
                </div>

                <div class="group relative overflow-hidden rounded-2xl border border-gray-200 bg-white p-6 shadow-sm transition-all hover:shadow-md dark:border-gray-700 dark:bg-gray-800">
                    <div class="absolute right-0 top-0 h-24 w-24 translate-x-8 -translate-y-8 rounded-full bg-gradient-to-br from-cyan-500 to-blue-500 opacity-10 blur-2xl"></div>
                    <div class="relative">
                        <div class="mb-3 flex items-center justify-between">
                            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-cyan-100 dark:bg-cyan-900/30">
                                <svg class="h-5 w-5 text-cyan-600 dark:text-cyan-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                </svg>
                            </div>
                        </div>
                        <div class="text-sm font-medium text-gray-500 dark:text-gray-400">Usuarios totales</div>
                        <div class="mt-1 text-3xl font-bold text-gray-900 dark:text-white">{{ $users->count() }}</div>
                    </div>
                </div>

                <div class="group relative overflow-hidden rounded-2xl border border-gray-200 bg-white p-6 shadow-sm transition-all hover:shadow-md dark:border-gray-700 dark:bg-gray-800">
                    <div class="absolute right-0 top-0 h-24 w-24 translate-x-8 -translate-y-8 rounded-full bg-gradient-to-br from-red-500 to-orange-500 opacity-10 blur-2xl"></div>
                    <div class="relative">
                        <div class="mb-3 flex items-center justify-between">
                            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-red-100 dark:bg-red-900/30">
                                <svg class="h-5 w-5 text-red-600 dark:text-red-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636" />
                                </svg>
                            </div>
                        </div>
                        <div class="text-sm font-medium text-gray-500 dark:text-gray-400">Extensiones bloqueadas</div>
                        <div class="mt-1 text-3xl font-bold text-gray-900 dark:text-white">{{ count($extensions) }}</div>
                    </div>
                </div>
            </div>

            {{-- Configuración Global --}}
            <section class="rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <div class="border-b border-gray-200 bg-gradient-to-r from-gray-50 to-gray-100 px-6 py-4 dark:border-gray-700 dark:from-gray-800 dark:to-gray-800/50">
                    <div class="flex items-center gap-3">
                        <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-gradient-to-br from-indigo-500 to-purple-500">
                            <svg class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Configuración Global</h3>
                    </div>
                </div>
                <div class="p-6">
                    <form method="POST" action="/admin/settings" class="space-y-2">
                        @csrf

                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Cuota global por defecto
                        </label>

                        <div class="grid grid-cols-1 sm:grid-cols-[1fr_auto] items-center gap-3">
                            <!-- Input + addon MB (sin absolute) -->
                            <div class="flex w-full">
                                <input
                                    name="default_quota_mb"
                                    type="number"
                                    value="{{ $defaultQuota }}"
                                    class="flex-1 min-w-0 rounded-l-lg border border-gray-300 px-3 py-2 text-sm
               shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20
               dark:border-gray-600 dark:bg-gray-900 dark:text-gray-100" />
                                <span
                                    class="inline-flex items-center rounded-r-lg border border-l-0 border-gray-300
               bg-gray-50 px-3 text-sm text-gray-600
               dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300">
                                    MB
                                </span>
                            </div>

                            <!-- Botón compacto y alineado -->
                            <button type="submit"
  class="inline-flex items-center justify-center gap-1.5 rounded-md
         bg-gradient-to-r from-indigo-300 via-indigo-400 to-purple-300
         px-3.5 py-1.5 text-xs font-semibold text-gray-900
         shadow-sm hover:shadow-md hover:-translate-y-0.5 active:translate-y-0
         transition-all focus:outline-none focus:ring-2 focus:ring-indigo-400 focus:ring-offset-1">
  <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
  </svg>
  Guardar
</button>

                        </div>
                    </form>


                </div>
            </section>

            {{-- Grupos --}}
            <section class="rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <div class="border-b border-gray-200 bg-gradient-to-r from-gray-50 to-gray-100 px-6 py-4 dark:border-gray-700 dark:from-gray-800 dark:to-gray-800/50">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-gradient-to-br from-cyan-500 to-blue-500">
                                <svg class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                                </svg>
                            </div>
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Gestión de Grupos</h3>
                        </div>
                        <form method="POST" action="/admin/groups" class="flex flex-wrap items-end gap-3">
                            @csrf
                            <div>
                                <label class="mb-1 block text-xs font-medium text-gray-600 dark:text-gray-400">Nombre del grupo</label>
                                <input name="name" placeholder="ej. Marketing"
                                    class="w-44 rounded-lg border-gray-300 text-sm shadow-sm transition-all focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-100" />
                            </div>
                            <div>
                                <label class="mb-1 block text-xs font-medium text-gray-600 dark:text-gray-400">Cuota (MB)</label>
                                <input name="storage_quota_mb" type="number" min="1" max="500" placeholder="50"
                                    class="w-28 rounded-lg border-gray-300 text-sm shadow-sm transition-all focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-100" />
                            </div>
                            <button
  class="inline-flex items-center justify-center gap-1.5 rounded-md
         bg-cyan-500 px-3 py-1.5 text-xs font-semibold text-black
         shadow-sm transition-all hover:bg-cyan-400 hover:shadow-md
         hover:-translate-y-0.5 active:translate-y-0
         focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:ring-offset-1">
  <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
  </svg>
  Crear grupo
</button>


                        </form>
                    </div>
                </div>

                <div class="overflow-x-auto p-6">
                    <table class="min-w-full">
                        <thead>
                            <tr class="border-b-2 border-gray-200 dark:border-gray-700">
                                <th class="pb-3 pr-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-600 dark:text-gray-400">ID</th>
                                <th class="pb-3 pr-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-600 dark:text-gray-400">Nombre</th>
                                <th class="pb-3 pr-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-600 dark:text-gray-400">Cuota (MB)</th>
                                <th class="pb-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-600 dark:text-gray-400">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                            @foreach($groups as $g)
                            <tr class="group hover:bg-gray-50 dark:hover:bg-gray-900/50">
                                <td class="py-4 pr-4">
                                    <span class="inline-flex h-7 w-7 items-center justify-center rounded-lg bg-gray-100 text-xs font-semibold text-gray-600 dark:bg-gray-700 dark:text-gray-300">
                                        {{ $g->id }}
                                    </span>
                                </td>
                                <td class="py-4 pr-4">
                                    <form method="POST" action="/admin/groups/{{ $g->id }}" class="flex items-center gap-2">
                                        @csrf
                                        <input name="name" value="{{ $g->name }}"
                                            class="w-56 rounded-lg border-gray-300 text-sm shadow-sm transition-all focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-100" />
                                </td>
                                <td class="py-4 pr-4">
                                    <div class="relative w-32">
                                        <input name="storage_quota_mb" type="number" min="1" max="500" value="{{ $g->storage_quota_mb }}"
                                            class="w-full rounded-lg border-gray-300 pr-10 text-sm shadow-sm transition-all focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-100" />
                                        <span class="absolute right-3 top-1/2 -translate-y-1/2 text-xs text-gray-400">MB</span>
                                    </div>
                                </td>
                                <td class="py-4">
                                    <div class="flex items-center gap-2">
                                        <button class="inline-flex items-center gap-1.5 rounded-lg border border-gray-300 bg-white px-3 py-1.5 text-sm font-medium text-gray-700 shadow-sm transition-all hover:bg-gray-50 hover:shadow dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200 dark:hover:bg-gray-700">
                                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                            </svg>
                                            Guardar
                                        </button>
                                        </form>
                                        <form method="POST" action="/admin/groups/{{ $g->id }}">
                                            @csrf @method('DELETE')
                                            <button onclick="return confirm('¿Eliminar grupo?')"
                                                class="inline-flex items-center gap-1.5 rounded-lg border border-red-200 bg-red-50 px-3 py-1.5 text-sm font-medium text-red-700 shadow-sm transition-all hover:bg-red-100 hover:shadow dark:border-red-800 dark:bg-red-900/20 dark:text-red-300 dark:hover:bg-red-900/40">
                                                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                                Eliminar
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>

            {{-- Asignación de usuarios a grupos --}}
            <section class="rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <div class="border-b border-gray-200 bg-gradient-to-r from-gray-50 to-gray-100 px-6 py-4 dark:border-gray-700 dark:from-gray-800 dark:to-gray-800/50">
                    <div class="flex items-center gap-3">
                        <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-gradient-to-br from-purple-500 to-pink-500">
                            <svg class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Asignar usuarios a grupos</h3>
                    </div>
                </div>
                <div class="grid gap-6 p-6 md:grid-cols-2">
                    @foreach($groups as $g)
                    <div class="rounded-xl border border-gray-200 bg-gradient-to-br from-white to-gray-50 p-5 shadow-sm dark:border-gray-700 dark:from-gray-800 dark:to-gray-800/50">
                        <div class="mb-4 flex items-center gap-3 border-b border-gray-200 pb-3 dark:border-gray-700">
                            <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-gradient-to-br from-indigo-500 to-purple-500 text-xs font-bold text-white">
                                {{ substr($g->name, 0, 2) }}
                            </div>
                            <div class="font-semibold text-gray-900 dark:text-gray-100">{{ $g->name }}</div>
                        </div>
                        <form method="POST" action="/admin/groups/{{ $g->id }}/attach-user" class="mb-4 flex items-end gap-3">
                            @csrf
                            <div class="flex-1">
                                <label class="mb-1.5 block text-xs font-medium text-gray-600 dark:text-gray-400">Agregar usuario</label>
                                <select name="user_id"
                                    class="w-full rounded-lg border-gray-300 text-sm shadow-sm transition-all focus:border-purple-500 focus:ring-2 focus:ring-purple-500/20 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-100">
                                    @foreach($users as $u)
                                    <option value="{{ $u->id }}">{{ $u->name }} — {{ $u->email }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <button class="inline-flex items-center gap-1.5 rounded-lg bg-purple-600 px-4 py-2 text-sm font-medium text-white shadow-sm transition-all hover:bg-purple-700 hover:shadow">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                </svg>
                                Agregar
                            </button>
                        </form>

                        <div>
                            <div class="mb-2 flex items-center gap-2 text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                </svg>
                                Miembros actuales
                            </div>
                            <ul class="space-y-2 max-h-60 overflow-y-auto">
                                @forelse(($members[$g->id] ?? []) as $m)
                                <li class="group flex items-center justify-between rounded-lg border border-gray-200 bg-white px-3 py-2.5 text-sm transition-all hover:shadow-sm dark:border-gray-700 dark:bg-gray-900/60">
                                    <div class="flex items-center gap-2.5">
                                        <div class="flex h-7 w-7 items-center justify-center rounded-full bg-gradient-to-br from-cyan-500 to-blue-500 text-xs font-semibold text-white">
                                            {{ substr($m->name, 0, 1) }}
                                        </div>
                                        <div>
                                            <div class="font-medium text-gray-800 dark:text-gray-200">{{ $m->name }}</div>
                                            <div class="text-xs text-gray-500 dark:text-gray-400">{{ $m->email }}</div>
                                        </div>
                                    </div>
                                    <form method="POST" action="/admin/groups/{{ $g->id }}/detach-user">
                                        @csrf
                                        <input type="hidden" name="user_id" value="{{ $m->id }}">
                                        <button class="inline-flex items-center gap-1 rounded-lg border border-red-200 bg-red-50 px-2.5 py-1 text-xs font-medium text-red-700 opacity-0 transition-all group-hover:opacity-100 hover:bg-red-100 dark:border-red-800 dark:bg-red-900/20 dark:text-red-300 dark:hover:bg-red-900/40">
                                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                            </svg>
                                            Quitar
                                        </button>
                                    </form>
                                </li>
                                @empty
                                <li class="flex items-center justify-center rounded-lg border-2 border-dashed border-gray-200 bg-gray-50 px-3 py-8 text-sm text-gray-500 dark:border-gray-700 dark:bg-gray-900/30 dark:text-gray-400">
                                    <div class="text-center">
                                        <svg class="mx-auto mb-2 h-8 w-8 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                        </svg>
                                        <p class="font-medium">Sin miembros</p>
                                        <p class="text-xs">Agrega usuarios a este grupo</p>
                                    </div>
                                </li>
                                @endforelse
                            </ul>
                        </div>
                    </div>
                    @endforeach
                </div>
            </section>

            {{-- Cuota por usuario --}}
            <section class="rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <div class="border-b border-gray-200 bg-gradient-to-r from-gray-50 to-gray-100 px-6 py-4 dark:border-gray-700 dark:from-gray-800 dark:to-gray-800/50">
                    <div class="flex items-center gap-3">
                        <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-gradient-to-br from-amber-500 to-orange-500">
                            <svg class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Cuota individual por usuario</h3>
                            <p class="text-xs text-gray-500 dark:text-gray-400">Configuración con prioridad más alta</p>
                        </div>
                    </div>
                </div>
                <div class="overflow-x-auto p-6">
                    <table class="min-w-full">
                        <thead>
                            <tr class="border-b-2 border-gray-200 dark:border-gray-700">
                                <th class="pb-3 pr-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-600 dark:text-gray-400">Usuario</th>
                                <th class="pb-3 pr-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-600 dark:text-gray-400">Email</th>
                                <th class="pb-3 pr-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-600 dark:text-gray-400">Rol</th>
                                <th class="pb-3 pr-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-600 dark:text-gray-400">Cuota (MB)</th>
                                <th class="pb-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-600 dark:text-gray-400">Acción</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                            @foreach($users as $u)
                            <tr class="group hover:bg-gray-50 dark:hover:bg-gray-900/50">
                                <form method="POST" action="/admin/users/{{ $u->id }}/quota" class="contents">
                                    @csrf
                                    <td class="py-4 pr-4">
                                        <div class="flex items-center gap-3">
                                            <div class="flex h-9 w-9 items-center justify-center rounded-full bg-gradient-to-br from-indigo-500 to-purple-500 text-sm font-semibold text-white">
                                                {{ substr($u->name, 0, 1) }}
                                            </div>
                                            <span class="font-medium text-gray-900 dark:text-gray-100">{{ $u->name }}</span>
                                        </div>
                                    </td>
                                    <td class="py-4 pr-4 text-sm text-gray-600 dark:text-gray-400">{{ $u->email }}</td>
                                    <td class="py-4 pr-4">
                                        <span class="inline-flex items-center rounded-full bg-indigo-100 px-2.5 py-0.5 text-xs font-medium text-indigo-800 dark:bg-indigo-900/30 dark:text-indigo-300">
                                            {{ $u->role }}
                                        </span>
                                    </td>
                                    <td class="py-4 pr-4">
                                        <div class="relative w-36">
                                            <input name="storage_quota_mb" type="number" min="1" max="500" value="{{ $u->storage_quota_mb }}"
                                                placeholder="hereda del grupo"
                                                class="w-full rounded-lg border-gray-300 pr-10 text-sm shadow-sm transition-all focus:border-amber-500 focus:ring-2 focus:ring-amber-500/20 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-100 dark:placeholder-gray-500" />
                                            <span class="absolute right-3 top-1/2 -translate-y-1/2 text-xs text-gray-400">MB</span>
                                        </div>
                                    </td>
                                    <td class="py-4">
                                        <button class="inline-flex items-center gap-1.5 rounded-lg border border-gray-300 bg-white px-3 py-1.5 text-sm font-medium text-gray-700 shadow-sm transition-all hover:bg-gray-50 hover:shadow dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200 dark:hover:bg-gray-700">
                                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                            </svg>
                                            Guardar
                                        </button>
                                    </td>
                                </form>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>

            {{-- Extensiones prohibidas --}}
            <section class="rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <div class="border-b border-gray-200 bg-gradient-to-r from-gray-50 to-gray-100 px-6 py-4 dark:border-gray-700 dark:from-gray-800 dark:to-gray-800/50">
                    <div class="flex items-center gap-3">
                        <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-gradient-to-br from-red-500 to-pink-500">
                            <svg class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Extensiones prohibidas</h3>
                            <p class="text-xs text-gray-500 dark:text-gray-400">Tipos de archivo bloqueados para todos los usuarios</p>
                        </div>
                    </div>
                </div>
                <div class="p-6">
                    <form method="POST" action="/admin/extensions" class="space-y-4">
                        @csrf
                        <div>
                            <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                                Lista de extensiones (separadas por comas, sin puntos)
                            </label>
                            <textarea name="extensions" rows="4"
                                placeholder="exe, bat, sh, cmd, msi, dll"
                                class="w-full rounded-xl border-gray-300 shadow-sm transition-all focus:border-red-500 focus:ring-2 focus:ring-red-500/20 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-100 dark:placeholder-gray-500">{{ implode(', ', $extensions) }}</textarea>
                            <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">
                                <svg class="mr-1 inline h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                Ejemplo: exe, bat, sh, cmd, msi, dll, dmg, app
                            </p>
                        </div>
                        <button class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-red-600 to-pink-600 px-6 py-2.5 text-sm font-semibold text-white shadow-lg shadow-red-500/30 transition-all hover:shadow-xl hover:shadow-red-500/40 hover:-translate-y-0.5">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                            </svg>
                            Actualizar lista de extensiones
                        </button>
                    </form>
                </div>
            </section>

        </div>
    </div>
</x-app-layout>
