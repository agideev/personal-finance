<!DOCTYPE html>
<html lang="pt">

<?php components('head')?>

<body>

    <?php components('header')?>

    <?php
    /**
     * @var array $expenses Lista de despesas com os campos: id, category_name, amount, description, created_at.
     */
    ?>

    <!-- Conteúdo da página -->
    <div class="min-h-screen p-4 md:p-8">
        <!-- Container principal -->
        <div class="max-w-7xl mx-auto">

            <!-- Mensagem do sistema -->
            <?php if ($message = message()): ?>
                <?= $message ?>
            <?php endif; ?>

            <!-- Cabeçalho -->
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
                <div>
                    <h1 class="text-lg md:text-2xl font-bold text-gray-800">Minhas Despesas</h1>
                    <p class="text-xs md:text-sm text-gray-500 mt-0.5">Gerencie todas as suas saídas financeiras</p>
                </div>
                <div class="grid grid-cols-2 sm:flex sm:w-auto w-full gap-3">
                    <a href="<?=url('dashboard')?>" class="inline-flex items-center justify-center gap-2 px-4 py-3 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-xl hover:bg-gray-50 transition-colors shadow-sm">
                        <ion-icon name="grid-outline" class="text-[25px]"></ion-icon>
                        Dashboard
                    </a>
                    <a href="<?=url('expenses/create')?>" class="inline-flex items-center justify-center gap-2 px-4 py-3 text-sm font-medium text-white bg-green-600 border border-transparent rounded-xl hover:bg-green-700 transition-colors shadow-sm">
                        <ion-icon name="add-outline" class="text-[25px]"></ion-icon>
                        Adicionar
                    </a>
                </div>
            </div>

            <!-- Listagem de despesas -->
            <?php if (empty($expenses)): ?>
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-12 text-center">
                    <ion-icon name="receipt-outline" class="text-5xl text-gray-300 mx-auto block mb-4"></ion-icon>
                    <p class="text-gray-500 text-lg">Nenhuma despesa cadastrada ainda.</p>
                    <a href="<?=url('expenses/create')?>" class="inline-flex items-center gap-2 mt-4 px-5 py-2.5 text-sm font-medium text-white bg-green-600 rounded-xl hover:bg-green-700 transition-colors">
                        <ion-icon name="add-outline" class="text-base"></ion-icon>
                        Adicionar primeira despesa
                    </a>
                </div>
            <?php else: ?>
                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
                    <?php foreach ($expenses as $expense): ?>
                        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 hover:shadow-md transition-shadow duration-200">
                            <div class="flex items-start justify-between">
                                <div class="flex items-center gap-3">
                                    <div class="w-11 h-11 bg-red-100 rounded-full flex items-center justify-center flex-shrink-0">
                                        <ion-icon name="receipt-outline" class="text-red-500 text-xl"></ion-icon>
                                    </div>
                                    <div>
                                        <h3 class="font-semibold text-gray-800"><?= htmlspecialchars($expense['category_name'] ?? 'Sem categoria') ?></h3>
                                        <span class="inline-block text-xs font-medium text-red-500 bg-red-50 px-2 py-0.5 rounded-full">
                                            Despesa
                                        </span>
                                    </div>
                                </div>
                                <div class="flex gap-1">
                                    <a href="<?=url('expenses/edit/' . $expense['id'])?>" class="p-2 text-gray-400 hover:text-blue-500 rounded-lg hover:bg-blue-50 transition-colors" title="Editar">
                                        <ion-icon name="create-outline" class="text-base"></ion-icon>
                                    </a>
                                    <a href="<?=url('expenses/delete/' . $expense['id'])?>" class="p-2 text-gray-400 hover:text-red-500 rounded-lg hover:bg-red-50 transition-colors" title="Excluir">
                                        <ion-icon name="trash-outline" class="text-base"></ion-icon>
                                    </a>
                                </div>
                            </div>

                            <div class="mt-4 space-y-2">
                                <!-- Valor -->
                                <div class="flex items-center gap-2 text-sm">
                                    <ion-icon name="pricetag-outline" class="text-gray-400 text-base"></ion-icon>
                                    <span class="font-medium text-gray-700">
                                        MT <?= number_format((float) str_replace(',', '.', $expense['amount'] ?? 0), 2, ',', '.') ?>
                                    </span>
                                </div>

                                <!-- Descrição -->
                                <?php if (!empty($expense['description'])): ?>
                                    <div class="flex items-start gap-2 text-sm">
                                        <ion-icon name="document-text-outline" class="text-gray-400 text-base mt-0.5"></ion-icon>
                                        <span class="text-gray-600"><?= htmlspecialchars($expense['description']) ?></span>
                                    </div>
                                <?php endif; ?>

                                <!-- Data de criação -->
                                <div class="flex items-center gap-2 text-sm text-gray-400">
                                    <ion-icon name="calendar-outline" class="text-base"></ion-icon>
                                    <span><?= date('d/m/Y', strtotime($expense['created_at'])) ?></span>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Rodapé com total -->
                <div class="mt-6 text-center text-xs text-gray-400 border-t border-gray-100 pt-4">
                    Total de <?= count($expenses) ?> despesa(s) cadastrada(s)
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!--
        AJAX FORM
        Necessário em páginas que possuem formulários.
        * Nao inclua este comentario na pagina final.
    -->
    <script src="<?=url('assets/js/ajax-form.js')?>"></script>

</body>
</html>
