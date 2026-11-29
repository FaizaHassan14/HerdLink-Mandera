<?php
// HerdLink Mandera — contact page. Simple form, no database needed.
// Fields are checked live in js/main.js and again here on the server.
$page_title = 'Contact';

$errors = [];
$success = '';
$values = ['name' => '', 'email' => '', 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send_message'])) {
    $values['name'] = trim($_POST['name'] ?? '');
    $values['email'] = trim($_POST['email'] ?? '');
    $values['message'] = trim($_POST['message'] ?? '');

    if (strlen($values['name']) < 3) {
        $errors['name'] = 'Your name is required (at least 3 characters).';
    }
    if ($values['email'] === '') {
        $errors['email'] = 'Email address is required.';
    } elseif (!filter_var($values['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Enter a valid email address.';
    }
    if (strlen($values['message']) < 10) {
        $errors['message'] = 'Your message is required (at least 10 characters).';
    }

    if (empty($errors)) {
        $success = 'Thank you, ' . htmlspecialchars($values['name']) . '. Your message has been received — the HerdLink team will get back to you.';
        $values = ['name' => '', 'email' => '', 'message' => ''];
    }
}

require 'includes/header.php';
?>
<h1>Contact HerdLink Mandera</h1>
<p>Questions about the site, your herd records, or a grazing route? Send us a message.</p>

<?php if ($success !== ''): ?>
    <p class="success"><?php echo $success; ?></p>
<?php endif; ?>

<section class="card">
    <h2>Send a message</h2>
    <form method="post" action="contact.php" novalidate>
        <div>
            <label for="name">Your name</label>
            <input type="text" name="name" id="name" data-validate="required" value="<?php echo htmlspecialchars($values['name']); ?>" placeholder="e.g. Ahmed Mohamed Hassan">
            <span class="error"><?php echo htmlspecialchars($errors['name'] ?? ''); ?></span>
        </div>
        <div>
            <label for="email">Email address</label>
            <input type="email" name="email" id="email" data-validate="required email" value="<?php echo htmlspecialchars($values['email']); ?>" placeholder="e.g. ahmed@example.com">
            <span class="error"><?php echo htmlspecialchars($errors['email'] ?? ''); ?></span>
        </div>
        <div>
            <label for="message">Message</label>
            <textarea name="message" id="message" data-validate="required"><?php echo htmlspecialchars($values['message']); ?></textarea>
            <span class="error"><?php echo htmlspecialchars($errors['message'] ?? ''); ?></span>
        </div>
        <p>
            <button class="btn" type="submit" name="send_message" value="1">Send message</button>
        </p>
    </form>
</section>

<section class="card">
    <h2>Where we are</h2>
    <p><strong>HerdLink Mandera</strong><br>
       Mandera Town, Mandera County, Kenya</p>
    <p class="muted">This is a student project for DBT 1305. Messages sent here are shown as received on this page; they are not stored in the database.</p>
</section>
<?php require 'includes/footer.php'; ?>
