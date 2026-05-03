<?php
session_start();
require 'includes/functions.php';
require 'includes/db.php';

$page_title = 'Contact Us';

$success = '';
$error = '';

if ($_POST) {
    $name = sanitize($_POST['name']);
    $email = sanitize($_POST['email']);
    $subject = sanitize($_POST['subject']);
    $message = sanitize($_POST['message']);

    if (empty($name) || empty($email) || empty($subject) || empty($message) || !validate_email($email)) {
        $error = 'Please fill all fields correctly.';
    } else {
        $stmt = $pdo->prepare("INSERT INTO contacts (name, email, subject, message) VALUES (?, ?, ?, ?)");
        if ($stmt->execute([$name, $email, $subject, $message])) {
            $success = 'Thank you! Your message has been sent successfully.';
            $_POST = []; // Clear form
        } else {
            $error = 'Error sending message. Try again.';
        }
    }
}
?>

<?php include 'includes/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <h1 class="text-center mb-5">Contact Us</h1>
        
        <?php if ($success): ?>
            <div class="alert alert-success alert-success-custom"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>

        <div class="row">
            <div class="col-md-8">
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" name="name" class="form-control" required value="<?php echo $_POST['name'] ?? ''; ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" required value="<?php echo $_POST['email'] ?? ''; ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Subject</label>
                        <input type="text" name="subject" class="form-control" required value="<?php echo $_POST['subject'] ?? ''; ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Message</label>
                        <textarea name="message" class="form-control" rows="6" required><?php echo $_POST['message'] ?? ''; ?></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary btn-lg">Send Message</button>
                </form>
            </div>
            <div class="col-md-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h5>Contact Info</h5>
                        <p><i class="bi bi-geo-alt"></i> 123 E-Shop St, Commerce City</p>
                        <p><i class="bi bi-telephone"></i> (123) 456-7890</p>
                        <p><i class="bi bi-envelope"></i> info@eshop.com</p>
                        <hr>
                        <h6>Business Hours</h6>
                        <small>Mon-Fri: 9AM-6PM<br>Sat-Sun: 10AM-4PM</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
