<?php
/**
 * @var string $currency Moeda atual do usuário (ex: 'mzn', 'usd', 'none'...)
 */
$currencyInfo = currency_info($currency ?? 'mzn');
$currencyCode = strtoupper($currency ?? 'mzn');
$currencyName = $currencyInfo['label'] ?? '—';
$currencyFlag = $currencyInfo['flag'] ?? '';
?>

<!-- Conteúdo da página -->
<div class="min-h-screen p-4 md:p-8 max-md:p-0">
    <div class="max-w-3xl mx-auto max-md:max-w-full">

        <!-- Mensagem do sistema -->
        <?php if ($message = message()): ?>
            <?= $message ?>
        <?php endif; ?>

        <!-- Cabeçalho -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8 max-md:mb-6 max-md:px-4 max-md:pt-4">
            <div>
                <h1 class="text-lg md:text-2xl font-bold text-gray-800 tracking-tight max-md:text-xl">Definições</h1>
                <p class="text-xs md:text-sm text-gray-500 mt-0.5 max-md:text-xs">Personalize as preferências da sua conta</p>
            </div>

            <a href="<?=url('dashboard')?>"
               class="group inline-flex items-center justify-center gap-2 px-5 py-3
                      text-sm font-semibold text-gray-700 bg-white
                      border border-gray-200 rounded-xl
                      shadow-sm hover:shadow-md hover:border-gray-300 hover:bg-gray-50
                      hover:-translate-y-0.5 active:translate-y-0
                      transition-all duration-300 max-md:w-full max-md:px-4 max-md:py-3">
                <i data-lucide="layout-grid" class="w-5 h-5 text-gray-500 group-hover:text-gray-700 transition-colors"></i>
                Dashboard
            </a>
        </div>

        <!-- Lista de definições organizadas em coluna -->
        <div class="space-y-3 max-md:space-y-0 max-md:px-4">

            <!-- Card: Selecionar Moeda -->
            <a href="<?=url('currency')?>"
               class="group relative overflow-hidden block bg-white rounded-2xl shadow-sm shadow-gray-200/50 border border-gray-100 p-5
                      hover:shadow-lg hover:shadow-emerald-500/10 hover:-translate-y-0.5
                      transition-all duration-300 max-md:rounded-none max-md:border-0 max-md:border-b max-md:border-gray-100 max-md:shadow-none max-md:p-4 max-md:hover:translate-y-0 max-md:hover:shadow-none">

                <!-- Barra lateral degradê
                <div class="absolute left-0 top-0 bottom-0 w-1 bg-gradient-to-b from-green-400 via-emerald-500 to-teal-600"></div>
                -->

                <div class="flex items-center justify-between pl-2 gap-3 max-md:pl-0 max-md:gap-3">
                    <div class="flex items-center gap-4 min-w-0 max-md:gap-3">
                        <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-green-400 via-emerald-500 to-teal-600
                                    flex items-center justify-center flex-shrink-0
                                    shadow-md shadow-emerald-500/30 group-hover:scale-110 transition-transform duration-300
                                    max-md:w-10 max-md:h-10 max-md:rounded-lg">
                            <i data-lucide="coins" class="w-6 h-6 text-white max-md:w-5 max-md:h-5"></i>
                        </div>
                        <div class="min-w-0">
                            <h3 class="font-bold text-gray-800 tracking-tight max-md:text-sm">Selecionar Moeda</h3>
                            <p class="text-xs text-gray-500 mt-0.5 truncate max-md:text-[11px]">Define a moeda usada em todos os seus registros</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-3 flex-shrink-0">
                        <span class="hidden sm:inline-flex items-center gap-1.5 text-xs font-semibold
                                     text-emerald-700 px-2.5 py-1 rounded-full">
                            <?= htmlspecialchars($currencyCode) ?> · <?= htmlspecialchars($currencyName) ?>
                        </span>
                        <i data-lucide="chevron-right" class="w-5 h-5 text-gray-300 group-hover:text-emerald-500 group-hover:translate-x-0.5 transition-all duration-300 max-md:w-4 max-md:h-4"></i>
                    </div>
                </div>

                <!-- Badge de moeda no mobile -->
                <div class="sm:hidden mt-3 pl-2 max-md:pl-0 max-md:mt-2 max-md:ml-[52px]">
                    <span class="inline-flex items-center gap-1.5 text-xs font-semibold
                                 text-emerald-700 px-2.5 py-1 rounded-full">
                        <?= htmlspecialchars($currencyCode) ?> · <?= htmlspecialchars($currencyName) ?>
                    </span>
                </div>
            </a>

            <!-- Card: Categorias -->
            <a href="<?=url('categories')?>"
               class="group relative overflow-hidden block bg-white rounded-2xl shadow-sm shadow-gray-200/50 border border-gray-100 p-5
                      hover:shadow-lg hover:shadow-emerald-500/10 hover:-translate-y-0.5
                      transition-all duration-300 max-md:rounded-none max-md:border-0 max-md:border-b max-md:border-gray-100 max-md:shadow-none max-md:p-4 max-md:hover:translate-y-0 max-md:hover:shadow-none">

                <!-- Barra lateral degradê
                <div class="absolute left-0 top-0 bottom-0 w-1 bg-gradient-to-b from-green-400 via-emerald-500 to-teal-600"></div>
                -->

                <div class="flex items-center justify-between pl-2 gap-3 max-md:pl-0 max-md:gap-3">
                    <div class="flex items-center gap-4 min-w-0 max-md:gap-3">
                        <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-green-400 via-emerald-500 to-teal-600
                                    flex items-center justify-center flex-shrink-0
                                    shadow-md shadow-emerald-500/30 group-hover:scale-110 transition-transform duration-300
                                    max-md:w-10 max-md:h-10 max-md:rounded-lg">
                            <i data-lucide="tags" class="w-6 h-6 text-white max-md:w-5 max-md:h-5"></i>
                        </div>
                        <div class="min-w-0">
                            <h3 class="font-bold text-gray-800 tracking-tight max-md:text-sm">Categorias</h3>
                            <p class="text-xs text-gray-500 mt-0.5 truncate max-md:text-[11px]">Organize suas receitas e despesas por categoria</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-3 flex-shrink-0">
                        <span class="hidden sm:inline-flex items-center gap-1.5 text-xs font-semibold
                                     text-emerald-700 px-2.5 py-1 rounded-full">
                            <?= htmlspecialchars($categories_count) ?> cadastradas
                        </span>
                        <i data-lucide="chevron-right" class="w-5 h-5 text-gray-300 group-hover:text-emerald-500 group-hover:translate-x-0.5 transition-all duration-300 max-md:w-4 max-md:h-4"></i>
                    </div>
                </div>

                <!-- Badge de categorias no mobile -->
                <div class="sm:hidden mt-3 pl-2 max-md:pl-0 max-md:mt-2 max-md:ml-[52px]">
                    <span class="inline-flex items-center gap-1.5 text-xs font-semibold
                                 text-emerald-700 px-2.5 py-1 rounded-full">
                        <?= htmlspecialchars($categories_count) ?> cadastradas
                    </span>
                </div>
            </a>

            <!-- Placeholder: futuras opções em coluna -->
            <div class="group relative overflow-hidden block bg-white rounded-2xl shadow-sm shadow-gray-200/50 border border-gray-100 p-5
                        opacity-60 cursor-not-allowed
                        max-md:rounded-none max-md:border-0 max-md:shadow-none max-md:p-4">
                <!-- <div class="absolute left-0 top-0 bottom-0 w-1 bg-gradient-to-b from-gray-200 via-gray-300 to-gray-400"></div> -->
                <div class="flex items-center justify-between pl-2 gap-3 max-md:pl-0 max-md:gap-3">
                    <div class="flex items-center gap-4 min-w-0 max-md:gap-3">
                        <div class="w-12 h-12 rounded-xl bg-gray-100 flex items-center justify-center flex-shrink-0
                                    max-md:w-10 max-md:h-10 max-md:rounded-lg">
                            <i data-lucide="plus-circle" class="w-6 h-6 text-gray-400 max-md:w-5 max-md:h-5"></i>
                        </div>
                        <div class="min-w-0">
                            <h3 class="font-bold text-gray-500 tracking-tight max-md:text-sm">Mais opções em breve</h3>
                            <p class="text-xs text-gray-400 mt-0.5 max-md:text-[11px]">Novas definições serão adicionadas</p>
                        </div>
                    </div>
                    <i data-lucide="lock" class="w-5 h-5 text-gray-300 flex-shrink-0 max-md:w-4 max-md:h-4"></i>
                </div>
            </div>

        </div>

        <!-- Rodapé sutil -->
        <p class="text-xs text-center text-gray-400 mt-8 flex items-center justify-center gap-1.5 max-md:mt-6 max-md:px-4 max-md:pb-6 max-md:text-[11px]">
            <i data-lucide="info" class="w-4 h-4 max-md:w-3.5 max-md:h-3.5"></i>
            Mais opções de definições serão adicionadas em breve
        </p>

    </div>
</div>
