<?php
include 'includes/header.php';
$page = isset($_GET['page']) ? $_GET['page'] : 'home';
$halaman = 'pages/' . $page . '.php';
if (file_exists($halaman)) {
    include $halaman;
} else {
    include 'pages/home.php';
}
include 'includes/footer.php'; 