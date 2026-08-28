<?php
/**
 * @param string $title Título da página.
 */
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($title ?? 'Sem título') ?></title>

    <!-- Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Tailwind CSS -->

    <link rel="stylesheet" href="<?=url('/assets/css/output.css')?>">
    <!-- Nao use: tailwind.config -->

    <link rel="icon" type="image/x-icon" href="<?=url('/assets/img/favicon.ico')?>">

    <!-- Ionicons -->
    <script type="module" src="https://unpkg.com/ionicons@latest/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@latest/dist/ionicons/ionicons.js"></script>

    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }
    </style>

    <script src="<?=url('/assets/js/ajax-form.js')?>" defer></script>

</head>
<body>

    <!-- HEADER -->
    <?php
        if(Router::current() != '/register' && Router::current() != '/login'){
            components('header');
        }
    ?>

    <!-- CONTENT -->
    <main class="container">
        <!-- O conteúdo específico de cada página entra aqui -->
        <?= $content ?>

    </main>

    <!-- FOOTER -->
    <footer>
    </footer>

</body>
</html>
