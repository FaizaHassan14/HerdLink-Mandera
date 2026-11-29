<?php
// HerdLink Mandera — Animals CRUD. Owned by Faiza Hassan Aden.
// List from the database, add, edit and delete — every query prepared,
// every field re-checked on the server, error shown beside the field.
require_once 'includes/db.php';
$page_title = 'Animals';

$errors = [];
$success = '';
$values = [
    'herder_id' => '', 'tag_no' => '', 'species' => '', 'breed' => '',
    'age_years' => '', 'sex' => '', 'health_status' => '', 'value_kes' => '',
];
$editing = false;
$edit_id = 0;
$confirm_delete = null;

$species_list = ['Camel', 'Cattle', 'Goat', 'Sheep'];
$sex_list = ['Female', 'Male'];
$health_list = ['Healthy', 'Sick', 'Under treatment', 'Quarantined'];

// --- Delete: step 1, show the confirm panel (GET ?delete=id) ---
if (isset($_GET['delete'])) {
    $delete_id = (int) $_GET['delete'];
    $stmt = $conn->prepare('SELECT animal_id, tag_no, species FROM animals WHERE animal_id = ?');
    $stmt->bind_param('i', $delete_id);
    $stmt->execute();
    $confirm_delete = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}

// --- Delete: step 2, confirmed by POST ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_delete'])) {
    $delete_id = (int) $_POST['animal_id'];
    $stmt = $conn->prepare('DELETE FROM animals WHERE animal_id = ?');
    $stmt->bind_param('i', $delete_id);
    $stmt->execute();
    $stmt->close();
    header('Location: animals.php?deleted=1');
    exit;
}

// --- Edit: prefill the form (GET ?edit=id) ---
if (isset($_GET['edit'])) {
    $edit_id = (int) $_GET['edit'];
    $stmt = $conn->prepare('SELECT herder_id, tag_no, species, breed, age_years, sex, health_status, value_kes FROM animals WHERE animal_id = ?');
    $stmt->bind_param('i', $edit_id);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    if ($row) {
        $editing = true;
        $values = $row;
    } else {
        $errors['general'] = 'That animal was not found.';
    }
}

// --- Add / Update: POST ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_animal'])) {
    $editing = !empty($_POST['animal_id']);
    $edit_id = $editing ? (int) $_POST['animal_id'] : 0;
    $values['herder_id'] = trim($_POST['herder_id'] ?? '');
    $values['tag_no'] = trim($_POST['tag_no'] ?? '');
    $values['species'] = trim($_POST['species'] ?? '');
    $values['breed'] = trim($_POST['breed'] ?? '');
    $values['age_years'] = trim($_POST['age_years'] ?? '');
    $values['sex'] = trim($_POST['sex'] ?? '');
    $values['health_status'] = trim($_POST['health_status'] ?? '');
    $values['value_kes'] = trim($_POST['value_kes'] ?? '');

    // Server-side checks, one message per field.
    if ($values['herder_id'] === '' || !ctype_digit($values['herder_id'])) {
        $errors['herder_id'] = 'Choose the herder who owns this animal.';
    }
    if ($values['tag_no'] === '') {
        $errors['tag_no'] = 'Tag number is required.';
    } elseif (!preg_match('/^[A-Za-z0-9-]{3,20}$/', $values['tag_no'])) {
        $errors['tag_no'] = 'Tag number: letters, numbers and hyphens only, 3–20 characters.';
    }
    if (!in_array($values['species'], $species_list, true)) {
        $errors['species'] = 'Choose a species: Camel, Cattle, Goat or Sheep.';
    }
    if ($values['breed'] === '') {
        $errors['breed'] = 'Breed is required.';
    }
    if ($values['age_years'] === '' || !ctype_digit($values['age_years']) || (int) $values['age_years'] > 40) {
        $errors['age_years'] = 'Age must be a whole number from 0 to 40 years.';
    }
    if (!in_array($values['sex'], $sex_list, true)) {
        $errors['sex'] = 'Choose Female or Male.';
    }
    if (!in_array($values['health_status'], $health_list, true)) {
        $errors['health_status'] = 'Choose a health status.';
    }
    if ($values['value_kes'] === '' || !ctype_digit($values['value_kes']) || (int) $values['value_kes'] <= 0) {
        $errors['value_kes'] = 'Value must be a whole number of shillings greater than 0.';
    }

    // Tag number must be unique (on edit, ignore this animal itself).
    if (empty($errors['tag_no'])) {
        $stmt = $conn->prepare('SELECT animal_id FROM animals WHERE tag_no = ? AND animal_id <> ?');
        $stmt->bind_param('si', $values['tag_no'], $edit_id);
        $stmt->execute();
        if ($stmt->get_result()->fetch_assoc()) {
            $errors['tag_no'] = 'That tag number is already used. Use a different one.';
        }
        $stmt->close();
    }

    if (empty($errors)) {
        $herder_id = (int) $values['herder_id'];
        $age = (int) $values['age_years'];
        $value = (int) $values['value_kes'];
        if ($editing) {
            $stmt = $conn->prepare('UPDATE animals SET herder_id = ?, tag_no = ?, species = ?, breed = ?, age_years = ?, sex = ?, health_status = ?, value_kes = ? WHERE animal_id = ?');
            $stmt->bind_param('isssissii', $herder_id, $values['tag_no'], $values['species'], $values['breed'], $age, $values['sex'], $values['health_status'], $value, $edit_id);
            $stmt->execute();
            $stmt->close();
            header('Location: animals.php?updated=1');
            exit;
        } else {
            $stmt = $conn->prepare('INSERT INTO animals (herder_id, tag_no, species, breed, age_years, sex, health_status, value_kes) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
            $stmt->bind_param('isssissi', $herder_id, $values['tag_no'], $values['species'], $values['breed'], $age, $values['sex'], $values['health_status'], $value);
            $stmt->execute();
            $stmt->close();
            header('Location: animals.php?added=1');
            exit;
        }
    }
}

