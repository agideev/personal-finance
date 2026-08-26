<?php
/**
 * @param string $title Título da página.
 */
?>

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

    <!-- Ionicons -->
    <script type="module" src="https://unpkg.com/ionicons@latest/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@latest/dist/ionicons/ionicons.js"></script>

    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }
    </style>

    <link rel="stylesheet" href="<?=url('/assets/css/loader.css')?>">
    <script src="<?=url('/assets/js/loader.js')?>" defer></script>

</head>
