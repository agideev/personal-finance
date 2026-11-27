<div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8 bg-gray-50">
    <div class="relative overflow-hidden w-full max-w-md bg-white rounded-2xl shadow-lg shadow-gray-200/60 border border-gray-100 p-8
                transition-all hover:shadow-xl hover:shadow-gray-200/80">

        <!-- Barra decorativa superior (verde) -->
        <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-emerald-400 via-green-500 to-teal-500"></div>
        <!-- Bolhas decorativas -->
        <div class="absolute -top-16 -right-16 w-40 h-40 rounded-full bg-emerald-100/40 blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-16 -left-16 w-40 h-40 rounded-full bg-green-100/40 blur-3xl pointer-events-none"></div>

        <div class="relative z-10 space-y-8">

            <!-- Botão voltar -->
            <div class="flex items-center">
                <a href="<?=url('profile')?>"
                   class="group inline-flex items-center gap-1.5 text-sm font-semibold text-emerald-600 hover:text-emerald-800
                          bg-emerald-50 hover:bg-emerald-100 px-3 py-1.5 rounded-full
                          ring-1 ring-emerald-200/60 transition-all duration-200">
                    <i data-lucide="arrow-left" class="w-4 h-4 group-hover:-translate-x-0.5 transition-transform"></i>
                    Perfil
                </a>
            </div>

            <!-- Logo -->
            <div class="text-center -mt-2">
                <div class="flex justify-center">
                    <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-green-400 via-emerald-500 to-teal-600
                                flex items-center justify-center shadow-lg shadow-emerald-500/30">
                        <i data-lucide="pencil" class="w-8 h-8 text-white"></i>
                    </div>
                </div>
                <h2 class="mt-6 text-2xl md:text-3xl font-bold text-gray-900 tracking-tight">Atualizar Conta</h2>
                <p class="mt-2 text-sm text-gray-600">Altere suas informações pessoais</p>
            </div>

            <!-- Formulário -->
            <form method="POST" action="<?=url('api/profile/update')?>" class="ajax-form mt-8 space-y-6">
                <?= csrf() ?>

                <!-- Campo oculto com ID -->
                <input type="hidden" name="id" value="<?= htmlspecialchars($id) ?>">

                <!-- Área de feedback -->
                <div class="feedback-area hidden text-sm p-3 rounded-xl border border-emerald-200 bg-emerald-50 text-emerald-700"></div>

                <!-- Campo Nome -->
                <div class="space-y-1.5">
                    <label for="name" class="block text-sm font-semibold text-gray-700">Nome completo</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i data-lucide="user" class="w-4 h-4 text-gray-400"></i>
                        </div>
                        <input type="text" id="name" name="name" value="<?= htmlspecialchars($name) ?>" placeholder="Seu nome"
                               class="w-full pl-10 pr-3 py-2.5 border border-gray-200 rounded-xl shadow-sm
                                      focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500
                                      hover:border-emerald-300
                                      text-gray-900 placeholder-gray-400 transition-all duration-200">
                    </div>
                </div>

                <!-- Campo Email -->
                <div class="space-y-1.5">
                    <label for="email" class="block text-sm font-semibold text-gray-700">E-mail</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i data-lucide="mail" class="w-4 h-4 text-gray-400"></i>
                        </div>
                        <input type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>" placeholder="seu@email.com"
                               class="w-full pl-10 pr-3 py-2.5 border border-gray-200 rounded-xl shadow-sm
                                      focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500
                                      hover:border-emerald-300
                                      text-gray-900 placeholder-gray-400 transition-all duration-200">
                    </div>
                </div>

                <!-- Botão Atualizar (premium) -->
                <button type="submit" data-loading-text="Atualizando..."
                        class="relative overflow-hidden group w-full flex justify-center items-center gap-2 px-4 py-3
                               bg-gradient-to-br from-green-400 via-emerald-500 to-teal-600
                               text-white font-semibold rounded-xl
                               shadow-lg shadow-emerald-500/30
                               hover:shadow-xl hover:shadow-emerald-500/40
                               hover:-translate-y-0.5 active:translate-y-0
                               transition-all duration-300">
                    <div class="absolute -top-6 -right-6 w-16 h-16 rounded-full bg-white/15 blur-xl pointer-events-none"></div>
                    <span class="btn-text relative z-10">Atualizar</span>
                    <i data-lucide="save" class="btn-icon w-5 h-5 relative z-10 group-hover:scale-110 transition-transform"></i>
                </button>

            </form>
        </div>
    </div>
</div>
