<?php
// HerdLink Mandera — Grazing Routes CRUD. Owned by Samra Hussein (Samii89823).
// List from the database, add, edit and delete — every query prepared,
// every field re-checked on the server, error shown beside the field.
require_once 'includes/db.php';
$page_title = 'Grazing Routes';

$errors = [];
$success = '';
$values = ['route_name' => '', 'start_point' => '', 'end_point' => '', 'distance_km' => '', 'water_points' => ''];
$editing = false;
$edit_id = 0;
$confirm_delete = null;

// --- Delete: step 1, show the confirm panel (GET ?delete=id) ---
if (isset($_GET['delete'])) {
    $delete_id = (int) $_GET['delete'];
    $stmt = $conn->prepare('SELECT route_id, route_name FROM grazing_routes WHERE route_id = ?');
    $stmt->bind_param('i', $delete_id);
    $stmt->execute();
    $confirm_delete = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}

// --- Delete: step 2, confirmed by POST ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_delete'])) {
    $delete_id = (int) $_POST['route_id'];
    $stmt = $conn->prepare('DELETE FROM grazing_routes WHERE route_id = ?');
    $stmt->bind_param('i', $delete_id);
    $stmt->execute();
    $stmt->close();
    header('Location: routes.php?deleted=1');
    exit;
}

// --- Edit: prefill the form (GET ?edit=id) ---
if (isset($_GET['edit'])) {
    $edit_id = (int) $_GET['edit'];
    $stmt = $conn->prepare('SELECT route_name, start_point, end_point, distance_km, water_points FROM grazing_routes WHERE route_id = ?');
    $stmt->bind_param('i', $edit_id);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    if ($row) {
        $editing = true;
        $values = $row;
    } else {
        $errors['general'] = 'That route was not found.';
    }
}

// --- Add / Update: POST ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_route'])) {
    $editing = !empty($_POST['route_id']);
    $edit_id = $editing ? (int) $_POST['route_id'] : 0;
    $values['route_name'] = trim($_POST['route_name'] ?? '');
    $values['start_point'] = trim($_POST['start_point'] ?? '');
    $values['end_point'] = trim($_POST['end_point'] ?? '');
    $values['distance_km'] = trim($_POST['distance_km'] ?? '');
    $values['water_points'] = trim($_POST['water_points'] ?? '');

    if ($values['route_name'] === '') {
        $errors['route_name'] = 'Route name is required.';
    }
    if ($values['start_point'] === '') {
        $errors['start_point'] = 'Start point is required.';
    }
    if ($values['end_point'] === '') {
        $errors['end_point'] = 'End point is required.';
    }
    if ($values['distance_km'] === '' || !is_numeric($values['distance_km']) || (float) $values['distance_km'] <= 0) {
        $errors['distance_km'] = 'Distance must be a number greater than 0 km.';
    }
    if ($values['water_points'] === '' || !ctype_digit($values['water_points']) || (int) $values['water_points'] > 20) {
        $errors['water_points'] = 'Water points must be a whole number from 0 to 20.';
    }

    if (empty($errors)) {
        $distance = (float) $values['distance_km'];
        $water = (int) $values['water_points'];
        if ($editing) {
            $stmt = $conn->prepare('UPDATE grazing_routes SET route_name = ?, start_point = ?, end_point = ?, distance_km = ?, water_points = ? WHERE route_id = ?');
            $stmt->bind_param('sssdii', $values['route_name'], $values['start_point'], $values['end_point'], $distance, $water, $edit_id);
            $stmt->execute();
            $stmt->close();
            header('Location: routes.php?updated=1');
            exit;
        } else {
            $stmt = $conn->prepare('INSERT INTO grazing_routes (route_name, start_point, end_point, distance_km, water_points) VALUES (?, ?, ?, ?, ?)');
            $stmt->bind_param('sssdi', $values['route_name'], $values['start_point'], $values['end_point'], $distance, $water);
            $stmt->execute();
            $stmt->close();
            header('Location: routes.php?added=1');
            exit;
        }
    }
}

if (isset($_GET['added'])) { $success = 'Route added.'; }
if (isset($_GET['updated'])) { $success = 'Route updated.'; }
if (isset($_GET['deleted'])) { $success = 'Route deleted.'; }

// The list.
$routes = [];
$stmt = $conn->prepare('SELECT route_id, route_name, start_point, end_point, distance_km, water_points FROM grazing_routes ORDER BY route_name');
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) { $routes[] = $row; }
$stmt->close();

require 'includes/header.php';
?>
<h1>Grazing Routes</h1>
<p>The routes herds follow between pasture and water in Mandera County. Add a new route, edit one, or delete one — all from this page.</p>

<?php if ($success !== ''): ?>
    <p class="success"><?php echo htmlspecialchars($success); ?></p>
