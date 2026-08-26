<!DOCTYPE html>
<html lang="pt">

<?php components('head')?>

<body>

    <!--  -->

    <div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
        <div class="w-full max-w-md space-y-8 bg-white p-8 rounded-2xl shadow-lg border border-gray-100">
            <!-- Logo -->
            <div class="text-center">
                <div class="flex justify-center">
                    <img src="<?=url('assets/img/personalfinance_logo.png')?>" alt="Logo" class="h-16 md:h-20 w-auto object-contain">
                </div>
                <h2 class="mt-4 text-xl md:text-2xl font-bold text-gray-900">Entrar</h2>
                <p class="mt-1 text-xs md:text-sm text-gray-600">Acesse sua conta para continuar</p>
            </div>

            <!-- Formulário -->
            <form method="POST" action="<?=url('api/login')?>" class="ajax-form mt-8 space-y-6">
                <?= csrf() ?>

                <!-- Área de feedback -->
                <div class="feedback-area hidden text-sm p-3 rounded-xl border border-gray-200 bg-gray-50 text-gray-700"></div>

                <!-- Campo Email -->
                <div class="space-y-1">
                    <label for="email" class="block text-sm font-medium text-gray-700">E-mail</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <ion-icon name="mail-outline" class="text-gray-400 text-lg"></ion-icon>
                        </div>
                        <input type="email" id="email" name="email" placeholder="seu@email.com"
                               class="w-full pl-10 pr-3 py-2 border border-gray-300 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500 text-gray-900 placeholder-gray-400">
                    </div>
                </div>

                <!-- Campo Senha -->
                <div class="space-y-1">
                    <label for="password" class="block text-sm font-medium text-gray-700">Senha</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <ion-icon name="lock-closed-outline" class="text-gray-400 text-lg"></ion-icon>
                        </div>
                        <input type="password" id="password" name="password" placeholder="••••••••"
                               class="w-full pl-10 pr-3 py-2 border border-gray-300 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500 text-gray-900 placeholder-gray-400">
                    </div>
                </div>

                <!-- Links: Esqueceu a senha? -->
                <div class="flex items-center justify-end">
                    <a href="<?=url('password/reset')?>" class="text-sm font-medium text-green-600 hover:text-green-500 transition-colors">
                        Esqueceu a senha?
                    </a>
                </div>

                <!-- Botão Entrar -->
                <button type="submit" data-loading-text="Entrando..."
                        class="w-full flex justify-center items-center gap-2 px-4 py-3 bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 text-white font-medium rounded-xl shadow-sm transition-colors duration-150">
                    <span class="btn-text">Entrar</span>
                    <ion-icon name="log-in-outline" class="btn-icon text-lg"></ion-icon>
                </button>

                <!-- Link: Criar conta -->
                <p class="text-center text-sm text-gray-600 mt-4">
                    Não possui uma conta?
                    <a href="<?=url('register')?>" class="font-medium text-green-600 hover:text-green-500 transition-colors">
                        Criar conta
                    </a>
                </p>
            </form>
        </div>
    </div>

    <script src="<?=url('assets/js/ajax-form.js')?>"></script>

</body>
</html>
