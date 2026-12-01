<div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8
            max-md:py-0 max-md:px-0 max-md:items-center max-md:bg-white">
    <div class="w-full max-w-md bg-white rounded-2xl shadow-xl shadow-slate-200/50 border border-slate-100 p-8 sm:p-10
                transition-shadow duration-300 hover:shadow-2xl hover:shadow-slate-200/60
                max-md:max-w-full max-md:rounded-none max-md:border-0 max-md:shadow-none max-md:p-5 max-md:hover:shadow-none">

        <div class="space-y-8 max-md:space-y-6">

            <!-- Logo e Título -->
            <div class="text-center">
                <div class="flex justify-center mb-6 max-md:mb-4">
                    <img src="<?=url('assets/img/personalfinance_logo.png')?>" alt="Logo" class="h-14 md:h-16 w-auto object-contain max-md:h-12">
                </div>
                <h2 class="text-2xl font-bold text-slate-900 tracking-tight max-md:text-xl">Criar Conta</h2>
                <p class="mt-2 text-sm text-slate-500 max-md:mt-1 max-md:text-xs">Preencha os dados para se registar</p>
            </div>

            <!-- Formulário -->
            <form method="POST" action="<?=url('api/register')?>" class="ajax-form space-y-5 max-md:space-y-4">
                <?= csrf() ?>

                <!-- Área de feedback: neutra, o JS colore -->
                <div class="feedback-area hidden text-sm p-3 rounded-xl border transition-colors duration-200"></div>

                <!-- Campo Nome -->
                <div class="space-y-1.5">
                    <label for="name" class="block text-sm font-medium text-slate-700 max-md:text-[13px]">Nome completo</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                            <i data-lucide="user" class="w-4 h-4 text-slate-400"></i>
                        </div>
                        <input type="text" id="name" name="name" placeholder="Seu nome"
                               class="w-full pl-10 pr-4 py-3 border border-slate-200 rounded-xl bg-slate-50/50
                                      text-slate-900 placeholder-slate-400 text-sm
                                      focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 focus:bg-white
                                      transition-all duration-200 max-md:py-3.5 max-md:text-base">
                    </div>
                </div>

                <!-- Campo Email -->
                <div class="space-y-1.5">
                    <label for="email" class="block text-sm font-medium text-slate-700 max-md:text-[13px]">E-mail</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                            <i data-lucide="mail" class="w-4 h-4 text-slate-400"></i>
                        </div>
                        <input type="email" id="email" name="email" placeholder="seu@email.com"
                               class="w-full pl-10 pr-4 py-3 border border-slate-200 rounded-xl bg-slate-50/50
                                      text-slate-900 placeholder-slate-400 text-sm
                                      focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 focus:bg-white
                                      transition-all duration-200 max-md:py-3.5 max-md:text-base">
                    </div>
                </div>

                <!-- Campo Senha -->
                <div class="space-y-1.5">
                    <label for="password" class="block text-sm font-medium text-slate-700 max-md:text-[13px]">Senha</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                            <i data-lucide="lock" class="w-4 h-4 text-slate-400"></i>
                        </div>
                        <input type="password" id="password" name="password" placeholder="••••••••"
                               class="w-full pl-10 pr-4 py-3 border border-slate-200 rounded-xl bg-slate-50/50
                                      text-slate-900 placeholder-slate-400 text-sm
                                      focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 focus:bg-white
                                      transition-all duration-200 max-md:py-3.5 max-md:text-base">
                    </div>
                </div>

                <!-- Campo Confirmar Senha -->
                <div class="space-y-1.5">
                    <label for="password_confirm" class="block text-sm font-medium text-slate-700 max-md:text-[13px]">Confirmar senha</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                            <i data-lucide="check-check" class="w-4 h-4 text-slate-400"></i>
                        </div>
                        <input type="password" id="password_confirm" name="password_confirm" placeholder="••••••••"
                               class="w-full pl-10 pr-4 py-3 border border-slate-200 rounded-xl bg-slate-50/50
                                      text-slate-900 placeholder-slate-400 text-sm
                                      focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 focus:bg-white
                                      transition-all duration-200 max-md:py-3.5 max-md:text-base">
                    </div>
                </div>

                <!-- Concordar com termos -->
                <div class="flex items-start gap-3">
                    <input id="terms" name="terms" type="checkbox"
                           class="mt-0.5 h-4 w-4 text-emerald-600 focus:ring-2 focus:ring-emerald-500/20
                                  border-slate-300 rounded cursor-pointer transition-colors">
                    <label for="terms" class="text-sm text-slate-600 leading-relaxed max-md:text-[13px]">
                        Eu concordo com os
                        <a href="<?=url('terms')?>" class="font-semibold text-emerald-600 hover:text-emerald-500 transition-colors">
                            Termos de Uso
                        </a>
                        e a
                        <a href="<?=url('privacy')?>" class="font-semibold text-emerald-600 hover:text-emerald-500 transition-colors">
                            Política de Privacidade
                        </a>
                    </label>
                </div>

                <!-- Botão Criar Conta -->
                <button type="submit" data-loading-text="Criando conta..."
                        class="relative overflow-hidden group w-full flex justify-center items-center gap-2 px-4 py-3.5
                               bg-gradient-to-br from-emerald-500 to-teal-600
                               text-white font-semibold text-sm rounded-xl
                               shadow-lg shadow-emerald-500/20
                               hover:shadow-xl hover:shadow-emerald-500/30
                               hover:-translate-y-0.5 active:translate-y-0
                               transition-all duration-300 max-md:py-4 max-md:text-base">
                    <span class="btn-text relative z-10">Criar Conta</span>
                    <i data-lucide="arrow-right" class="btn-icon w-4 h-4 relative z-10 group-hover:translate-x-1 transition-transform"></i>
                </button>

                <!-- Link: Possui conta? Entrar -->
                <p class="text-center text-sm text-slate-500 pt-2 max-md:text-[13px] max-md:pt-1 max-md:pb-4">
                    Possui uma conta?
                    <a href="<?=url('login')?>" class="font-semibold text-emerald-600 hover:text-emerald-500 transition-colors">
                        Entrar
                    </a>
                </p>
            </form>
        </div>
    </div>
</div>
