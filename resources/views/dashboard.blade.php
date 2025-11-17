<x-app-layout>
    <x-slot name="header">
        <div class="max-w-6xl px-4 mx-auto">
            <h2 class="text-xl font-semibold dark:text-white">
                Meu ponto
            </h2>
            <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">
            Registre sua jornada de trabalho
        </p>
        </div>

        
    </x-slot>

    <div class="min-h-screen py-8 bg-slate-50 dark:bg-slate-900">
        <div class="flex flex-col max-w-6xl gap-6 px-4 mx-auto lg:flex-row">

            {{-- COLUNA ESQUERDA: HISTÓRICO E STATUS --}}
            <aside class="w-full space-y-6 lg:w-80">

                {{-- Histórico de hoje --}}
                <div
                    class="bg-white border shadow-sm rounded-xl dark:bg-slate-800 border-slate-200 dark:border-slate-700">
                    <div class="px-5 py-4 border-b border-slate-200 dark:border-slate-700">
                        <h2 class="text-sm font-bold text-slate-900 dark:text-white">
                            Registros de Hoje
                        </h2>
                    </div>

                    <div class="p-5">
                        <div class="space-y-3">
                            @forelse($registrosHoje ?? [] as $registro)
                                <div
                                    class="flex items-center justify-between p-3 rounded-lg bg-slate-50 dark:bg-slate-900/40">
                                    <div class="flex items-center gap-3">
                                        <span
                                            class="w-2 h-2 rounded-full 
                                            @if ($registro->tipo === 'ENTRADA') bg-emerald-500
                                            @elseif($registro->tipo === 'SAIDA') bg-rose-500
                                            @else bg-amber-500 @endif"></span>
                                        <div>
                                            <p class="text-sm font-semibold text-slate-900 dark:text-white">
                                                {{ $registro->hora ?? '08:04' }}
                                            </p>
                                            <p class="text-xs text-slate-500 dark:text-slate-400">
                                                {{ ucfirst(strtolower($registro->tipo)) }}
                                            </p>
                                        </div>
                                    </div>
                                    <button
                                        class="text-xs font-medium text-[#172B72] dark:text-blue-400 hover:underline">
                                        Editar
                                    </button>
                                </div>
                            @empty
                                <div class="py-8 text-center">
                                    <p class="text-sm text-slate-500 dark:text-slate-400">
                                        Nenhum registro hoje
                                    </p>
                                </div>
                            @endforelse
                        </div>

                        @if (count($registrosHoje ?? []) > 0)
                            <div class="mt-4">
                                <a class="text-xs font-semibold text-[#172B72] dark:text-blue-400 hover:underline">
                                    Ver histórico completo →
                                </a>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Ações rápidas --}}
                <div
                    class="bg-white border shadow-sm rounded-xl dark:bg-slate-800 border-slate-200 dark:border-slate-700">
                    <div class="px-5 py-4 border-b border-slate-200 dark:border-slate-700">
                        <h3 class="text-sm font-bold text-slate-900 dark:text-white">
                            Ações Rápidas
                        </h3>
                    </div>
                    <div class="p-5 space-y-2">
                        <button
                            class="flex items-center justify-between w-full px-4 py-3 text-left transition-colors rounded-lg bg-slate-50 dark:bg-slate-900/40 hover:bg-slate-100 dark:hover:bg-slate-700/60">
                            <span class="text-sm font-medium text-slate-700 dark:text-slate-300">Registro Manual</span>
                            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 5l7 7-7 7" />
                            </svg>
                        </button>

                        <button
                            class="flex items-center justify-between w-full px-4 py-3 text-left transition-colors rounded-lg bg-slate-50 dark:bg-slate-900/40 hover:bg-slate-100 dark:hover:bg-slate-700/60">
                            <span class="text-sm font-medium text-slate-700 dark:text-slate-300">Lançar
                                Ocorrência</span>
                            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 5l7 7-7 7" />
                            </svg>
                        </button>
                    </div>
                </div>

                {{-- Status do sistema --}}
                <div
                    class="bg-white border shadow-sm rounded-xl dark:bg-slate-800 border-slate-200 dark:border-slate-700">
                    <div class="px-5 py-4 border-b border-slate-200 dark:border-slate-700">
                        <h3 class="text-sm font-bold text-slate-900 dark:text-white">
                            Status do Sistema
                        </h3>
                    </div>
                    <div class="p-5 space-y-3 text-sm">
                        <div class="flex items-center gap-2">
                            <div class="w-2 h-2 rounded-full bg-emerald-500"></div>
                            <span class="text-slate-600 dark:text-slate-400">Você está online</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <span class="text-slate-600 dark:text-slate-400">Localização não encontrada</span>
                        </div>
                        <p
                            class="pt-3 mt-3 text-xs border-t text-slate-500 dark:text-slate-400 border-slate-200 dark:border-slate-700">
                            Versão 1.0.0
                        </p>
                    </div>
                </div>
            </aside>

            {{-- COLUNA CENTRAL: RELÓGIO E REGISTRO --}}
            <main class="flex-1">
                <div
                    class="bg-white border shadow-sm rounded-xl dark:bg-slate-800 border-slate-200 dark:border-slate-700">
                    <div class="p-8">
                        {{-- Saudação --}}
                        <div>
                            <p class="text-sm text-slate-500 dark:text-slate-400">
                                Boa tarde,
                            </p>
                            <h1 class="mt-1 text-3xl font-bold text-slate-900 dark:text-white">
                                {{ $usuarioNome ?? 'Marcelo Santos' }}
                            </h1>
                        </div>

                        {{-- Data de hoje --}}
                        <p class="mt-3 text-sm font-medium text-slate-600 dark:text-slate-400">
                            {{ $dataCompleta ?? 'Quarta-feira, 31 de maio de 2023' }}
                        </p>

                        {{-- Relógio grande --}}
                        <div
                            class="mt-8 flex flex-col items-center justify-center rounded-xl bg-gradient-to-br from-[#172B72] to-[#0f1d4d] px-8 py-10 text-white shadow-lg">
                            <p class="text-xs font-semibold tracking-widest uppercase text-white/70">
                                Horário Atual
                            </p>
                            <p class="mt-4 font-bold leading-none text-7xl">
                                {{ now()->format('H:i') }}
                            </p>
                            <p class="mt-4 text-sm text-white/80">
                                Último registro:
                                <span class="font-semibold text-white">
                                    {{ $ultimoTipo ?? 'entrada' }} {{ $ultimoHorario ?? 'às 08:01' }}
                                </span>
                            </p>
                        </div>

                        {{-- Formulário de registro --}}
                        <form method="POST" class="mt-8 space-y-6">
                            @csrf
                            {{-- Botões Entrada / Saída --}}
                            <div class="grid grid-cols-2 gap-4">
                                <button type="submit" name="tipo" value="ENTRADA"
                                    class="flex items-center justify-center gap-2 px-6 py-4 text-sm font-bold text-white transition-all rounded-lg shadow-md bg-emerald-500 hover:bg-emerald-600 hover:shadow-lg">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                                    </svg>
                                    ENTRADA
                                </button>

                                <button type="submit" name="tipo" value="SAIDA"
                                    class="flex items-center justify-center gap-2 px-6 py-4 text-sm font-bold text-white transition-all rounded-lg shadow-md bg-rose-500 hover:bg-rose-600 hover:shadow-lg">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                    </svg>
                                    SAÍDA
                                </button>
                            </div>
                            {{-- Observação --}}
                            <div>
                                <label for="observacao"
                                    class="block mb-2 text-sm font-semibold text-slate-700 dark:text-slate-300">
                                    Observação (opcional)
                                </label>
                                <textarea id="observacao" name="observacao" rows="3" maxlength="100"
                                    class="w-full rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900/40 px-4 py-3 text-sm text-slate-900 dark:text-white placeholder:text-slate-400 focus:border-[#172B72] focus:outline-none focus:ring-2 focus:ring-[#172B72]/20"
                                    placeholder="Ex.: Esqueci de registrar a entrada, horário real 08:02"></textarea>
                                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                                    Máximo 100 caracteres
                                </p>
                            </div>


                        </form>

                        {{-- Último registro resumido --}}
                        <div
                            class="px-5 py-4 mt-6 border rounded-lg bg-slate-50 dark:bg-slate-900/40 border-slate-200 dark:border-slate-700">
                            <p
                                class="text-xs font-semibold tracking-wide uppercase text-slate-500 dark:text-slate-400">
                                Último Registro
                            </p>
                            <p class="mt-1 text-sm font-medium text-slate-700 dark:text-slate-300">
                                {{ $ultimoResumo ?? '31/05/2023 às 17:34 — Saída' }}
                            </p>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
</x-app-layout>
