<?php
declare(strict_types=1);

/**
 * ITCS333 A4 starter — contact form.
 * Requirements (see README rubric):
 *   - GET: render the form
 *   - POST: validate name (required, 2-60 chars), email (valid), message (required, 10-1000 chars)
 *   - invalid POST: re-render with inline errors + repopulated fields (200)
 *   - valid POST: redirect (302/303) to a success page (PRG)
 *   - escape all output with htmlspecialchars
 */

require_once __DIR__ . '/../src/validate.php';

$name = "";
$email = "";
$message = "";
$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if (!validate_required($name) || !validate_length($name, 2, 60)) {
        $errors['name'] = "Name is required (2-60 characters)";
    }
    if (!validate_email($email)) {
        $errors['email'] = "Invalid email";
    }
    if (!validate_required($message) || !validate_length($message, 10, 1000)) {
        $errors['message'] = "Message is required (10-1000 characters)";
    }

    // no errors -> redirect (PRG)
    if (empty($errors)) {
        header("Location: index.php?success=1");
        exit();
    }
}

if (isset($_GET['success'])) {
    $success = true;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Contact Us</title>
  <style>
    .error { color: red; }
    .success { color: green; }
  </style>
</head>
<body>
  <h1>Contact Us</h1>

  <?php if ($success) { ?>
    <p class="success">Message sent successfully!</p>
  <?php } ?>

  <form method="post" action="index.php">
    <label>Name <input type="text" name="name" value="<?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?>"></label>
    <?php if (isset($errors['name'])) { ?>
      <span class="error"><?php echo htmlspecialchars($errors['name'], ENT_QUOTES, 'UTF-8'); ?></span>
    <?php } ?>
    <br>

    <label>Email <input type="email" name="email" value="<?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>"></label>
    <?php if (isset($errors['email'])) { ?>
      <span class="error"><?php echo htmlspecialchars($errors['email'], ENT_QUOTES, 'UTF-8'); ?></span>
    <?php } ?>
    <br>

    <label>Message <textarea name="message"><?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?></textarea></label>
    <?php if (isset($errors['message'])) { ?>
      <span class="error"><?php echo htmlspecialchars($errors['message'], ENT_QUOTES, 'UTF-8'); ?></span>
    <?php } ?>
    <br>

    <button type="submit">Send</button>
  </form>
</body>
</html>
