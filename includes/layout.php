<?php
function renderPageStart($title = 'QRIS Quick Access')
{
    $safeTitle = htmlspecialchars($title, ENT_QUOTES, 'UTF-8');
?>
    <!DOCTYPE html>
    <html lang="en" class="h-full antialiased">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?php echo $safeTitle; ?></title>
        <meta name="description" content="Prototipe aplikasi web QRIS Quick Access">
        <link rel="stylesheet" href="assets/styles.css">
    </head>

    <body class="min-h-full flex flex-col">
    <?php
}

function renderPageEnd($script = '')
{
    if ($script !== '') {
        echo $script . "\n";
    }
    ?>
    </body>

    </html>
<?php
}
