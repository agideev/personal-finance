<!DOCTYPE html>
<html lang="pt">

<?=components('head')?>

<body>

    <?php components('header')?>

    <div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
        <div class="w-full max-w-md space-y-8 bg-white p-8 rounded-2xl shadow-lg border border-gray-100">

            <!-- Botão voltar -->
            <div class="flex items-center">
                <a href="<?=url('profile')?>" class="inline-flex items-center gap-1 text-sm text-green-600 hover:text-green-700 transition-colors font-medium">
                    <ion-icon name="arrow-back-outline" class="text-lg"></ion-icon>
                    Perfil
                </a>
            </div>

            <!-- Logo -->
            <div class="text-center -mt-2">
                <div class="flex justify-center">
                    <div class="h-16 w-16 rounded-full bg-green-100 flex items-center justify-center">
                        <ion-icon name="key-outline" class="text-4xl text-green-600"></ion-icon>
                    </div>
                </div>
                <h2 class="mt-6 text-3xl font-bold text-gray-900">Alterar Senha</h2>
                <p class="mt-2 text-sm text-gray-600">Atualize sua senha com segurança</p>
            </div>

            <!-- Formulário -->
            <form method="POST" action="<?=url('api/profile/password')?>" class="ajax-form mt-8 space-y-6">
                <?= csrf() ?>

                <!-- Área de feedback -->
                <div class="feedback-area hidden text-sm p-3 rounded-xl border border-gray-200 bg-gray-50 text-gray-700"></div>

                <!-- Campo Senha Atual -->
                <div class="space-y-1">
                    <label for="current_password" class="block text-sm font-medium text-gray-700">Senha atual</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <ion-icon name="lock-closed-outline" class="text-gray-400 text-lg"></ion-icon>
                        </div>
                        <input type="password" id="current_password" name="current_password" placeholder="Digite sua senha atual"
                               class="w-full pl-10 pr-3 py-2 border border-gray-300 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500 text-gray-900 placeholder-gray-400">
                    </div>
                </div>

                <!-- Campo Nova Senha -->
                <div class="space-y-1">
                    <label for="new_password" class="block text-sm font-medium text-gray-700">Nova senha</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <ion-icon name="key-outline" class="text-gray-400 text-lg"></ion-icon>
                        </div>
                        <input type="password" id="new_password" name="new_password" placeholder="Digite sua nova senha"
                               class="w-full pl-10 pr-3 py-2 border border-gray-300 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500 text-gray-900 placeholder-gray-400">
                    </div>
                </div>

                <!-- Botão Alterar -->
                <button type="submit" data-loading-text="Alterando..."
                        class="w-full flex justify-center items-center gap-2 px-4 py-3 bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 text-white font-medium rounded-xl shadow-sm transition-colors duration-150">
                    <span class="btn-text">Alterar</span>
                    <ion-icon name="checkmark-circle-outline" class="btn-icon text-lg"></ion-icon>
                </button>

            </form>
        </div>
    </div>

    <script src="<?=url('assets/js/ajax-form.js')?>"></script>

</body>
</html>
