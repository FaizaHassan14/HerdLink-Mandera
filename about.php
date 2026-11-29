<?php
// HerdLink Mandera — about page. No database needed.
$page_title = 'About';
require 'includes/header.php';
?>
<h1>About HerdLink Mandera</h1>

<section class="card">
    <h2>Why HerdLink exists</h2>
    <p>Mandera County, in north-eastern Kenya, is home to pastoralist
       communities whose lives depend on their livestock — camels, cattle,
       goats and sheep. Herds move with the seasons, following pasture and
       water along routes that families have used for generations.</p>
    <p>But keeping track of a moving herd on paper is hard. Animals are
       bought and sold, some fall sick, and routes change with the rains.
       HerdLink Mandera is a simple website that keeps those records in
       one place, so a herder always knows what they own, where it is,
       and where it is going next.</p>
</section>

<section class="two-col">
    <div class="card">
        <h2>What it records</h2>
        <ul>
            <li><strong>Herders</strong> — name, phone, village and sub-county.</li>
            <li><strong>Animals</strong> — tag number, species, breed, age, sex, health and value in KES.</li>
            <li><strong>Grazing routes</strong> — start and end, distance in kilometres, and water points along the way.</li>
        </ul>
    </div>
    <div class="card">
        <h2>Who it is for</h2>
        <p>Pastoralist herders in Mandera County, and the community workers
           who support them — anyone who needs a clear, honest record of
           a herd, without complicated software.</p>
        <p>The site runs on XAMPP on an ordinary laptop: plain PHP,
           JavaScript and MySQL, nothing else to install.</p>
    </div>
</section>

<section class="card">
    <h2>The team</h2>
    <p>HerdLink Mandera was built by a student team for DBT 1305,
       Week 13 Team Project:</p>
    <ul>
        <li><strong>Faiza Hassan Aden</strong> — Animals CRUD (animals.php)</li>
        <li><strong>Samra Hussein</strong> — Herders CRUD (herders.php) and Grazing Routes CRUD (routes.php)</li>
    </ul>
    <p>See README.md for the full list of who built what.</p>
</section>
<?php require 'includes/footer.php'; ?>
