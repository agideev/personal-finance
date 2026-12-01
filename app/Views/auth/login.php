<div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8 bg-slate-50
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
                <h2 class="text-2xl font-bold text-slate-900 tracking-tight max-md:text-xl">Bem-vindo de volta</h2>
                <p class="mt-2 text-sm text-slate-500 max-md:mt-1 max-md:text-xs">Acesse sua conta para continuar</p>
            </div>

            <!-- Formulário -->
            <form method="POST" action="<?=url('api/login')?>" class="ajax-form space-y-5 max-md:space-y-4">
                <?= csrf() ?>

                <!-- Área de feedback: neutra, o JS colore -->
                <div class="feedback-area hidden text-sm p-3 rounded-xl border transition-colors duration-200"></div>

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

                <!-- Link: Esqueceu a senha? -->
                <div class="flex items-center justify-end">
                    <a href="<?=url('password/reset')?>" class="text-sm font-medium text-slate-500 hover:text-emerald-600 transition-colors max-md:text-[13px]">
                        Esqueceu a senha?
                    </a>
                </div>

                <!-- Botão Entrar -->
                <button type="submit" data-loading-text="Entrando..."
                        class="relative overflow-hidden group w-full flex justify-center items-center gap-2 px-4 py-3.5
                               bg-gradient-to-br from-emerald-500 to-teal-600
                               text-white font-semibold text-sm rounded-xl
                               shadow-lg shadow-emerald-500/20
                               hover:shadow-xl hover:shadow-emerald-500/30
                               hover:-translate-y-0.5 active:translate-y-0
                               transition-all duration-300 max-md:py-4 max-md:text-base">
                    <span class="btn-text relative z-10">Entrar</span>
                    <i data-lucide="arrow-right" class="btn-icon w-4 h-4 relative z-10 group-hover:translate-x-1 transition-transform"></i>
                </button>

                <!-- Link: Criar conta -->
                <p class="text-center text-sm text-slate-500 pt-2 max-md:text-[13px] max-md:pt-1 max-md:pb-4">
                    Não possui uma conta?
                    <a href="<?=url('register')?>" class="font-semibold text-emerald-600 hover:text-emerald-500 transition-colors">
                        Criar conta
                    </a>
                </p>
            </form>
        </div>
    </div>
</div>
