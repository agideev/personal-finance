<div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="relative overflow-hidden w-full max-w-md bg-white rounded-2xl shadow-lg shadow-gray-200/60 border border-gray-100 p-8
                transition-all hover:shadow-xl hover:shadow-gray-200/80">

        <!-- Barra decorativa superior (verde) -->
        <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-emerald-400 via-green-500 to-teal-500"></div>
        <!-- Bolhas decorativas -->
        <div class="absolute -top-16 -right-16 w-40 h-40 rounded-full bg-emerald-100/40 blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-16 -left-16 w-40 h-40 rounded-full bg-green-100/40 blur-3xl pointer-events-none"></div>

        <div class="relative z-10 space-y-8">

            <!-- Logo -->
            <div class="text-center">
                <div class="flex justify-center">
                    <img src="<?=url('assets/img/personalfinance_logo.png')?>" alt="Logo" class="h-16 md:h-20 w-auto object-contain">
                </div>
                <h2 class="mt-4 text-xl md:text-2xl font-bold text-gray-900 tracking-tight">Criar Conta</h2>
                <p class="mt-1 text-xs md:text-sm text-gray-600">Preencha os dados para se registrar</p>
            </div>

            <!-- Formulário -->
            <form method="POST" action="<?=url('api/register')?>" class="ajax-form mt-8 space-y-5">
                <?= csrf() ?>

                <!-- Área de feedback -->
                <div class="feedback-area hidden text-sm p-3 rounded-xl border border-emerald-200 bg-emerald-50 text-emerald-700"></div>

                <!-- Campo Nome -->
                <div class="space-y-1.5">
                    <label for="name" class="block text-sm font-semibold text-gray-700">Nome completo</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i data-lucide="user" class="w-4 h-4 text-gray-400"></i>
                        </div>
                        <input type="text" id="name" name="name" placeholder="Seu nome"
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
                        <input type="email" id="email" name="email" placeholder="seu@email.com"
                               class="w-full pl-10 pr-3 py-2.5 border border-gray-200 rounded-xl shadow-sm
                                      focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500
                                      hover:border-emerald-300
                                      text-gray-900 placeholder-gray-400 transition-all duration-200">
                    </div>
                </div>

                <!-- Campo Senha -->
                <div class="space-y-1.5">
                    <label for="password" class="block text-sm font-semibold text-gray-700">Senha</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i data-lucide="lock" class="w-4 h-4 text-gray-400"></i>
                        </div>
                        <input type="password" id="password" name="password" placeholder="••••••••"
                               class="w-full pl-10 pr-3 py-2.5 border border-gray-200 rounded-xl shadow-sm
                                      focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500
                                      hover:border-emerald-300
                                      text-gray-900 placeholder-gray-400 transition-all duration-200">
                    </div>
                </div>

                <!-- Campo Confirmar Senha -->
                <div class="space-y-1.5">
                    <label for="password_confirm" class="block text-sm font-semibold text-gray-700">Confirmar senha</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i data-lucide="check-check" class="w-4 h-4 text-gray-400"></i>
                        </div>
                        <input type="password" id="password_confirm" name="password_confirm" placeholder="••••••••"
                               class="w-full pl-10 pr-3 py-2.5 border border-gray-200 rounded-xl shadow-sm
                                      focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500
                                      hover:border-emerald-300
                                      text-gray-900 placeholder-gray-400 transition-all duration-200">
                    </div>
                </div>

                <!-- Concordar com termos -->
                <div class="flex items-start">
                    <div class="flex items-center h-5">
                        <input id="terms" name="terms" type="checkbox"
                               class="h-4 w-4 text-emerald-600 focus:ring-emerald-500 border-gray-300 rounded
                                      hover:border-emerald-400 transition-colors cursor-pointer">
                    </div>
                    <div class="ml-3 text-sm">
                        <label for="terms" class="text-gray-600">
                            Eu concordo com os
                            <a href="<?=url('terms')?>" class="font-semibold text-emerald-600 hover:text-emerald-500 transition-colors">
                                Termos de Uso
                            </a>
                            e
                            <a href="<?=url('privacy')?>" class="font-semibold text-emerald-600 hover:text-emerald-500 transition-colors">
                                Política de Privacidade
                            </a>
                        </label>
                    </div>
                </div>

                <!-- Botão Criar Conta (premium) -->
                <button type="submit" data-loading-text="Criando conta..."
                        class="relative overflow-hidden group w-full flex justify-center items-center gap-2 px-4 py-3
                               bg-gradient-to-br from-green-400 via-emerald-500 to-teal-600
                               text-white font-semibold rounded-xl
                               shadow-lg shadow-emerald-500/30
                               hover:shadow-xl hover:shadow-emerald-500/40
                               hover:-translate-y-0.5 active:translate-y-0
                               transition-all duration-300">
                    <div class="absolute -top-6 -right-6 w-16 h-16 rounded-full bg-white/15 blur-xl pointer-events-none"></div>
                    <span class="btn-text relative z-10">Criar Conta</span>
                    <i data-lucide="user-plus" class="btn-icon w-5 h-5 relative z-10 group-hover:scale-110 transition-transform"></i>
                </button>

                <!-- Link: Possui conta? Entrar -->
                <p class="text-center text-sm text-gray-600 mt-4">
                    Possui uma conta?
                    <a href="<?=url('login')?>" class="font-semibold text-emerald-600 hover:text-emerald-500 transition-colors">
                        Entrar
                    </a>
                </p>
            </form>
        </div>
    </div>
</div>
