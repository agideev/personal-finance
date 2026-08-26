<!DOCTYPE html>
<html lang="pt">

<?php components('head')?>

<body>

    <div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
        <div class="w-full max-w-md space-y-8 bg-white p-8 rounded-2xl shadow-lg border border-gray-100">
            <!-- Logo -->
            <div class="text-center">
                <div class="flex justify-center">
                    <img src="<?=url('assets/img/personalfinance_logo.png')?>" alt="Logo" class="h-16 md:h-20 w-auto object-contain">
                </div>
                <h2 class="mt-4 text-xl md:text-2xl font-bold text-gray-900">Criar Conta</h2>
                <p class="mt-1 text-xs md:text-sm text-gray-600">Preencha os dados para se registrar</p>
            </div>

            <!-- Formulário -->
            <form method="POST" action="<?=url('api/register')?>" class="ajax-form mt-8 space-y-5">
                <?= csrf() ?>

                <!-- Área de feedback -->
                <div class="feedback-area hidden text-sm p-3 rounded-xl border border-gray-200 bg-gray-50 text-gray-700"></div>

                <!-- Campo Nome -->
                <div class="space-y-1">
                    <label for="name" class="block text-sm font-medium text-gray-700">Nome completo</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <ion-icon name="person-outline" class="text-gray-400 text-lg"></ion-icon>
                        </div>
                        <input type="text" id="name" name="name" placeholder="Seu nome"
                               class="w-full pl-10 pr-3 py-2 border border-gray-300 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500 text-gray-900 placeholder-gray-400">
                    </div>
                </div>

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

                <!-- Campo Confirmar Senha -->
                <div class="space-y-1">
                    <label for="password_confirm" class="block text-sm font-medium text-gray-700">Confirmar senha</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <ion-icon name="checkmark-done-outline" class="text-gray-400 text-lg"></ion-icon>
                        </div>
                        <input type="password" id="password_confirm" name="password_confirm" placeholder="••••••••"
                               class="w-full pl-10 pr-3 py-2 border border-gray-300 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500 text-gray-900 placeholder-gray-400">
                    </div>
                </div>

                <!-- Concordar com termos -->
                <div class="flex items-start">
                    <div class="flex items-center h-5">
                        <input id="terms" name="terms" type="checkbox"
                               class="h-4 w-4 text-green-600 focus:ring-green-500 border-gray-300 rounded">
                    </div>
                    <div class="ml-3 text-sm">
                        <label for="terms" class="text-gray-600">
                            Eu concordo com os
                            <a href="<?=url('terms')?>" class="font-medium text-green-600 hover:text-green-500 transition-colors">
                                Termos de Uso
                            </a>
                            e
                            <a href="<?=url('privacy')?>" class="font-medium text-green-600 hover:text-green-500 transition-colors">
                                Política de Privacidade
                            </a>
                        </label>
                    </div>
                </div>

                <!-- Botão Criar Conta -->
                <button type="submit" data-loading-text="Criando conta..."
                        class="w-full flex justify-center items-center gap-2 px-4 py-3 bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 text-white font-medium rounded-xl shadow-sm transition-colors duration-150">
                    <span class="btn-text">Criar Conta</span>
                    <ion-icon name="person-add-outline" class="btn-icon text-lg"></ion-icon>
                </button>

                <!-- Link: Possui conta? Entrar -->
                <p class="text-center text-sm text-gray-600 mt-4">
                    Possui uma conta?
                    <a href="<?=url('login')?>" class="font-medium text-green-600 hover:text-green-500 transition-colors">
                        Entrar
                    </a>
                </p>
            </form>
        </div>
    </div>

    <script src="<?=url('assets/js/ajax-form.js')?>"></script>

</body>
</html>
