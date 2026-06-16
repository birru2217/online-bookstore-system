<?php
$pageTitle = 'Contact';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../includes/functions.php';
$messageSent = false;
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_require();
    $name = clean_string($_POST['name'] ?? '', 100);
    $email = clean_string($_POST['email'] ?? '', 190);
    $subject = clean_string($_POST['subject'] ?? '', 150);
    $message = clean_string($_POST['message'] ?? '', 3000);

    if ($name === '' || $email === '' || $subject === '' || $message === '') {
        $errors[] = 'Please fill in all required fields.';
    } elseif (!valid_email($email)) {
        $errors[] = 'Enter a valid email address.';
    }

    if (empty($errors)) {
        $messageSent = true;
        flash_set('success', 'Your message was sent successfully. We will contact you soon.');
        // In a production system, integrate with email or ticketing here.
    } else {
        flash_set('error', implode(' ', $errors));
    }
}
require_once __DIR__ . '/../includes/header.php';
?>
<section class="hero" style="background:linear-gradient(135deg, rgba(139,92,246,0.16), rgba(59,130,246,0.16));">
  <h1>Contact Us</h1>
  <p>Have a question or need help? Send us a message and our bookstore support team will respond promptly.</p>
</section>
<div class="section-title"><h2>Get in Touch</h2></div>
<div class="grid">
  <div class="card" style="padding:1.75rem;">
    <h3>Contact details</h3>
    <p>Reach out to our store with any inquiries about orders, books, or platform features.</p>
    <p><strong>Address</strong><br>Bule Hora<br>Ethiopia</p>
    <p><strong>Phone</strong><br><a href="tel:+1234567890" style="color:var(--accent);text-decoration:none;">+251 988 975 863</a></p>
    <p><strong>Email</strong><br><a href="mailto:gemedakefa@gmail.com" style="color:var(--accent);text-decoration:none;">gemedakefa@gmail.com</a></p>
  </div>
  <div class="card" style="padding:1.75rem;">
    <h3>Send us a message</h3>
    <form method="post" action="<?= e(SITE_URL) ?>/contact.php" data-validate>
      <?php csrf_field(); ?>
      <label>Full Name
        <input type="text" name="name" autocomplete="off" required value="<?= e($_POST['name'] ?? '') ?>">
      </label>
      <label>Email
        <input type="email" name="email" autocomplete="off" required value="<?= e($_POST['email'] ?? '') ?>">
      </label>
      <label>Subject
        <input type="text" name="subject" autocomplete="off" required value="<?= e($_POST['subject'] ?? '') ?>">
      </label>
      <label>Message
        <textarea name="message" autocomplete="off" required rows="6"><?= e($_POST['message'] ?? '') ?></textarea>
      </label>
      <button type="submit" class="btn" style="margin-top:1rem;">Send Message</button>
    </form>
  </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php';