if (isset($_GET['added'])) { $success = 'Animal added.'; }
if (isset($_GET['updated'])) { $success = 'Animal updated.'; }
if (isset($_GET['deleted'])) { $success = 'Animal deleted.'; }

// Herders for the owner dropdown.
$herders = [];
$stmt = $conn->prepare('SELECT herder_id, full_name FROM herders ORDER BY full_name');
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) { $herders[] = $row; }
$stmt->close();

// The list: animals joined to their herder (foreign key).
$animals = [];
$stmt = $conn->prepare('SELECT a.animal_id, a.tag_no, a.species, a.breed, a.age_years, a.sex, a.health_status, a.value_kes, h.full_name AS herder_name FROM animals a JOIN herders h ON a.herder_id = h.herder_id ORDER BY a.animal_id');
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) { $animals[] = $row; }
$stmt->close();

require 'includes/header.php';
?>
<h1>Animals</h1>
<p>Every animal in the herd, by tag number. Add a new animal, edit one, or delete one — all from this page.</p>

<?php if ($success !== ''): ?>
    <p class="success"><?php echo htmlspecialchars($success); ?></p>
<?php endif; ?>
<?php if (!empty($errors['general'])): ?>
    <p class="error"><?php echo htmlspecialchars($errors['general']); ?></p>
<?php endif; ?>

<?php if ($confirm_delete): ?>
<section class="card">
    <h2>Delete this animal?</h2>
    <p>Are you sure you want to delete <strong><?php echo htmlspecialchars($confirm_delete['tag_no']); ?></strong>
       (<?php echo htmlspecialchars($confirm_delete['species']); ?>)? This cannot be undone.</p>
    <form method="post" action="animals.php" class="inline-form">
        <input type="hidden" name="animal_id" value="<?php echo (int) $confirm_delete['animal_id']; ?>">
        <button class="btn btn-danger" type="submit" name="confirm_delete" value="1">Yes, delete it</button>
    </form>
    <a class="btn btn-secondary" href="animals.php">No, keep it</a>
</section>
<?php endif; ?>

