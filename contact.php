<?php
session_start();
require_once 'config/db.php';
$pageTitle = 'Contact';

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim($_POST['name'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $phone   = trim($_POST['phone'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name === '') $errors[] = 'Please enter your name.';
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Please enter a valid email address.';
    if ($message === '') $errors[] = 'Please enter a message.';

    if (!$errors) {
        $stmt = $pdo->prepare("INSERT INTO contact_messages (name, email, phone, message) VALUES (?, ?, ?, ?)");
        $stmt->execute([$name, $email, $phone, $message]);
        $success = true;
        // Clear fields after a successful submit
        $name = $email = $phone = $message = '';
    }
}

include 'includes/header.php';
?>

<section class="hero" style="padding:64px 0;">
  <div class="wrap" style="grid-template-columns:1fr;">
    <span class="eyebrow">Get In Touch</span>
    <h1>Book a Repair or Ask a Question</h1>
    <p class="lead">Send us the details and we'll get back to you within one business day.</p>
  </div>
</section>

<section>
  <div class="wrap contact-grid">
    <div class="form-card">
      <?php if ($success): ?>
        <div class="alert alert-success">Thanks! Your message has been sent — we'll be in touch soon.</div>
      <?php endif; ?>
      <?php if ($errors): ?>
        <div class="alert alert-error">
          <?php foreach ($errors as $e): ?><div><?= htmlspecialchars($e) ?></div><?php endforeach; ?>
        </div>
      <?php endif; ?>

      <form method="POST" id="contactForm" novalidate>
        <label for="name">Name *</label>
        <input type="text" id="name" name="name" value="<?= htmlspecialchars($name ?? '') ?>" required>

        <label for="email">Email *</label>
        <input type="email" id="email" name="email" value="<?= htmlspecialchars($email ?? '') ?>" required>

        <label for="phone">Phone</label>
        <input type="tel" id="phone" name="phone" value="<?= htmlspecialchars($phone ?? '') ?>">

        <label for="message">Message *</label>
        <textarea id="message" name="message" required><?= htmlspecialchars($message ?? '') ?></textarea>

        <div class="form-actions">
          <button type="submit" class="btn btn-primary">Send Message</button>
        </div>
      </form>
    </div>

    <div>
      <h3>Visit the Shop</h3>
      <p style="margin-top:10px;color:#4b4f53;">412 Wrench Street<br>Riverbend, IL 62201</p>
      <h3 style="margin-top:24px;">Call or Email</h3>
      <p style="margin-top:10px;color:#4b4f53;">(555) 019-2837<br>hello@gearandgrit.example</p>
      <h3 style="margin-top:24px;">Hours</h3>
      <p style="margin-top:10px;color:#4b4f53;">Mon–Fri: 9am – 6pm<br>Sat: 10am – 4pm<br>Sun: Closed</p>
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
