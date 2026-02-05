<?php 

function Head() {
    global $meta;
    global $config;
    ob_start();
?>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="<?= $meta['title'] ?>" content="<?= $meta['title'] ?>">
    <meta name="description" content="<?= $meta['description'] ?>">
    <title><?= $meta['title'] ?></title>
    <link rel="canonical" href="<?= $meta['url'] ?>" />

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?= $meta['url'] ?>">
    <meta property="og:title" content="<?= $meta['title'] ?>">
    <meta property="og:description" content="<?= $meta['description'] ?>">
    <meta property="og:image" content="<?= $meta['image'] ?>">

    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="<?= $meta['url'] ?>">
    <meta property="twitter:title" content="<?= $meta['title'] ?>">
    <meta property="twitter:description" content="<?= $meta['description'] ?>">
    <meta property="twitter:image" content="<?= $meta['image'] ?>">

    <!-- favicons -->
    <link rel="icon" type="image/svg+xml" href="/public/img/favicon/favicon.svg?v=<?= $config['version'] ?>" />
    <link rel="shortcut icon" href="/public/img/favicon/favicon.ico?v=<?= $config['version'] ?>" />
    <link rel="apple-touch-icon" sizes="180x180" href="/public/img/favicon/apple-touch-icon.png?v=<?= $config['version'] ?>" />
    <meta name="apple-mobile-web-app-title" content="DPEM" />
    <link rel="manifest" href="/public/img/favicon/site.webmanifest" />

    <meta name="theme-color" content="#124296">

    <!-- Vendor CSS-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto+Slab&family=Roboto:wght@300&display=swap" rel="stylesheet">

    <!-- Custom CSS  -->
    <link href="/public/styles/abw.css?v=<?= $config['version'] ?>" rel="stylesheet">

</head>


<?php

    return ob_get_clean();
}