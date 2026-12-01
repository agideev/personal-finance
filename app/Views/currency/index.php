<?php
/**
 * @var string $currency Moeda atual do usuário (ex: 'none', 'mzn', 'usd'...)
 */
?>

<!-- Conteúdo da página -->
<div class="min-h-screen p-4 md:p-8 max-md:p-0">
    <div class="max-w-4xl mx-auto max-md:max-w-full">

        <!-- Mensagem do sistema -->
        <?php if ($message = message()): ?>
            <?= $message ?>
        <?php endif; ?>

        <!-- Cabeçalho -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6 max-md:mb-4 max-md:px-4 max-md:pt-4">
            <div class="flex items-center gap-3">
                <div>
                    <h1 class="text-lg md:text-2xl font-bold text-gray-800 tracking-tight max-md:text-xl">Selecionar Moeda</h1>
                    <p class="text-xs md:text-sm text-gray-500 mt-0.5 max-md:text-xs">Escolha a moeda padrão para seus registros financeiros</p>
                </div>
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

        <!-- Formulário -->
        <form method="POST" action="<?=url('currency')?>" id="currency-form" class="max-md:px-4">
            <?= csrf() ?>

            <?php
            $currencies = currencies();
            $current    = strtolower($currency ?? 'none');
            ?>

            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4 max-md:gap-2.5">
                <?php foreach ($currencies as $code => $info): ?>
                    <?php $isActive = ($current === $code); ?>
                    <label class="relative cursor-pointer group">
                        <input type="radio" name="currency" value="<?= $code ?>"
                               class="peer sr-only" <?= $isActive ? 'checked' : '' ?>>

                        <!-- Card base -->
                        <div class="relative overflow-hidden rounded-2xl border-2 p-4 transition-all duration-300
                                    max-md:rounded-xl max-md:p-3
                                    <?= $isActive
                                        ? 'border-emerald-500 bg-gradient-to-br from-green-400 via-emerald-500 to-teal-600 text-white shadow-lg shadow-emerald-500/30'
                                        : 'border-gray-200 bg-white text-gray-800 shadow-sm hover:shadow-md hover:-translate-y-0.5' ?>
                                    peer-checked:border-emerald-500
                                    peer-checked:bg-white
                                    peer-checked:text-gray-800
                                    peer-checked:shadow-lg peer-checked:shadow-emerald-500/20
                                    peer-checked:-translate-y-0.5">

                            <!-- Barra de destaque (visível apenas no selecionado pendente) -->
                            <div class="absolute left-0 top-0 bottom-0 w-1 bg-gradient-to-b from-green-400 via-emerald-500 to-teal-600
                                        opacity-0 peer-checked:opacity-100 transition-opacity duration-300"></div>

                            <!-- Check icon (canto superior direito) -->
                            <div class="absolute top-3 right-3 w-6 h-6 rounded-full
                                        bg-gradient-to-br from-green-400 via-emerald-500 to-teal-600
                                        flex items-center justify-center
                                        opacity-0 scale-50 peer-checked:opacity-100 peer-checked:scale-100
                                        transition-all duration-300 max-md:top-2 max-md:right-2 max-md:w-5 max-md:h-5">
                                <i data-lucide="check" class="w-4 h-4 text-white max-md:w-3 max-md:h-3"></i>
                            </div>

                            <div class="flex flex-col items-start gap-2 pl-1 max-md:gap-1.5 max-md:pl-0">
                                <span class="text-3xl leading-none max-md:text-2xl"><?= $info['flag'] ?></span>
                                <div>
                                    <p class="font-bold text-sm tracking-tight max-md:text-xs <?= $isActive ? 'text-white' : 'text-gray-800' ?>">
                                        <?= $info['label'] ?>
                                    </p>
                                    <p class="text-xs max-md:text-[10px] <?= $isActive ? 'text-white/80' : 'text-gray-400' ?>">
                                        <?= $info['country'] ?>
                                    </p>
                                </div>

                                <!-- Símbolo da moeda em destaque + código -->
                                <div class="mt-1 flex items-center gap-1.5 max-md:mt-0.5 max-md:gap-1">
                                    <span class="inline-flex items-center justify-center min-w-[2rem] h-7 px-2
                                                 text-sm font-extrabold rounded-lg
                                                 max-md:min-w-[1.5rem] max-md:h-6 max-md:px-1.5 max-md:text-xs
                                                 <?= $isActive ? 'text-white' : 'text-emerald-700' ?>">
                                        <?= $info['symbol'] ?>
                                    </span>
                                    <span class="inline-flex items-center gap-1 text-xs font-semibold
                                                 px-2 py-0.5 rounded-full ring-1
                                                 max-md:text-[10px] max-md:px-1.5
                                                 <?= $isActive
                                                     ? 'text-white bg-white/20 ring-white/30'
                                                     : 'text-emerald-700 bg-emerald-50 ring-emerald-200/60' ?>">
                                        <?= strtoupper($code) ?>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </label>
                <?php endforeach; ?>
            </div>

            <!-- Botão confirmar -->
            <div class="mt-8 flex flex-col sm:flex-row items-center justify-between gap-4
                        bg-white rounded-2xl border border-gray-100 shadow-md shadow-gray-200/50 p-4
                        max-md:mt-4 max-md:rounded-xl max-md:p-3 max-md:gap-3 max-md:sticky max-md:bottom-0 max-md:z-10">
                <p class="text-xs text-gray-500 flex items-center gap-2 max-md:text-[11px] max-md:order-2">
                    <i data-lucide="info" class="w-4 h-4 text-emerald-500 max-md:w-3.5 max-md:h-3.5"></i>
                    A moeda será usada em todos os seus registros.
                </p>

                <button type="submit" id="currency-submit"
                        class="group relative inline-flex items-center justify-center gap-2 px-6 py-3
                               text-sm font-semibold text-white rounded-xl
                               bg-gradient-to-br from-green-400 via-emerald-500 to-teal-600
                               shadow-lg shadow-emerald-500/30
                               hover:shadow-xl hover:shadow-emerald-500/40
                               hover:-translate-y-0.5 active:translate-y-0
                               transition-all duration-300 w-full sm:w-auto
                               max-md:py-3.5 max-md:text-sm max-md:order-1
                               disabled:opacity-80 disabled:cursor-not-allowed disabled:hover:translate-y-0 disabled:hover:shadow-lg">
                    <span id="currency-submit-icon" class="flex items-center justify-center w-5 h-5">
                        <i data-lucide="check" class="w-5 h-5 group-hover:scale-110 transition-transform"></i>
                    </span>

                    <!-- Loader: anel com gradiente cônico (moderno) -->
                    <span id="currency-submit-spinner"
                          class="hidden relative w-5 h-5 rounded-full
                                 bg-[conic-gradient(from_0deg,transparent_0_120deg,#ffffff_120deg_360deg)]
                                 animate-spin"
                          style="mask: radial-gradient(farthest-side, transparent calc(100% - 2px), #000 calc(100% - 2px));">
                    </span>

                    <span id="currency-submit-label">Confirmar moeda</span>
                </button>
            </div>
        </form>

    </div>
</div>


<script>
    document.addEventListener('DOMContentLoaded', function () {
        const form    = document.getElementById('currency-form');
        const button  = document.getElementById('currency-submit');
        const icon    = document.getElementById('currency-submit-icon');
        const spinner = document.getElementById('currency-submit-spinner');
        const label   = document.getElementById('currency-submit-label');
        if (!form || !button) return;

        form.addEventListener('submit', function () {
            if (button.disabled) return;
            button.disabled = true;

            icon.classList.add('hidden');
            spinner.classList.remove('hidden');
            label.textContent = 'Salvando...';
        });
    });
</script>
