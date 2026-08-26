<!DOCTYPE html>
<html lang="pt">

<?php components('head')?>

<body>

    <?php components('header')?>


    <?php
    /**
     * @var float $balance Saldo disponível (pode ser negativo).
     * @var float $sumIncomes Total de receitas em MT.
     * @var float $sumExpenses Total de despesas em MT.
     * @var array $chartData Estrutura com 'labels', 'incomes' e 'expenses' (12 meses).
     */
    ?>

    <!-- Conteúdo da página -->
    <div class="min-h-screen p-4 md:p-8">
        <div class="max-w-7xl mx-auto">

            <!-- Mensagem do sistema -->
            <?php if ($message = message()): ?>
                <?= $message ?>
            <?php endif; ?>

            <!-- Cabeçalho -->
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
                <div>
                    <h1 class="text-lg md:text-2xl font-bold text-gray-800">Dashboard Financeiro</h1>
                    <p class="text-xs md:text-sm text-gray-500 mt-0.5">Visão geral e resumo das suas finanças</p>
                </div>
                <div class="grid grid-cols-2 sm:flex sm:w-auto w-full gap-3">
                    <a href="<?=url('incomes/create')?>" class="inline-flex items-center justify-center gap-2 px-4 py-3 text-sm font-medium text-white bg-green-600 border border-transparent rounded-xl hover:bg-green-700 transition-colors shadow-sm">
                        <ion-icon name="add-circle-outline" class="text-[25px]"></ion-icon>
                        Receita
                    </a>
                    <a href="<?=url('expenses/create')?>" class="inline-flex items-center justify-center gap-2 px-4 py-3 text-sm font-medium text-white bg-red-500 border border-transparent rounded-xl hover:bg-red-600 transition-colors shadow-sm">
                        <ion-icon name="remove-circle-outline" class="text-[25px]"></ion-icon>
                        Despesa
                    </a>
                </div>
            </div>

            <!-- Cards de resumo -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 mb-8">
                <!-- Saldo -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 flex items-center gap-4">
                    <div class="w-12 h-12 rounded-full bg-green-100 flex items-center justify-center flex-shrink-0">
                        <ion-icon name="wallet-outline" class="text-2xl text-green-600"></ion-icon>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 font-medium">Saldo Disponivel</p>
                        <p class="text-2xl font-bold <?= $balance >= 0 ? 'text-green-600' : 'text-red-600' ?>">
                            MT <?= number_format($balance, 2, ',', '.') ?>
                        </p>
                    </div>
                </div>

                <!-- Receitas -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 flex items-center gap-4">
                    <div class="w-12 h-12 rounded-full bg-green-100 flex items-center justify-center flex-shrink-0">
                        <ion-icon name="arrow-up-circle-outline" class="text-2xl text-green-600"></ion-icon>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm text-gray-500 font-medium">Receitas</p>
                        <p class="text-2xl font-bold text-green-600">
                            MT <?= number_format($sumIncomes, 2, ',', '.') ?>
                        </p>
                    </div>
                    <a href="<?=url('incomes')?>" class="text-sm text-green-600 hover:text-green-800 font-medium flex items-center gap-1">
                        Ver <ion-icon name="arrow-forward-outline" class="text-base"></ion-icon>
                    </a>
                </div>

                <!-- Despesas -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 flex items-center gap-4">
                    <div class="w-12 h-12 rounded-full bg-red-100 flex items-center justify-center flex-shrink-0">
                        <ion-icon name="arrow-down-circle-outline" class="text-2xl text-red-500"></ion-icon>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm text-gray-500 font-medium">Despesas</p>
                        <p class="text-2xl font-bold text-red-500">
                            MT <?= number_format($sumExpenses, 2, ',', '.') ?>
                        </p>
                    </div>
                    <a href="<?=url('expenses')?>" class="text-sm text-red-500 hover:text-red-700 font-medium flex items-center gap-1">
                        Ver <ion-icon name="arrow-forward-outline" class="text-base"></ion-icon>
                    </a>
                </div>
            </div>

            <!-- Gráfico -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 md:p-6">
                <!-- Cabeçalho com Título e Botões de Navegação -->
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-lg font-semibold text-gray-700">Evolução Mensal</h2>

                    <!-- Controles visíveis apenas no mobile/telas menores -->
                    <div class="flex items-center gap-2 md:hidden">
                        <button id="btnScrollLeft" type="button" aria-label="Anterior"
                            class="p-2 rounded-lg border border-gray-200 text-gray-600 hover:bg-gray-50 active:bg-gray-100 disabled:opacity-30 disabled:cursor-not-allowed transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                            </svg>
                        </button>

                        <button id="btnScrollRight" type="button" aria-label="Próximo"
                            class="p-2 rounded-lg border border-gray-200 text-gray-600 hover:bg-gray-50 active:bg-gray-100 disabled:opacity-30 disabled:cursor-not-allowed transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Container do Gráfico (sem scrollbar visível) -->
                <div id="chartScrollContainer" class="w-full overflow-hidden scroll-smooth">
                    <div class="min-w-[650px] md:min-w-full h-72 md:h-80">
                        <canvas id="financeChart"></canvas>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Script do Chart.js via CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

    <!-- Script para inicializar o gráfico -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
    // [Seu código de inicialização do Chart.js continua aqui]

    const container = document.getElementById('chartScrollContainer');
    const btnLeft = document.getElementById('btnScrollLeft');
    const btnRight = document.getElementById('btnScrollRight');

    const manualScrollStep = 200; // Distância do clique no botão
    const autoScrollSpeed = 0.6;  // Velocidade do movimento (aumente ou diminua conforme necessário)

    let direction = 1;             // 1 = direita, -1 = esquerda
    let isPaused = false;
    let pauseTimeout = null;
    let animationFrameId = null;

    // Atualiza o estado visual das setas
    function updateButtonStates() {
        if (!container || !btnLeft || !btnRight) return;
        btnLeft.disabled = container.scrollLeft <= 0;
        const maxScroll = container.scrollWidth - container.clientWidth;
        btnRight.disabled = container.scrollLeft >= maxScroll - 1;
    }

    // Animação Contínua (Ping-Pong)
    function autoScroll() {
        if (!isPaused && container) {
            const maxScroll = container.scrollWidth - container.clientWidth;

            // Inverte a direção nas extremidades
            if (container.scrollLeft >= maxScroll - 1) {
                direction = -1;
            } else if (container.scrollLeft <= 0) {
                direction = 1;
            }

            container.scrollLeft += direction * autoScrollSpeed;
            updateButtonStates();
        }

        animationFrameId = requestAnimationFrame(autoScroll);
    }

    // Pausa a animação por 8 segundos após uma interação manual
    function pauseAutoScroll() {
        isPaused = true;
        if (pauseTimeout) clearTimeout(pauseTimeout);

        pauseTimeout = setTimeout(() => {
            isPaused = false;
        }, 8000); // 8000ms = 8 segundos
    }

    // Eventos dos Botões
    if (btnLeft && btnRight && container) {
        btnLeft.addEventListener('click', () => {
            pauseAutoScroll();
            container.scrollBy({ left: -manualScrollStep, behavior: 'smooth' });
            direction = -1; // Ajusta o sentido do auto-scroll para continuar para a esquerda
            setTimeout(updateButtonStates, 300);
        });

        btnRight.addEventListener('click', () => {
            pauseAutoScroll();
            container.scrollBy({ left: manualScrollStep, behavior: 'smooth' });
            direction = 1; // Ajusta o sentido do auto-scroll para continuar para a direita
            setTimeout(updateButtonStates, 300);
        });

        // Pausa temporária se o usuário arrastar/tocar manualmente na tela
        container.addEventListener('touchstart', pauseAutoScroll, { passive: true });
        container.addEventListener('wheel', pauseAutoScroll, { passive: true });

        // Inicia a animação e ajusta as setas
        updateButtonStates();
        animationFrameId = requestAnimationFrame(autoScroll);
    }
});
        document.addEventListener('DOMContentLoaded', function () {
            const ctx = document.getElementById('financeChart').getContext('2d');

            // Dados passados do PHP
            const labels = <?= json_encode($chartData['labels']) ?>;
            const incomesData = <?= json_encode($chartData['incomes']) ?>;
            const expensesData = <?= json_encode($chartData['expenses']) ?>;

            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [
                        {
                            label: 'Receitas',
                            data: incomesData,
                            backgroundColor: 'rgba(34, 197, 94, 0.6)',
                            borderColor: 'rgba(34, 197, 94, 1)',
                            borderWidth: 2,
                            borderRadius: 6,
                        },
                        {
                            label: 'Despesas',
                            data: expensesData,
                            backgroundColor: 'rgba(239, 68, 68, 0.6)',
                            borderColor: 'rgba(239, 68, 68, 1)',
                            borderWidth: 2,
                            borderRadius: 6,
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: true,
                            position: 'top',
                            labels: {
                                usePointStyle: true,
                                padding: 20,
                                font: {
                                    size: 12,
                                    weight: '500'
                                }
                            }
                        },
                        tooltip: {
                            callbacks: {
                                label: function (context) {
                                    return context.dataset.label + ': MT ' + context.parsed.y.toFixed(2).replace('.', ',');
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function (value) {
                                    return 'MT ' + value.toFixed(0).replace(/\B(?=(\d{3})+(?!\d))/g, '.');
                                }
                            }
                        }
                    }
                }
            });
        });
    </script>

    <!--
        AJAX FORM
        Necessário em páginas que possuem formulários.
        * Nao inclua este comentario na pagina final.
    -->
    <script src="<?=url('assets/js/ajax-form.js')?>"></script>

</body>
</html>
