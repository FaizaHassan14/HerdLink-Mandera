<?php
// HerdLink Mandera — shared header, used by every page.
// Each page sets $page_title before including this file.
if (!isset($page_title)) {
    $page_title = 'HerdLink Mandera';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($page_title); ?> | HerdLink Mandera</title>
    <link rel="stylesheet" href="css/style.css">
    <script src="js/main.js" defer></script>
</head>
<body>
<header class="site-header">
    <div class="header-inner">
        <a class="brand" href="index.php">HerdLink <span>Mandera</span></a>
        <nav class="main-nav" aria-label="Main navigation">
            <a href="index.php">Home</a>
            <a href="about.php">About</a>
            <a href="animals.php">Animals</a>
            <a href="herders.php">Herders</a>
            <a href="routes.php">Grazing Routes</a>
            <a href="contact.php">Contact</a>
        </nav>
    </div>
</header>
<main class="container">
