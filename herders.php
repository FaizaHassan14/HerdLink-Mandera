<?php
// HerdLink Mandera — Herders CRUD. Owned by Samra Hussein (Samii89823).
// List from the database, add, edit and delete — every query prepared,
// every field re-checked on the server, error shown beside the field.
require_once 'includes/db.php';
$page_title = 'Herders';

$errors = [];
$success = '';
$values = ['full_name' => '', 'phone' => '', 'village' => '', 'sub_county' => ''];
$editing = false;
$edit_id = 0;
$confirm_delete = null;

$sub_counties = ['Mandera East', 'Mandera North', 'Mandera South', 'Mandera West', 'Banisa', 'Lafey'];

// --- Delete: step 1, show the confirm panel (GET ?delete=id) ---
if (isset($_GET['delete'])) {
    $delete_id = (int) $_GET['delete'];
    $stmt = $conn->prepare('SELECT herder_id, full_name FROM herders WHERE herder_id = ?');
    $stmt->bind_param('i', $delete_id);
    $stmt->execute();
    $confirm_delete = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}

// --- Delete: step 2, confirmed by POST ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_delete'])) {
    $delete_id = (int) $_POST['herder_id'];
    $stmt = $conn->prepare('DELETE FROM herders WHERE herder_id = ?');
    $stmt->bind_param('i', $delete_id);
    $stmt->execute();
    $stmt->close();
    header('Location: herders.php?deleted=1');
    exit;
}

// --- Edit: prefill the form (GET ?edit=id) ---
if (isset($_GET['edit'])) {
    $edit_id = (int) $_GET['edit'];
    $stmt = $conn->prepare('SELECT full_name, phone, village, sub_county FROM herders WHERE herder_id = ?');
    $stmt->bind_param('i', $edit_id);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    if ($row) {
        $editing = true;
        $values = $row;
    } else {
        $errors['general'] = 'That herder was not found.';
    }
}

// --- Add / Update: POST ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_herder'])) {
    $editing = !empty($_POST['herder_id']);
    $edit_id = $editing ? (int) $_POST['herder_id'] : 0;
    $values['full_name'] = trim($_POST['full_name'] ?? '');
    $values['phone'] = trim($_POST['phone'] ?? '');
    $values['village'] = trim($_POST['village'] ?? '');
    $values['sub_county'] = trim($_POST['sub_county'] ?? '');

    if (strlen($values['full_name']) < 3) {
        $errors['full_name'] = 'Full name is required (at least 3 characters).';
    }
    $phone_digits = str_replace(' ', '', $values['phone']);
    if ($values['phone'] === '') {
        $errors['phone'] = 'Phone number is required.';
    } elseif (!preg_match('/^(\+254|0)7\d{8}$/', $phone_digits)) {
        $errors['phone'] = 'Enter a Kenyan phone number, e.g. 0712345678.';
    }
    if ($values['village'] === '') {
        $errors['village'] = 'Village is required.';
    }
    if (!in_array($values['sub_county'], $sub_counties, true)) {
        $errors['sub_county'] = 'Choose a sub-county.';
    }

    if (empty($errors)) {
        if ($editing) {
            $stmt = $conn->prepare('UPDATE herders SET full_name = ?, phone = ?, village = ?, sub_county = ? WHERE herder_id = ?');
            $stmt->bind_param('ssssi', $values['full_name'], $values['phone'], $values['village'], $values['sub_county'], $edit_id);
            $stmt->execute();
            $stmt->close();
            header('Location: herders.php?updated=1');
            exit;
        } else {
            $stmt = $conn->prepare('INSERT INTO herders (full_name, phone, village, sub_county) VALUES (?, ?, ?, ?)');
            $stmt->bind_param('ssss', $values['full_name'], $values['phone'], $values['village'], $values['sub_county']);
            $stmt->execute();
            $stmt->close();
            header('Location: herders.php?added=1');
            exit;
        }
    }
}

if (isset($_GET['added'])) { $success = 'Herder added.'; }
if (isset($_GET['updated'])) { $success = 'Herder updated.'; }
if (isset($_GET['deleted'])) { $success = 'Herder deleted.'; }

// The list: herders with how many animals each one owns.
$herders = [];
$stmt = $conn->prepare('SELECT h.herder_id, h.full_name, h.phone, h.village, h.sub_county, COUNT(a.animal_id) AS animal_count FROM herders h LEFT JOIN animals a ON a.herder_id = h.herder_id GROUP BY h.herder_id, h.full_name, h.phone, h.village, h.sub_county ORDER BY h.full_name');
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) { $herders[] = $row; }
$stmt->close();

require 'includes/header.php';
?>
<h1>Herders</h1>
<p>The pastoralist herders of Mandera County. Add a new herder, edit one, or delete one — all from this page.</p>

