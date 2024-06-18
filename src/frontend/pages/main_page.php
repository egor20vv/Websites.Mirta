<?php

require_once 'frontend/template/page_generator.php';
require_once 'assets/texts/text_assembly.php';

get_head();
?>

<!-- Main -->
<?php require_once 'frontend/sections/main_section/index.php'; ?>

<!-- Reviews -->
<?php require_once 'frontend/sections/reviews_section/index.php'; ?>

<!-- Garantee -->
<?php require_once 'frontend/sections/garantee_section/index.php'; ?>

<!-- Contact -->
<?php require_once 'frontend/sections/contacts_section/index.php'; ?>

<?php get_footer() ?>