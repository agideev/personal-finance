<!DOCTYPE html>
<html lang="pt">

<?=components('head')?>

<body>
    <?php components('header')?>
    <div class="min-h-screen bg-white flex items-center justify-center px-4 py-12 sm:px-6 lg:px-8">
        <div class="max-w-lg w-full text-center space-y-6">

            <!-- Código do erro -->
            <h1 class="text-8xl font-bold text-gray-900 tracking-tight">404</h1>

            <!-- Título -->
            <h2 class="text-2xl font-semibold text-gray-800">Página não encontrada</h2>

            <!-- Mensagem -->
            <p class="text-gray-600 max-w-md mx-auto">
                Desculpe, a página que você está procurando não existe ou foi movida.
                Verifique o endereço ou tente novamente mais tarde.
            </p>

            <!-- Botão voltar -->
            <div class="pt-4">
                <a href="<?=url('/')?>"
                   class="inline-flex items-center gap-2 px-6 py-3 bg-green-600 hover:bg-green-700 text-white font-medium rounded-xl shadow-sm transition-colors duration-150">
                    <ion-icon name="home-outline" class="text-lg"></ion-icon>
                    Voltar para o início
                </a>
            </div>

        </div>
    </div>

</body>
</html>
