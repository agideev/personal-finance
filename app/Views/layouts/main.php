<?php
/**
 * Main application layout.
 *
 * @var string|null $title   Page title.
 * @var string|null $content Page content.
 */
?>
<!DOCTYPE html>
<html lang="pt-MZ">
<head>
    <meta charset="UTF-8">

    <!-- Browser compatibility and responsive viewport -->
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Page title -->
    <title><?= htmlspecialchars($title ?? 'Sem título', ENT_QUOTES, 'UTF-8') ?></title>

    <!-- Poppins font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet"
    >

    <!-- Tailwind CSS -->
    <link rel="stylesheet" href="<?= url('/assets/css/output.css') ?>">

    <!-- Favicon -->
    <link
        rel="icon"
        type="image/x-icon"
        href="<?= url('/assets/img/favicon.ico') ?>"
    >

    <!-- Custom styles -->
    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }

        /* Ajuste opcional para o tamanho padrão dos ícones Lucide */
        [data-lucide] {
            stroke-width: 2;
        }
    </style>

    <!-- Application scripts -->
    <script src="<?= url('/assets/js/ajax-form.js') ?>" defer></script>

</head>
<body class="">

    <!-- Header -->
    <?php
    if (!in_array(Router::current(), ['/register', '/login'], true)) {
        components('header');
    }
    ?>

    <!-- Main content -->
    <main class="container mx-auto px-4">
        <?= $content ?? '' ?>
    </main>

    <!-- Footer -->
    <footer>
    </footer>

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (window.lucide) {
                lucide.createIcons();
            }
        });
    </script>

</body>
</html>
