<?php require_once __DIR__ . "/../../../env.php"; ?>
<!doctype html>
<html lang="vi">

<?php include_once __DIR__ . "/components/head.php"; ?>

<body>

<?php include_once __DIR__ . "/components/navbar.php"; ?>

<div id="right-panel" class="right-panel">

<?php include_once __DIR__ . "/components/header.php"; ?>

<div class="content">
<div class="animated fadeIn">

<?php
if (isset($view) && $view != "") {
    include_once __DIR__ . "/" . $view . ".php";
}
?>

</div>
</div>

<div class="clearfix"></div>

<?php include_once __DIR__ . "/components/footer.php"; ?>

</div>

<?php include_once __DIR__ . "/components/javascript.php"; ?>

</body>
</html>