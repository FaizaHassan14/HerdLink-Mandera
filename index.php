<?php
// HerdLink Mandera — home page. Stats are read live from the database.
require_once 'includes/db.php';
$page_title = 'Home';

// Count herders.
$stmt = $conn->prepare('SELECT COUNT(*) AS total FROM herders');
$stmt->execute();
$herder_count = (int) $stmt->get_result()->fetch_assoc()['total'];
$stmt->close();

// Count animals.
$stmt = $conn->prepare('SELECT COUNT(*) AS total FROM animals');
$stmt->execute();
$animal_count = (int) $stmt->get_result()->fetch_assoc()['total'];
$stmt->close();

// Count grazing routes.
$stmt = $conn->prepare('SELECT COUNT(*) AS total FROM grazing_routes');
$stmt->execute();
$route_count = (int) $stmt->get_result()->fetch_assoc()['total'];
$stmt->close();

// Total value of all animals.
$stmt = $conn->prepare('SELECT COALESCE(SUM(value_kes), 0) AS total FROM animals');
$stmt->execute();
$herd_value = (int) $stmt->get_result()->fetch_assoc()['total'];
$stmt->close();

require 'includes/header.php';
?>
<section class="hero">
    <h1>HerdLink Mandera</h1>
    <p>Livestock management for pastoralist herders in Mandera County, Kenya.
       Keep track of your herders, your animals and the grazing routes
       that keep them fed and watered — all in one place.</p>
    <a class="btn" href="animals.php">View the animals</a>
    <a class="btn btn-secondary" href="herders.php">View the herders</a>
</section>

<section class="stats" aria-label="HerdLink in numbers">
    <div class="stat-card">
        <div class="stat-number"><?php echo $herder_count; ?></div>
        <div class="stat-label">Herders</div>
    </div>
    <div class="stat-card">
        <div class="stat-number"><?php echo $animal_count; ?></div>
        <div class="stat-label">Animals</div>
    </div>
    <div class="stat-card">
        <div class="stat-number"><?php echo $route_count; ?></div>
        <div class="stat-label">Grazing routes</div>
    </div>
    <div class="stat-card">
        <div class="stat-number">KES <?php echo number_format($herd_value); ?></div>
        <div class="stat-label">Total herd value</div>
    </div>
</section>

<section class="card">
    <h2>What HerdLink does</h2>
    <p>Herders in Mandera move camels, cattle, goats and sheep across long
       distances, following rain, pasture and water. HerdLink records each
       animal by its tag number, who owns it, how healthy it is and what it
       is worth — and records the grazing routes, with their water points,
       so a herder can plan the next move.</p>
    <button class="btn" id="toggle-how" type="button">Show how HerdLink works</button>
    <div id="how-it-works" class="hidden">
        <h3>How it works</h3>
        <ol>
            <li><strong>Add a herder</strong> on the Herders page — name, phone, village and sub-county.</li>
            <li><strong>Add each animal</strong> on the Animals page — tag number, species, breed, age, sex, health and value.</li>
            <li><strong>Plan a move</strong> on the Grazing Routes page — start, end, distance and water points.</li>
            <li><strong>Search, edit and delete</strong> any record from its own page, whenever things change.</li>
        </ol>
    </div>
</section>

<section class="two-col">
    <div class="card">
        <h2>For herders</h2>
        <p>Know your herd at a glance: which animals are healthy, which need
           treatment, and what the herd is worth. No more paper lists lost
           on the move.</p>
        <a class="btn" href="animals.php">Animals</a>
    </div>
    <div class="card">
        <h2>For the community</h2>
        <p>Grazing routes are shared knowledge. Recording them — with water
           points and distances — helps every herder in Mandera plan a
           safe journey for their animals.</p>
        <a class="btn" href="routes.php">Grazing routes</a>
    </div>
</section>
<?php require 'includes/footer.php'; ?>
