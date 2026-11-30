<!-- Header premium e responsivo -->
<header class="fixed top-0 left-0 w-full z-50 transition-all duration-300
               bg-white/80 border-b border-gray-200/60
               shadow-[0_4px_24px_-8px_rgba(0,0,0,0.08)]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16 md:h-20">
            <!-- Logo -->
            <div class="flex-shrink-0">
                <a href="<?= url('/') ?>" class="flex items-center hover:opacity-90 transition-opacity group">
                    <img src="<?= url('assets/img/personalfinance_logo.png') ?>" alt="FinControl Logo"
                         class="h-[50px] md:h-[60px] w-auto object-contain group-hover:scale-105 transition-transform duration-300">
                </a>
            </div>

            <!-- Navegação Desktop -->
            <nav class="hidden md:flex items-center gap-1 lg:gap-1.5 absolute left-1/2 transform -translate-x-1/2
                        bg-gray-50/80 p-1.5 rounded-2xl border border-gray-200/60
                        shadow-inner shadow-gray-200/40">
                <?php
                $currentUri = $_SERVER['REQUEST_URI'] ?? '';
                $isActive = function ($route) use ($currentUri) {
                    return strpos($currentUri, $route) !== false;
                };
                ?>

                <a href="<?= url('dashboard') ?>"
                   class="group px-4 py-2 rounded-xl text-sm font-semibold transition-all duration-200 flex items-center gap-2
                          <?= $isActive('dashboard')
                              ? 'text-white bg-gradient-to-br from-green-500 via-emerald-500 to-teal-600 shadow-md shadow-emerald-500/30'
                              : 'text-gray-600 hover:text-emerald-700 hover:bg-white/80' ?>">
                    <i data-lucide="layout-grid" class="w-[18px] h-[18px]"></i>
                    Dashboard
                </a>

                <a href="<?= url('incomes') ?>"
                   class="group px-4 py-2 rounded-xl text-sm font-semibold transition-all duration-200 flex items-center gap-2
                          <?= $isActive('incomes')
                              ? 'text-white bg-gradient-to-br from-green-500 via-emerald-500 to-teal-600 shadow-md shadow-emerald-500/30'
                              : 'text-gray-600 hover:text-emerald-700 hover:bg-white/80' ?>">
                    <i data-lucide="arrow-up" class="w-[18px] h-[18px]"></i>
                    Receitas
                </a>

                <a href="<?= url('expenses') ?>"
                   class="group px-4 py-2 rounded-xl text-sm font-semibold transition-all duration-200 flex items-center gap-2
                          <?= $isActive('expenses')
                              ? 'text-white bg-gradient-to-br from-red-500 via-rose-500 to-red-600 shadow-md shadow-rose-500/30'
                              : 'text-gray-600 hover:text-rose-700 hover:bg-white/80' ?>">
                    <i data-lucide="arrow-down" class="w-[18px] h-[18px]"></i>
                    Despesas
                </a>

                <!-- <a href="<?= url('categories') ?>"
                   class="group px-4 py-2 rounded-xl text-sm font-semibold transition-all duration-200 flex items-center gap-2
                          <?= $isActive('categories')
                              ? 'text-white bg-gradient-to-br from-purple-500 via-violet-500 to-indigo-600 shadow-md shadow-purple-500/30'
                              : 'text-gray-600 hover:text-purple-700 hover:bg-white/80' ?>">
                    <i data-lucide="tags" class="w-[18px] h-[18px]"></i>
                    Categorias
                </a> -->
            </nav>

            <!-- Área de autenticação / Perfil -->
            <div class="flex items-center gap-2.5">
                <?php
                $isLogged = (class_exists('Auth') && method_exists('Auth', 'check')) ? Auth::check() : false;
                if ($isLogged): ?>
                    <a href="<?= url('profile') ?>"
                       class="group relative overflow-hidden inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-semibold
                              text-gray-700 bg-gradient-to-br from-gray-50 to-white
                              border border-gray-200/80 hover:border-emerald-300
                              shadow-sm hover:shadow-md hover:shadow-emerald-500/10
                              hover:-translate-y-0.5 active:translate-y-0
                              transition-all duration-300">
                        <span class="w-7 h-7 rounded-lg bg-gradient-to-br from-green-400 via-emerald-500 to-teal-600
                                     flex items-center justify-center shadow-sm shadow-emerald-500/30
                                     group-hover:scale-110 transition-transform duration-300">
                            <i data-lucide="user" class="w-4 h-4 text-white"></i>
                        </span>
                        <span>Perfil</span>
                    </a>
                <?php else: ?>
                    <a href="<?= url('login') ?>"
                       class="hidden sm:inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-semibold
                              text-gray-600 hover:text-emerald-700 hover:bg-emerald-50
                              border border-transparent hover:border-emerald-200
                              transition-all duration-200">
                        <i data-lucide="log-in" class="w-[18px] h-[18px]"></i>
                        Entrar
                    </a>
                    <a href="<?= url('register') ?>"
                       class="relative overflow-hidden group hidden sm:inline-flex items-center gap-2 px-5 py-2 rounded-xl
                              text-sm font-semibold text-white
                              bg-gradient-to-br from-green-400 via-emerald-500 to-teal-600
                              shadow-lg shadow-emerald-500/30
                              hover:shadow-xl hover:shadow-emerald-500/40
                              hover:-translate-y-0.5 active:translate-y-0
                              transition-all duration-300">
                        <div class="absolute -top-6 -right-6 w-12 h-12 rounded-full bg-white/20 pointer-events-none"></div>
                        <i data-lucide="user-plus" class="w-[18px] h-[18px] relative z-10"></i>
                        <span class="relative z-10">Cadastrar</span>
                    </a>
                <?php endif; ?>

                <!-- Botão Menu Mobile -->
                <button id="mobile-menu-button"
                        class="md:hidden p-2 rounded-xl text-gray-600 bg-gray-50 border border-gray-200/80
                               hover:text-emerald-600 hover:bg-emerald-50 hover:border-emerald-200
                               active:scale-95 transition-all duration-200 focus:outline-none"
                        aria-label="Menu">
                    <i data-lucide="menu" class="w-5 h-5"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- Menu Mobile (dropdown premium) -->
    <div id="mobile-menu"
         class="md:hidden bg-white/95 border-t border-gray-200/60
                shadow-xl overflow-hidden transition-all duration-300 max-h-0 opacity-0">
        <div class="px-4 py-3 space-y-1">
            <a href="<?= url('dashboard') ?>"
               class="group flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200
                      <?= $isActive('dashboard')
                          ? 'text-white bg-gradient-to-br from-green-500 via-emerald-500 to-teal-600 shadow-md shadow-emerald-500/20'
                          : 'text-gray-700 hover:text-emerald-700 hover:bg-emerald-50' ?>">
                <span class="w-8 h-8 rounded-lg flex items-center justify-center
                             <?= $isActive('dashboard') ? 'bg-white/20' : 'bg-emerald-50 text-emerald-600 group-hover:bg-emerald-100' ?>">
                    <i data-lucide="layout-grid" class="w-4 h-4"></i>
                </span>
                <span class="font-semibold text-sm">Dashboard</span>
            </a>
            <a href="<?= url('incomes') ?>"
               class="group flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200
                      <?= $isActive('incomes')
                          ? 'text-white bg-gradient-to-br from-green-500 via-emerald-500 to-teal-600 shadow-md shadow-emerald-500/20'
                          : 'text-gray-700 hover:text-emerald-700 hover:bg-emerald-50' ?>">
                <span class="w-8 h-8 rounded-lg flex items-center justify-center
                             <?= $isActive('incomes') ? 'bg-white/20' : 'bg-emerald-50 text-emerald-600 group-hover:bg-emerald-100' ?>">
                    <i data-lucide="arrow-up" class="w-4 h-4"></i>
                </span>
                <span class="font-semibold text-sm">Receitas</span>
            </a>
            <a href="<?= url('expenses') ?>"
               class="group flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200
                      <?= $isActive('expenses')
                          ? 'text-white bg-gradient-to-br from-red-500 via-rose-500 to-red-600 shadow-md shadow-rose-500/20'
                          : 'text-gray-700 hover:text-rose-700 hover:bg-rose-50' ?>">
                <span class="w-8 h-8 rounded-lg flex items-center justify-center
                             <?= $isActive('expenses') ? 'bg-white/20' : 'bg-rose-50 text-rose-600 group-hover:bg-rose-100' ?>">
                    <i data-lucide="arrow-down" class="w-4 h-4"></i>
                </span>
                <span class="font-semibold text-sm">Despesas</span>
            </a>
            <a href="<?= url('categories') ?>"
               class="group flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200
                      <?= $isActive('categories')
                          ? 'text-white bg-gradient-to-br from-purple-500 via-violet-500 to-indigo-600 shadow-md shadow-purple-500/20'
                          : 'text-gray-700 hover:text-purple-700 hover:bg-purple-50' ?>">
                <span class="w-8 h-8 rounded-lg flex items-center justify-center
                             <?= $isActive('categories') ? 'bg-white/20' : 'bg-purple-50 text-purple-600 group-hover:bg-purple-100' ?>">
                    <i data-lucide="tags" class="w-4 h-4"></i>
                </span>
                <span class="font-semibold text-sm">Categorias</span>
            </a>

            <hr class="border-gray-200/70 my-2">

            <?php if ($isLogged): ?>
                <a href="<?= url('profile') ?>"
                   class="group flex items-center gap-3 px-4 py-3 rounded-xl text-gray-700
                          hover:text-emerald-700 hover:bg-emerald-50/80 transition-all duration-200">
                    <span class="w-8 h-8 rounded-lg flex items-center justify-center bg-emerald-50 text-emerald-600
                                 group-hover:bg-emerald-100 transition-colors duration-200">
                        <i data-lucide="user" class="w-4 h-4"></i>
                    </span>
                    <span class="font-semibold text-sm">Perfil</span>
                </a>
            <?php else: ?>
                <a href="<?= url('login') ?>"
                   class="group flex items-center gap-3 px-4 py-3 rounded-xl text-gray-700
                          hover:text-emerald-700 hover:bg-emerald-50/80 transition-all duration-200">
                    <span class="w-8 h-8 rounded-lg flex items-center justify-center bg-gray-100 text-gray-600
                                 group-hover:bg-emerald-100 group-hover:text-emerald-600 transition-all duration-200">
                        <i data-lucide="log-in" class="w-4 h-4"></i>
                    </span>
                    <span class="font-semibold text-sm">Entrar</span>
                </a>
                <a href="<?= url('register') ?>"
                   class="group flex items-center gap-3 px-4 py-3 rounded-xl text-gray-700
                          hover:text-emerald-700 hover:bg-emerald-50/80 transition-all duration-200">
                    <span class="w-8 h-8 rounded-lg flex items-center justify-center bg-gray-100 text-gray-600
                                 group-hover:bg-emerald-100 group-hover:text-emerald-600 transition-all duration-200">
                        <i data-lucide="user-plus" class="w-4 h-4"></i>
                    </span>
                    <span class="font-semibold text-sm">Cadastrar</span>
                </a>
            <?php endif; ?>
        </div>
    </div>
