<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="keywords" content="">
    <!--ici les balises og de FaceBook pour option de partage de la page-->
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/header.css">
    <link rel="stylesheet" href="css/menu.css">
    <link rel="stylesheet" href="css/main.css">
    <link rel="stylesheet" href="css/footer.css">
    <!-- Inclusion conditionnelle de la feuille de style spécifique à chaque page -->
    <?php
    $page = $_GET['page'] ?? (PAGE_ARRAY[0] ?? null);

    if ($page && file_exists("css/pages/$page.css")) {
        echo '<link rel="stylesheet" href="css/pages/' . $page . '.css">';
    }
    ?>
    <script src="js/menu.js"></script>
    <link rel="shortcut icon" type="image/png" href="favicon.ico">
    <title>zen-andernos.fr</title>
</head>