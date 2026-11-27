<div class="min-h-screen py-8 px-4 sm:px-6 lg:px-8">

    <!-- Header da página (premium) -->
    <div class="max-w-4xl mx-auto mb-8">
        <div class="relative overflow-hidden rounded-2xl p-6 sm:p-8
                    bg-gradient-to-br from-green-400 via-emerald-500 to-teal-600
                    shadow-lg shadow-emerald-500/30">
            <div class="absolute -top-16 -right-16 w-48 h-48 rounded-full bg-white/10 blur-3xl pointer-events-none"></div>
            <div class="absolute -bottom-16 -left-16 w-48 h-48 rounded-full bg-lime-300/20 blur-3xl pointer-events-none"></div>

            <div class="relative z-10 flex items-center gap-4">
                <div class="w-16 h-16 rounded-2xl bg-white/20 backdrop-blur-sm flex items-center justify-center flex-shrink-0
                            ring-1 ring-white/30 shadow-lg shadow-emerald-700/20">
                    <i data-lucide="user-circle" class="w-8 h-8 text-white"></i>
                </div>
                <div class="min-w-0">
                    <h1 class="text-xl md:text-2xl font-bold text-white tracking-tight">Meu Perfil</h1>
                    <p class="text-sm text-emerald-50/90 mt-0.5">Gerencie suas informações e segurança da conta</p>
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-4xl mx-auto space-y-6">

        <!-- Mensagem de feedback -->
        <?php if ($message = message()): ?>
            <?= $message ?>
        <?php endif; ?>

        <!-- ═══════════════════════════════════════════════════════ -->
        <!-- CARD 1: DADOS DA CONTA (INFORMATIVO — NÃO CLICÁVEL)    -->
        <!-- ═══════════════════════════════════════════════════════ -->
        <div class="relative overflow-hidden bg-white rounded-2xl shadow-md border border-gray-100">

            <!-- Cabeçalho do card -->
            <div class="px-6 sm:px-8 pt-6 pb-4 border-b border-gray-100">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-slate-500 via-slate-600 to-slate-700
                                flex items-center justify-center shadow-md shadow-slate-500/30">
                        <i data-lucide="info" class="w-5 h-5 text-white"></i>
                    </div>
                    <div>
                        <h2 class="text-base font-bold text-gray-800 tracking-tight">Dados da conta</h2>
                        <p class="text-xs text-gray-500 mt-0.5">Informações do seu cadastro — somente leitura</p>
                    </div>
                </div>
            </div>

            <!-- Grid de dados (estilo "tabela" — sem hover, sem cursor pointer) -->
            <div class="grid grid-cols-1 sm:grid-cols-2">

                <!-- ID -->
                <div class="flex items-start gap-3 px-6 sm:px-8 py-4 border-b border-gray-100 sm:border-r cursor-default select-text">
                    <div class="w-9 h-9 rounded-lg bg-slate-100 flex items-center justify-center flex-shrink-0 mt-0.5">
                        <i data-lucide="hash" class="w-4 h-4 text-slate-500"></i>
                    </div>
                    <div class="min-w-0">
                        <span class="block text-[11px] text-gray-500 font-semibold uppercase tracking-wider mb-0.5">ID</span>
                        <span class="text-sm text-gray-800 font-mono font-medium">#<?= htmlspecialchars($user['id']) ?></span>
                    </div>
                </div>

                <!-- Nome -->
                <div class="flex items-start gap-3 px-6 sm:px-8 py-4 border-b border-gray-100 cursor-default select-text">
                    <div class="w-9 h-9 rounded-lg bg-slate-100 flex items-center justify-center flex-shrink-0 mt-0.5">
                        <i data-lucide="user" class="w-4 h-4 text-slate-500"></i>
                    </div>
                    <div class="min-w-0">
                        <span class="block text-[11px] text-gray-500 font-semibold uppercase tracking-wider mb-0.5">Nome</span>
                        <span class="text-sm text-gray-800 font-medium truncate"><?= htmlspecialchars($user['name']) ?></span>
                    </div>
                </div>

                <!-- E-mail -->
                <div class="flex items-start gap-3 px-6 sm:px-8 py-4 border-b border-gray-100 sm:border-r cursor-default select-text">
                    <div class="w-9 h-9 rounded-lg bg-slate-100 flex items-center justify-center flex-shrink-0 mt-0.5">
                        <i data-lucide="mail" class="w-4 h-4 text-slate-500"></i>
                    </div>
                    <div class="min-w-0">
                        <span class="block text-[11px] text-gray-500 font-semibold uppercase tracking-wider mb-0.5">E-mail</span>
                        <span class="text-sm text-gray-800 truncate"><?= htmlspecialchars($user['email']) ?></span>
                    </div>
                </div>

                <!-- Tipo -->
                <div class="flex items-start gap-3 px-6 sm:px-8 py-4 border-b border-gray-100 cursor-default">
                    <div class="w-9 h-9 rounded-lg bg-slate-100 flex items-center justify-center flex-shrink-0 mt-0.5">
                        <i data-lucide="shield-check" class="w-4 h-4 text-slate-500"></i>
                    </div>
                    <div class="min-w-0">
                        <span class="block text-[11px] text-gray-500 font-semibold uppercase tracking-wider mb-0.5">Tipo</span>
                        <span class="inline-flex items-center gap-1.5 text-sm font-medium text-gray-800">
                            <span class="w-1.5 h-1.5 rounded-full <?= $user['is_admin'] ? 'bg-emerald-500' : 'bg-gray-400' ?>"></span>
                            <?= $user['is_admin'] ? 'Administrador' : 'Usuário' ?>
                        </span>
                    </div>
                </div>

                <!-- Membro desde (largura total) -->
                <div class="flex items-start gap-3 px-6 sm:px-8 py-4 sm:col-span-2 cursor-default">
                    <div class="w-9 h-9 rounded-lg bg-slate-100 flex items-center justify-center flex-shrink-0 mt-0.5">
                        <i data-lucide="calendar" class="w-4 h-4 text-slate-500"></i>
                    </div>
                    <div class="min-w-0">
                        <span class="block text-[11px] text-gray-500 font-semibold uppercase tracking-wider mb-0.5">Membro desde</span>
                        <span class="text-sm text-gray-800 font-medium"><?= date('d/m/Y', strtotime($user['created_at'])) ?></span>
                    </div>
                </div>
            </div>
        </div>

        <!-- ═══════════════════════════════════════════════════════ -->
        <!-- CARD 2: AÇÕES (BOTÕES CLICÁVEIS)                       -->
        <!-- ═══════════════════════════════════════════════════════ -->
        <div class="relative overflow-hidden bg-white rounded-2xl shadow-md border border-gray-100">

            <!-- Cabeçalho do card -->
            <div class="px-6 sm:px-8 pt-6 pb-4 border-b border-gray-100">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-indigo-500 via-purple-600 to-violet-700
                                flex items-center justify-center shadow-md shadow-purple-500/30">
                        <i data-lucide="settings-2" class="w-5 h-5 text-white"></i>
                    </div>
                    <div>
                        <h2 class="text-base font-bold text-gray-800 tracking-tight">Ações da conta</h2>
                        <p class="text-xs text-gray-500 mt-0.5">Clique em uma ação para executá-la</p>
                    </div>
                </div>
            </div>

            <div class="p-6 sm:p-8 space-y-6">

                <!-- GRUPO 1: Ações seguras -->
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-wider text-gray-400 mb-3 flex items-center gap-2">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                        Ações seguras
                    </p>
                    <div class="space-y-2">

                        <!-- Alterar senha -->
                        <a href="<?=url('profile/password')?>"
                           class="group flex items-center gap-3 p-4 rounded-xl border border-gray-200 bg-white
                                  hover:border-emerald-400 hover:bg-emerald-50/50
                                  hover:shadow-md hover:shadow-emerald-500/10
                                  hover:-translate-y-0.5 active:translate-y-0
                                  cursor-pointer transition-all duration-200">
                            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-green-400 via-emerald-500 to-teal-600
                                        flex items-center justify-center flex-shrink-0 shadow-md shadow-emerald-500/30
                                        group-hover:scale-110 transition-transform duration-300">
                                <i data-lucide="key" class="w-5 h-5 text-white"></i>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-bold text-gray-800 group-hover:text-emerald-700">Alterar senha</p>
                                <p class="text-xs text-gray-500 mt-0.5">Atualize sua senha de acesso</p>
                            </div>
                            <i data-lucide="chevron-right"
                               class="w-5 h-5 text-gray-400 group-hover:text-emerald-600 group-hover:translate-x-1 transition-all duration-200 flex-shrink-0"></i>
                        </a>

                        <!-- Editar informações -->
                        <a href="<?=url('profile/edit')?>"
                           class="group flex items-center gap-3 p-4 rounded-xl border border-gray-200 bg-white
                                  hover:border-emerald-400 hover:bg-emerald-50/50
                                  hover:shadow-md hover:shadow-emerald-500/10
                                  hover:-translate-y-0.5 active:translate-y-0
                                  cursor-pointer transition-all duration-200">
                            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-green-400 via-emerald-500 to-teal-600
                                        flex items-center justify-center flex-shrink-0 shadow-md shadow-emerald-500/30
                                        group-hover:scale-110 transition-transform duration-300">
                                <i data-lucide="pencil" class="w-5 h-5 text-white"></i>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-bold text-gray-800 group-hover:text-emerald-700">Editar informações</p>
                                <p class="text-xs text-gray-500 mt-0.5">Altere seu nome e e-mail</p>
                            </div>
                            <i data-lucide="chevron-right"
                               class="w-5 h-5 text-gray-400 group-hover:text-emerald-600 group-hover:translate-x-1 transition-all duration-200 flex-shrink-0"></i>
                        </a>
                    </div>
                </div>

                <!-- GRUPO 2: Zona de perigo -->
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-wider text-gray-400 mb-3 flex items-center gap-2">
                        <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span>
                        Zona de perigo
                    </p>
                    <div class="space-y-2">

                        <!-- Logout -->
                        <form method="POST" action="<?=url('/logout')?>" class="m-0">
                            <?= csrf() ?>
                            <button type="submit"
                                    class="group w-full flex items-center gap-3 p-4 rounded-xl border border-gray-200 bg-white
                                           hover:border-red-400 hover:bg-red-50/50
                                           hover:shadow-md hover:shadow-red-500/10
                                           hover:-translate-y-0.5 active:translate-y-0
                                           cursor-pointer transition-all duration-200 text-left">
                                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-red-500 via-rose-500 to-red-600
                                            flex items-center justify-center flex-shrink-0 shadow-md shadow-red-500/30
                                            group-hover:scale-110 transition-transform duration-300">
                                    <i data-lucide="log-out" class="w-5 h-5 text-white"></i>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-bold text-gray-800 group-hover:text-red-700">Sair da conta</p>
                                    <p class="text-xs text-gray-500 mt-0.5">Encerrar a sessão atual</p>
                                </div>
                                <i data-lucide="chevron-right"
                                   class="w-5 h-5 text-gray-400 group-hover:text-red-600 group-hover:translate-x-1 transition-all duration-200 flex-shrink-0"></i>
                            </button>
                        </form>

                        <!-- Deletar conta -->
                        <form method="POST" action="<?=url('/profile/delete')?>"
                              onsubmit="return confirm('Tem certeza? Esta ação é irreversível.')"
                              class="m-0">
                            <?= csrf() ?>
                            <button type="submit"
                                    class="group w-full flex items-center gap-3 p-4 rounded-xl border border-gray-200 bg-white
                                           hover:border-red-400 hover:bg-red-50/50
                                           hover:shadow-md hover:shadow-red-500/10
                                           hover:-translate-y-0.5 active:translate-y-0
                                           cursor-pointer transition-all duration-200 text-left">
                                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-red-500 via-rose-500 to-red-600
                                            flex items-center justify-center flex-shrink-0 shadow-md shadow-red-500/30
                                            group-hover:scale-110 transition-transform duration-300">
                                    <i data-lucide="trash-2" class="w-5 h-5 text-white"></i>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-bold text-gray-800 group-hover:text-red-700">Deletar conta</p>
                                    <p class="text-xs text-gray-500 mt-0.5">Esta ação é permanente e não pode ser desfeita</p>
                                </div>
                                <i data-lucide="chevron-right"
                                   class="w-5 h-5 text-gray-400 group-hover:text-red-600 group-hover:translate-x-1 transition-all duration-200 flex-shrink-0"></i>
                            </button>
                        </form>
                    </div>
                </div>

            </div>
        </div>

    </div>
</div>
