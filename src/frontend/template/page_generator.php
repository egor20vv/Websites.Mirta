<?php

function get_head($header_text = "No title", $lang = "ru")
{
?>

  <!DOCTYPE html>
  <html lang="<?= $lang; ?>">

  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $header_text ?></title>


    <!-- CDN -->
    <?php require_once 'frontend/cdn/top.php' ?>

  </head>

  <body>

  <?php
}

function get_footer()
{
  ?>

    <!-- Footer -->
    <?php require_once 'frontend/components/footer.php' ?>

    <!-- CDN -->
    <?php require_once 'frontend/cdn/bottom.php' ?>

  </body>

  </html>
<?php
}
