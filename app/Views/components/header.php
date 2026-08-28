<!-- Header moderno e responsivo -->
<header class="fixed top-0 left-0 w-full bg-white/95 backdrop-blur-md border-b border-gray-200/80 shadow-sm z-50 transition-all duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16 md:h-20">
            <!-- Logo -->
            <div class="flex-shrink-0">
                <a href="<?= url('/') ?>" class="flex items-center hover:opacity-90 transition-opacity">
                    <img src="<?= url('assets/img/personalfinance_logo.png') ?>" alt="FinControl Logo" class="h-[50px] md:h-[60px] w-auto object-contain">
                </a>
            </div>

            <!-- Navegação Desktop -->
            <nav class="hidden md:flex items-center gap-1 lg:gap-2 absolute left-1/2 transform -translate-x-1/2">
                <?php
                $currentUri = $_SERVER['REQUEST_URI'] ?? '';

                $isActive = function ($route) use ($currentUri) {
                    return strpos($currentUri, $route) !== false;
                };
                ?>

                <a href="<?= url('dashboard') ?>"
                   class="px-4 py-2 rounded-xl text-sm font-medium transition-all duration-200 flex items-center gap-2 <?= $isActive('dashboard') ? 'text-green-700 bg-green-50/70' : 'text-gray-600 hover:text-green-600 hover:bg-green-50' ?>">
                    <ion-icon name="grid-outline" class="text-lg"></ion-icon>
                    Dashboard
                </a>

                <a href="<?= url('incomes') ?>"
                   class="px-4 py-2 rounded-xl text-sm font-medium transition-all duration-200 flex items-center gap-2 <?= $isActive('incomes') ? 'text-green-700 bg-green-50/70' : 'text-gray-600 hover:text-green-600 hover:bg-green-50' ?>">
                    <ion-icon name="arrow-up-outline" class="text-lg"></ion-icon>
                    Receitas
                </a>

                <a href="<?= url('expenses') ?>"
                   class="px-4 py-2 rounded-xl text-sm font-medium transition-all duration-200 flex items-center gap-2 <?= $isActive('expenses') ? 'text-red-700 bg-red-50/70' : 'text-gray-600 hover:text-red-600 hover:bg-red-50' ?>">
                    <ion-icon name="arrow-down-outline" class="text-lg"></ion-icon>
                    Despesas
                </a>

                <a href="<?= url('categories') ?>"
                   class="px-4 py-2 rounded-xl text-sm font-medium transition-all duration-200 flex items-center gap-2 <?= $isActive('categories') ? 'text-green-700 bg-green-50/70' : 'text-gray-600 hover:text-green-600 hover:bg-green-50' ?>">
                    <ion-icon name="pricetags-outline" class="text-lg"></ion-icon>
                    Categorias
                </a>
            </nav>

            <!-- Área de autenticação / Perfil -->
            <div class="flex items-center gap-3">
                <?php
                $isLogged = (class_exists('Auth') && method_exists('Auth', 'check')) ? Auth::check() : false;
                if ($isLogged): ?>
                    <a href="<?= url('profile') ?>" class="flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-medium text-gray-700 hover:text-green-600 hover:bg-green-50 transition-all duration-200 border border-transparent hover:border-green-200">
                        <ion-icon name="person-circle-outline" class="text-xl text-green-600"></ion-icon>
                        <span class="">Perfil</span>
                    </a>
                <?php else: ?>
                    <a href="<?= url('login') ?>" class="hidden sm:inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-medium text-gray-600 hover:text-green-600 hover:bg-green-50 transition-all duration-200">
                        <ion-icon name="log-in-outline" class="text-lg"></ion-icon>
                        Entrar
                    </a>
                    <a href="<?= url('register') ?>" class="hidden sm:inline-flex items-center gap-2 px-5 py-2 rounded-xl text-sm font-medium text-white bg-green-600 hover:bg-green-700 transition-all duration-200 shadow-sm hover:shadow">
                        <ion-icon name="person-add-outline" class="text-lg"></ion-icon>
                        Cadastrar
                    </a>
                <?php endif; ?>

                <!-- Botão Menu Mobile -->
                <button id="mobile-menu-button" class="md:hidden p-2 rounded-lg text-gray-500 hover:text-green-600 hover:bg-green-50 transition-colors focus:outline-none pb-0" aria-label="Menu">
                    <ion-icon name="menu-outline" class="text-2xl"></ion-icon>
                </button>
            </div>
        </div>
    </div>

    <!-- Menu Mobile (dropdown) -->
    <div id="mobile-menu" class="md:hidden bg-white/95 backdrop-blur-md border-b border-gray-200/80 shadow-lg overflow-hidden transition-all duration-300 max-h-0 opacity-0">
        <div class="px-4 py-3 space-y-1">
            <a href="<?= url('dashboard') ?>" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-700 hover:text-green-600 hover:bg-green-50 transition-all duration-200 <?= $isActive('dashboard') ? 'text-green-700 bg-green-50/70' : '' ?>">
                <ion-icon name="grid-outline" class="text-xl"></ion-icon>
                Dashboard
            </a>
            <a href="<?= url('incomes') ?>" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-700 hover:text-green-600 hover:bg-green-50 transition-all duration-200 <?= $isActive('incomes') ? 'text-green-700 bg-green-50/70' : '' ?>">
                <ion-icon name="arrow-up-outline" class="text-xl"></ion-icon>
                Receitas
            </a>
            <a href="<?= url('expenses') ?>" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-700 hover:text-red-600 hover:bg-red-50 transition-all duration-200 <?= $isActive('expenses') ? 'text-red-700 bg-red-50/70' : '' ?>">
                <ion-icon name="arrow-down-outline" class="text-xl"></ion-icon>
                Despesas
            </a>
            <a href="<?= url('categories') ?>" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-700 hover:text-green-600 hover:bg-green-50 transition-all duration-200 <?= $isActive('categories') ? 'text-green-700 bg-green-50/70' : '' ?>">
                <ion-icon name="pricetags-outline" class="text-xl"></ion-icon>
                Categorias
            </a>

            <hr class="border-gray-200/70 my-2">
            <?php if ($isLogged): ?>
                <a href="<?= url('profile') ?>"
                   class="group flex items-center gap-3 px-4 py-3 rounded-xl text-gray-700 hover:text-green-700 hover:bg-green-50/80 transition-all duration-200">
                    <span class="flex items-center justify-center w-9 h-9 rounded-lg bg-green-50 text-green-600 group-hover:bg-green-100 transition-colors duration-200">
                        <ion-icon name="person-outline" class="text-xl"></ion-icon>
                    </span>
                    <span class="font-medium">Perfil</span>
                </a>

            <?php else: ?>

                <a href="<?= url('login') ?>"
                   class="group flex items-center gap-3 px-4 py-3 rounded-xl text-gray-700 hover:text-green-700 hover:bg-green-50/80 transition-all duration-200">
                    <span class="flex items-center justify-center w-9 h-9 rounded-lg bg-gray-100 text-gray-600 group-hover:bg-green-100 group-hover:text-green-600 transition-all duration-200">
                        <ion-icon name="log-in-outline" class="text-xl"></ion-icon>
                    </span>
                    <span class="font-medium">Entrar</span>
                </a>

                <a href="<?= url('register') ?>"
                   class="group flex items-center gap-3 px-4 py-3 rounded-xl text-gray-700 hover:text-green-700 hover:bg-green-50/80 transition-all duration-200">
                    <span class="flex items-center justify-center w-9 h-9 rounded-lg bg-gray-100 text-gray-600 group-hover:bg-green-100 group-hover:text-green-600 transition-all duration-200">
                        <ion-icon name="person-add-outline" class="text-xl"></ion-icon>
                    </span>
                    <span class="font-medium">Cadastrar</span>
                </a>

            <?php endif; ?>
        </div>
    </div>
</header>


<!-- Compensação do espaço do header fixo -->
<div class="h-16 md:h-20"></div>
<!-- <div id="top-loader"></div> -->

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
                    menu.classList.add('max-h-[400px]', 'opacity-100');
                    button.innerHTML = '<ion-icon name="close-outline" class="text-2xl"></ion-icon>';
                } else {
                    menu.classList.remove('max-h-[400px]', 'opacity-100');
                    menu.classList.add('max-h-0', 'opacity-0');
                    button.innerHTML = '<ion-icon name="menu-outline" class="text-2xl"></ion-icon>';
                }
            });

            // Fechar menu ao clicar em um link
            menu.querySelectorAll('a').forEach(function(link) {
                link.addEventListener('click', function() {
                    if (isOpen) {
                        isOpen = false;
                        menu.classList.remove('max-h-[400px]', 'opacity-100');
                        menu.classList.add('max-h-0', 'opacity-0');
                        button.innerHTML = '<ion-icon name="menu-outline" class="text-2xl"></ion-icon>';
                    }
                });
            });
        }
    })();
</script>