<?php endif; ?>
<?php if (!empty($errors['general'])): ?>
    <p class="error"><?php echo htmlspecialchars($errors['general']); ?></p>
<?php endif; ?>

<?php if ($confirm_delete): ?>
<section class="card">
    <h2>Delete this route?</h2>
    <p>Are you sure you want to delete <strong><?php echo htmlspecialchars($confirm_delete['route_name']); ?></strong>?
       This cannot be undone.</p>
    <form method="post" action="routes.php" class="inline-form">
        <input type="hidden" name="route_id" value="<?php echo (int) $confirm_delete['route_id']; ?>">
        <button class="btn btn-danger" type="submit" name="confirm_delete" value="1">Yes, delete it</button>
    </form>
    <a class="btn btn-secondary" href="routes.php">No, keep it</a>
</section>
<?php endif; ?>

<section class="card">
    <h2><?php echo $editing ? 'Edit route' : 'Add a grazing route'; ?></h2>
    <form method="post" action="routes.php" novalidate>
        <?php if ($editing): ?>
            <input type="hidden" name="route_id" value="<?php echo $edit_id; ?>">
        <?php endif; ?>
        <div class="form-row">
            <div>
                <label for="route_name">Route name</label>
                <input type="text" name="route_name" id="route_name" data-validate="required" value="<?php echo htmlspecialchars($values['route_name']); ?>" placeholder="e.g. Dawa River Route">
                <span class="error"><?php echo htmlspecialchars($errors['route_name'] ?? ''); ?></span>
            </div>
            <div>
                <label for="distance_km">Distance (km)</label>
                <input type="number" name="distance_km" id="distance_km" data-validate="required positive" min="0.1" step="0.01" value="<?php echo htmlspecialchars($values['distance_km']); ?>" placeholder="e.g. 85.50">
                <span class="error"><?php echo htmlspecialchars($errors['distance_km'] ?? ''); ?></span>
            </div>
        </div>
        <div class="form-row">
            <div>
                <label for="start_point">Start point</label>
                <input type="text" name="start_point" id="start_point" data-validate="required" value="<?php echo htmlspecialchars($values['start_point']); ?>" placeholder="e.g. Mandera Town">
                <span class="error"><?php echo htmlspecialchars($errors['start_point'] ?? ''); ?></span>
            </div>
            <div>
                <label for="end_point">End point</label>
                <input type="text" name="end_point" id="end_point" data-validate="required" value="<?php echo htmlspecialchars($values['end_point']); ?>" placeholder="e.g. Rhamu">
                <span class="error"><?php echo htmlspecialchars($errors['end_point'] ?? ''); ?></span>
            </div>
        </div>
        <div>
            <label for="water_points">Water points along the route</label>
            <input type="number" name="water_points" id="water_points" data-validate="required" min="0" max="20" value="<?php echo htmlspecialchars($values['water_points']); ?>">
            <span class="error"><?php echo htmlspecialchars($errors['water_points'] ?? ''); ?></span>
        </div>
        <p>
            <button class="btn" type="submit" name="save_route" value="1"><?php echo $editing ? 'Save changes' : 'Add route'; ?></button>
            <?php if ($editing): ?><a class="btn btn-secondary" href="routes.php">Cancel edit</a><?php endif; ?>
        </p>
    </form>
</section>

<section>
    <h2>All grazing routes (<?php echo count($routes); ?>)</h2>
    <div class="search-box">
        <label for="route-search">Search the list</label>
        <input type="text" class="search-input" id="route-search" data-target="route-table" placeholder="Type a route, start or end point…">
    </div>
    <?php if (empty($routes)): ?>
        <p class="empty-message">No grazing routes yet. Add the first route using the form above.</p>
    <?php else: ?>
    <div class="table-wrap">
        <table id="route-table">
            <thead>
                <tr><th>Route</th><th>Start</th><th>End</th><th>Distance (km)</th><th>Water points</th><th>Actions</th></tr>
            </thead>
            <tbody>
                <?php foreach ($routes as $r): ?>
                <tr>
                    <td><?php echo htmlspecialchars($r['route_name']); ?></td>
                    <td><?php echo htmlspecialchars($r['start_point']); ?></td>
                    <td><?php echo htmlspecialchars($r['end_point']); ?></td>
                    <td><?php echo htmlspecialchars($r['distance_km']); ?></td>
                    <td><?php echo (int) $r['water_points']; ?></td>
                    <td class="table-actions">
                        <a class="btn btn-small" href="routes.php?edit=<?php echo (int) $r['route_id']; ?>">Edit</a>
                        <a class="btn btn-small btn-danger" href="routes.php?delete=<?php echo (int) $r['route_id']; ?>">Delete</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <p id="route-table-none" class="empty-message hidden">No routes match your search.</p>
    <?php endif; ?>
</section>
<?php require 'includes/footer.php'; ?>