<section class="card">
    <h2><?php echo $editing ? 'Edit animal' : 'Add an animal'; ?></h2>
    <form method="post" action="animals.php" novalidate>
        <?php if ($editing): ?>
            <input type="hidden" name="animal_id" value="<?php echo $edit_id; ?>">
        <?php endif; ?>
        <div class="form-row">
            <div>
                <label for="herder_id">Herder (owner)</label>
                <select name="herder_id" id="herder_id" data-validate="required">
                    <option value="">— Choose a herder —</option>
                    <?php foreach ($herders as $h): ?>
                        <option value="<?php echo (int) $h['herder_id']; ?>"<?php echo ((string) $h['herder_id'] === (string) $values['herder_id']) ? ' selected' : ''; ?>><?php echo htmlspecialchars($h['full_name']); ?></option>
                    <?php endforeach; ?>
                </select>
                <span class="error"><?php echo htmlspecialchars($errors['herder_id'] ?? ''); ?></span>
            </div>
            <div>
                <label for="tag_no">Tag number</label>
                <input type="text" name="tag_no" id="tag_no" data-validate="required tag" value="<?php echo htmlspecialchars($values['tag_no']); ?>" placeholder="e.g. HL-015">
                <span class="error"><?php echo htmlspecialchars($errors['tag_no'] ?? ''); ?></span>
            </div>
        </div>
        <div class="form-row">
            <div>
                <label for="species">Species</label>
                <select name="species" id="species" data-validate="required">
                    <option value="">— Choose a species —</option>
                    <?php foreach ($species_list as $s): ?>
                        <option value="<?php echo $s; ?>"<?php echo ($values['species'] === $s) ? ' selected' : ''; ?>><?php echo $s; ?></option>
                    <?php endforeach; ?>
                </select>
                <span class="error"><?php echo htmlspecialchars($errors['species'] ?? ''); ?></span>
            </div>
            <div>
                <label for="breed">Breed</label>
                <input type="text" name="breed" id="breed" data-validate="required" value="<?php echo htmlspecialchars($values['breed']); ?>" placeholder="e.g. Somali Camel">
                <span class="error"><?php echo htmlspecialchars($errors['breed'] ?? ''); ?></span>
            </div>
        </div>
        <div class="form-row">
            <div>
                <label for="age_years">Age (years)</label>
                <input type="number" name="age_years" id="age_years" data-validate="required" min="0" max="40" value="<?php echo htmlspecialchars($values['age_years']); ?>">
                <span class="error"><?php echo htmlspecialchars($errors['age_years'] ?? ''); ?></span>
            </div>
            <div>
                <label for="sex">Sex</label>
                <select name="sex" id="sex" data-validate="required">
                    <option value="">— Choose —</option>
                    <?php foreach ($sex_list as $s): ?>
                        <option value="<?php echo $s; ?>"<?php echo ($values['sex'] === $s) ? ' selected' : ''; ?>><?php echo $s; ?></option>
                    <?php endforeach; ?>
                </select>
                <span class="error"><?php echo htmlspecialchars($errors['sex'] ?? ''); ?></span>
            </div>
        </div>
        <div class="form-row">
            <div>
                <label for="health_status">Health status</label>
                <select name="health_status" id="health_status" data-validate="required">
                    <option value="">— Choose —</option>
                    <?php foreach ($health_list as $s): ?>
                        <option value="<?php echo $s; ?>"<?php echo ($values['health_status'] === $s) ? ' selected' : ''; ?>><?php echo $s; ?></option>
                    <?php endforeach; ?>
                </select>
                <span class="error"><?php echo htmlspecialchars($errors['health_status'] ?? ''); ?></span>
            </div>
            <div>
                <label for="value_kes">Value (KES)</label>
                <input type="number" name="value_kes" id="value_kes" data-validate="required positive" min="1" value="<?php echo htmlspecialchars($values['value_kes']); ?>" placeholder="e.g. 85000">
                <span class="error"><?php echo htmlspecialchars($errors['value_kes'] ?? ''); ?></span>
            </div>
        </div>
        <p>
            <button class="btn" type="submit" name="save_animal" value="1"><?php echo $editing ? 'Save changes' : 'Add animal'; ?></button>
            <?php if ($editing): ?><a class="btn btn-secondary" href="animals.php">Cancel edit</a><?php endif; ?>
        </p>
    </form>
</section>

<section class="card">
    <h2>Herd value calculator</h2>
    <p>Work out what a group of animals is worth as the numbers change.</p>
    <div class="form-row">
        <div>
            <label for="calc-count">Number of animals</label>
            <input type="number" id="calc-count" min="0" value="10">
        </div>
        <div>
            <label for="calc-price">Average price per animal (KES)</label>
            <input type="number" id="calc-price" min="0" value="50000">
        </div>
    </div>
    <p id="calc-total" class="stat-number">Enter a number of animals and an average price.</p>
</section>

<section>
    <h2>All animals (<?php echo count($animals); ?>)</h2>
    <div class="search-box">
        <label for="animal-search">Search the list</label>
        <input type="text" class="search-input" id="animal-search" data-target="animal-table" placeholder="Type a tag, species, breed or herder…">
    </div>
    <?php if (empty($animals)): ?>
        <p class="empty-message">No animals yet. Add the first animal using the form above.</p>
    <?php else: ?>
    <div class="table-wrap">
        <table id="animal-table">
            <thead>
                <tr><th>Tag</th><th>Species</th><th>Breed</th><th>Age</th><th>Sex</th><th>Health</th><th>Value (KES)</th><th>Herder</th><th>Actions</th></tr>
            </thead>
            <tbody>
                <?php foreach ($animals as $a): ?>
                <tr>
                    <td><?php echo htmlspecialchars($a['tag_no']); ?></td>
                    <td><?php echo htmlspecialchars($a['species']); ?></td>
                    <td><?php echo htmlspecialchars($a['breed']); ?></td>
                    <td><?php echo (int) $a['age_years']; ?></td>
                    <td><?php echo htmlspecialchars($a['sex']); ?></td>
                    <td><?php echo htmlspecialchars($a['health_status']); ?></td>
                    <td><?php echo number_format((int) $a['value_kes']); ?></td>
                    <td><?php echo htmlspecialchars($a['herder_name']); ?></td>
                    <td class="table-actions">
                        <a class="btn btn-small" href="animals.php?edit=<?php echo (int) $a['animal_id']; ?>">Edit</a>
                        <a class="btn btn-small btn-danger" href="animals.php?delete=<?php echo (int) $a['animal_id']; ?>">Delete</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <p id="animal-table-none" class="empty-message hidden">No animals match your search.</p>
    <?php endif; ?>
</section>
<?php require 'includes/footer.php'; ?>
