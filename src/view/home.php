<?php
include_once "components/Head.php";
include_once "components/Bottom.php";
include_once "components/Menu.php";
?>
<?= Head() ?>

<div class="container-fluid">
    <?= Menu($menuItems) ?>

</div>

<?= Bottom() ?>