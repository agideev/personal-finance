<?php
/**
 * @param array $user Dados do usuário autenticado.
 * @param int $user['id'] ID do usuário.
 * @param string $user['name'] Nome completo.
 * @param string $user['email'] E-mail.
 * @param bool $user['is_admin'] Indica se é administrador.
 * @param string $user['created_at'] Data de criação da conta.
 */
?>

<!DOCTYPE html>
<html lang="pt">

<?=components('head')?>

<body>

    <?php components('header')?>

    <div class="min-h-screen py-8 px-4 sm:px-6 lg:px-8">
        <div class="max-w-4xl mx-auto space-y-6">

            <!-- Título da página -->
            <h1 class="text-2xl font-bold text-gray-900 flex items-center gap-2">
                <ion-icon name="person-circle-outline" class="text-3xl text-green-600"></ion-icon>
                Meu Perfil
            </h1>

            <!-- Mensagem de feedback -->
            <?php if ($message = message()): ?>
                <?= $message ?>
            <?php endif; ?>

            <!-- Card: Informações do usuário -->
            <div class="bg-white rounded-2xl shadow-md border border-gray-100 p-6 sm:p-8">
                <h2 class="text-lg font-semibold text-gray-800 mb-5 flex items-center gap-2">
                    <ion-icon name="information-circle-outline" class="text-xl text-green-600"></ion-icon>
                    Dados da conta
                </h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <!-- ID -->
                    <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-xl border border-gray-100">
                        <ion-icon name="pricetag-outline" class="text-xl text-green-600"></ion-icon>
                        <div>
                            <span class="block text-xs text-gray-500 font-medium">ID</span>
                            <span class="text-sm text-gray-800 font-mono">#<?= htmlspecialchars($user['id']) ?></span>
                        </div>
                    </div>
                    <!-- Nome -->
                    <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-xl border border-gray-100">
                        <ion-icon name="person-outline" class="text-xl text-green-600"></ion-icon>
                        <div>
                            <span class="block text-xs text-gray-500 font-medium">Nome</span>
                            <span class="text-sm text-gray-800 font-medium"><?= htmlspecialchars($user['name']) ?></span>
                        </div>
                    </div>
                    <!-- E-mail -->
                    <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-xl border border-gray-100">
                        <ion-icon name="mail-outline" class="text-xl text-green-600"></ion-icon>
                        <div>
                            <span class="block text-xs text-gray-500 font-medium">E-mail</span>
                            <span class="text-sm text-gray-800"><?= htmlspecialchars($user['email']) ?></span>
                        </div>
                    </div>
                    <!-- Admin -->
                    <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-xl border border-gray-100">
                        <ion-icon name="shield-checkmark-outline" class="text-xl text-green-600"></ion-icon>
                        <div>
                            <span class="block text-xs text-gray-500 font-medium">Tipo</span>
                            <span class="text-sm text-gray-800">
                                <?= $user['is_admin'] ? 'Administrador' : 'Usuário' ?>
                            </span>
                        </div>
                    </div>
                    <!-- Criado em -->
                    <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-xl border border-gray-100 sm:col-span-2">
                        <ion-icon name="calendar-outline" class="text-xl text-green-600"></ion-icon>
                        <div>
                            <span class="block text-xs text-gray-500 font-medium">Membro desde</span>
                            <span class="text-sm text-gray-800"><?= date('d/m/Y', strtotime($user['created_at'])) ?></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card: Segurança -->
            <div class="bg-white rounded-2xl shadow-md border border-gray-100 p-6 sm:p-8">
                <h2 class="text-lg font-semibold text-gray-800 mb-5 flex items-center gap-2">
                    <ion-icon name="shield-outline" class="text-xl text-green-600"></ion-icon>
                    Segurança
                </h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <!-- Alterar senha -->
                    <a href="<?=url('profile/password')?>"
                       class="flex items-center gap-3 p-4 bg-gray-50 hover:bg-green-50 rounded-xl border border-gray-100 hover:border-green-200 transition-colors duration-150 group">
                        <ion-icon name="key-outline" class="text-xl text-green-600 group-hover:text-green-700"></ion-icon>
                        <span class="text-sm text-gray-700 group-hover:text-gray-900 font-medium">Alterar senha</span>
                    </a>
                    <!-- Editar informações -->
                    <a href="<?=url('profile/edit')?>"
                       class="flex items-center gap-3 p-4 bg-gray-50 hover:bg-green-50 rounded-xl border border-gray-100 hover:border-green-200 transition-colors duration-150 group">
                        <ion-icon name="create-outline" class="text-xl text-green-600 group-hover:text-green-700"></ion-icon>
                        <span class="text-sm text-gray-700 group-hover:text-gray-900 font-medium">Editar informações</span>
                    </a>
                    <!-- Logout (form POST) - Botão vermelho -->
                    <form method="POST" action="<?=url('/logout')?>" class="flex items-center gap-3 p-4 bg-gray-50 hover:bg-red-50 rounded-xl border border-gray-100 hover:border-red-300 transition-colors duration-150 group m-0">
                        <?= csrf() ?>
                        <button type="submit" class="flex items-center gap-3 w-full text-left">
                            <ion-icon name="log-out-outline" class="text-xl text-red-500 group-hover:text-red-600"></ion-icon>
                            <span class="text-sm text-red-500 group-hover:text-red-700 font-medium">Sair</span>
                        </button>
                    </form>
                    <!-- Deletar conta (form POST) - Botão vermelho com mensagem -->
                    <form method="POST" action="<?=url('/profile/delete')?>" class="flex flex-col p-4 bg-gray-50 hover:bg-red-50 rounded-xl border border-gray-100 hover:border-red-300 transition-colors duration-150 group m-0">
                        <?= csrf() ?>
                        <div class="flex items-center gap-3">
                            <ion-icon name="trash-outline" class="text-xl text-red-500 group-hover:text-red-600"></ion-icon>
                            <button type="submit" class="text-sm text-red-500 group-hover:text-red-700 font-medium">
                                Deletar conta
                            </button>
                        </div>
                        <span class="text-xs text-gray-500 mt-1 ml-9 group-hover:text-red-500">
                            Esta ação é permanente e não pode ser desfeita.
                        </span>
                    </form>
                </div>
            </div>

        </div>
    </div>

    <script src="<?=url('assets/js/ajax-form.js')?>"></script>

</body>
</html>