</header>

<!-- Compensação do espaço do header fixo -->
<div class="h-16 md:h-20"></div>

<!-- Script para controle do menu mobile -->
<script>
    (function() {
        var button = document.getElementById('mobile-menu-button');
        var menu = document.getElementById('mobile-menu');
        var isOpen = false;

        if (button && menu) {
            button.addEventListener('click', function() {
                isOpen = !isOpen;
                if (isOpen) {
                    menu.classList.remove('max-h-0', 'opacity-0');
                    menu.classList.add('max-h-[500px]', 'opacity-100');
                    button.innerHTML = '<i data-lucide="x" class="w-5 h-5"></i>';
                } else {
                    menu.classList.remove('max-h-[500px]', 'opacity-100');
                    menu.classList.add('max-h-0', 'opacity-0');
                    button.innerHTML = '<i data-lucide="menu" class="w-5 h-5"></i>';
                }
                if (window.lucide) lucide.createIcons();
            });

            menu.querySelectorAll('a').forEach(function(link) {
                link.addEventListener('click', function() {
                    if (isOpen) {
                        isOpen = false;
                        menu.classList.remove('max-h-[500px]', 'opacity-100');
                        menu.classList.add('max-h-0', 'opacity-0');
                        button.innerHTML = '<i data-lucide="menu" class="w-5 h-5"></i>';
                        if (window.lucide) lucide.createIcons();
                    }
                });
            });
        }
    })();
</script>