<?php if ($success !== ''): ?>
    <p class="success"><?php echo htmlspecialchars($success); ?></p>
<?php endif; ?>
<?php if (!empty($errors['general'])): ?>
    <p class="error"><?php echo htmlspecialchars($errors['general']); ?></p>
<?php endif; ?>

<?php if ($confirm_delete): ?>
<section class="card">
    <h2>Delete this herder?</h2>
    <p>Are you sure you want to delete <strong><?php echo htmlspecialchars($confirm_delete['full_name']); ?></strong>?
       Any animals belonging to this herder will be deleted too. This cannot be undone.</p>
    <form method="post" action="herders.php" class="inline-form">
        <input type="hidden" name="herder_id" value="<?php echo (int) $confirm_delete['herder_id']; ?>">
        <button class="btn btn-danger" type="submit" name="confirm_delete" value="1">Yes, delete it</button>
    </form>
    <a class="btn btn-secondary" href="herders.php">No, keep it</a>
</section>
<?php endif; ?>

<section class="card">
    <h2><?php echo $editing ? 'Edit herder' : 'Add a herder'; ?></h2>
    <form method="post" action="herders.php" novalidate>
        <?php if ($editing): ?>
            <input type="hidden" name="herder_id" value="<?php echo $edit_id; ?>">
        <?php endif; ?>
        <div class="form-row">
            <div>
                <label for="full_name">Full name</label>
                <input type="text" name="full_name" id="full_name" data-validate="required" value="<?php echo htmlspecialchars($values['full_name']); ?>" placeholder="e.g. Ahmed Mohamed Hassan">
                <span class="error"><?php echo htmlspecialchars($errors['full_name'] ?? ''); ?></span>
            </div>
            <div>
                <label for="phone">Phone number</label>
                <input type="tel" name="phone" id="phone" data-validate="required phone" value="<?php echo htmlspecialchars($values['phone']); ?>" placeholder="e.g. 0712345678">
                <span class="error"><?php echo htmlspecialchars($errors['phone'] ?? ''); ?></span>
            </div>
        </div>
        <div class="form-row">
            <div>
                <label for="village">Village</label>
                <input type="text" name="village" id="village" data-validate="required" value="<?php echo htmlspecialchars($values['village']); ?>" placeholder="e.g. El Wak">
                <span class="error"><?php echo htmlspecialchars($errors['village'] ?? ''); ?></span>
            </div>
            <div>
                <label for="sub_county">Sub-county</label>
                <select name="sub_county" id="sub_county" data-validate="required">
                    <option value="">— Choose a sub-county —</option>
                    <?php foreach ($sub_counties as $s): ?>
                        <option value="<?php echo $s; ?>"<?php echo ($values['sub_county'] === $s) ? ' selected' : ''; ?>><?php echo $s; ?></option>
                    <?php endforeach; ?>
                </select>
                <span class="error"><?php echo htmlspecialchars($errors['sub_county'] ?? ''); ?></span>
            </div>
        </div>
        <p>
            <button class="btn" type="submit" name="save_herder" value="1"><?php echo $editing ? 'Save changes' : 'Add herder'; ?></button>
            <?php if ($editing): ?><a class="btn btn-secondary" href="herders.php">Cancel edit</a><?php endif; ?>
        </p>
    </form>
</section>

<section>
    <h2>All herders (<?php echo count($herders); ?>)</h2>
    <div class="search-box">
        <label for="herder-search">Search the list</label>
        <input type="text" class="search-input" id="herder-search" data-target="herder-table" placeholder="Type a name, village or sub-county…">
    </div>
    <?php if (empty($herders)): ?>
        <p class="empty-message">No herders yet. Add the first herder using the form above.</p>
    <?php else: ?>
    <div class="table-wrap">
        <table id="herder-table">
            <thead>
                <tr><th>Name</th><th>Phone</th><th>Village</th><th>Sub-county</th><th>Animals</th><th>Actions</th></tr>
            </thead>
            <tbody>
                <?php foreach ($herders as $h): ?>
                <tr>
                    <td><?php echo htmlspecialchars($h['full_name']); ?></td>
                    <td><?php echo htmlspecialchars($h['phone']); ?></td>
                    <td><?php echo htmlspecialchars($h['village']); ?></td>
                    <td><?php echo htmlspecialchars($h['sub_county']); ?></td>
                    <td><?php echo (int) $h['animal_count']; ?></td>
                    <td class="table-actions">
                        <a class="btn btn-small" href="herders.php?edit=<?php echo (int) $h['herder_id']; ?>">Edit</a>
                        <a class="btn btn-small btn-danger" href="herders.php?delete=<?php echo (int) $h['herder_id']; ?>">Delete</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <p id="herder-table-none" class="empty-message hidden">No herders match your search.</p>
    <?php endif; ?>
</section>
<?php require 'includes/footer.php'; ?>
