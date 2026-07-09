<?php
$pageTitle = $pageTitle ?? APP_NAME;
?><!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
<title><?= e($pageTitle) ?> · <?= APP_NAME ?></title>
<meta name="description" content="Avadel — Certification de diplômes et attestations propulsée par la blockchain et l'intelligence artificielle.">
<meta name="theme-color" content="#0A1628">

<link rel="manifest" href="<?= APP_URL ?>/manifest.json">
<link rel="icon" href="<?= APP_URL ?>/assets/icons/favicon-32.png">
<link rel="apple-touch-icon" href="<?= APP_URL ?>/assets/icons/icon-192.png">

<link rel="stylesheet" href="<?= APP_URL ?>/assets/css/fonts.css">
<link rel="stylesheet" href="<?= APP_URL ?>/assets/css/tailwind.css">
<link rel="stylesheet" href="<?= APP_URL ?>/assets/css/style.css">

<script src="<?= APP_URL ?>/assets/vendor/sweetalert2.all.min.js"></script>
<script src="<?= APP_URL ?>/assets/vendor/qrcode.min.js"></script>
<script src="<?= APP_URL ?>/assets/vendor/html2pdf.bundle.min.js"></script>

<script>window.AVADEL_BASE_URL = "<?= APP_URL ?>"; window.AVADEL_CHAIN_NAME = "<?= APP_CHAIN_NAME ?>";</script>
<script src="<?= APP_URL ?>/assets/js/certification.js"></script>
</head>
