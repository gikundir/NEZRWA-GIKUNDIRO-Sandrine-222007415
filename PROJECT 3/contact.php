<?php
include 'db.php';
$message = '';
$error = '';
$values = [
    'full_name' => '',
    'email' => '',
    'phone' => '',
    'location' => '',
    'message_text' => ''
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $values['full_name'] = trim($_POST['full_name'] ?? '');
    $values['email'] = trim($_POST['email'] ?? '');
    $values['phone'] = trim($_POST['phone'] ?? '');
    $values['location'] = trim($_POST['location'] ?? '');
    $values['message_text'] = trim($_POST['message_text'] ?? '');

    if (empty($values['full_name']) || empty($values['email']) || empty($values['phone']) || empty($values['location']) || empty($values['message_text'])) {
        $error = 'Please complete all fields before sending your message.';
    } else {
        $stmt = $conn->prepare('INSERT INTO contacts (full_name, email, phone, location, message) VALUES (?, ?, ?, ?, ?)');
        if ($stmt) {
            $stmt->bind_param('sssss', $values['full_name'], $values['email'], $values['phone'], $values['location'], $values['message_text']);
            if ($stmt->execute()) {
                $message = 'Thank you! Your message has been sent successfully.';
                $values = array_fill_keys(array_keys($values), '');
            } else {
                $error = 'Unable to send message at this moment. Please try again later.';
            }
            $stmt->close();
        } else {
            $error = 'Database error: failed to prepare contact query.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Contact Us - GIKUNDIRO Hotel</title>
    <link rel="stylesheet" href="styles.css" />
</head>
<body>
    <nav class="navbar">
        <a class="brand" href="index.html">GIKUNDIRO Hotel</a>
        <ul>
            <li><a href="index.html">Home</a></li>
            <li><a href="about.html">About Us</a></li>
            <li><a href="menu.html">Menu</a></li>
            <li><a href="order.php">Order</a></li>
            <li><a href="gallery.html">Gallery</a></li>
            <li><a href="contact.php">Contact Us</a></li>
            <li><a href="login.php">Login</a></li>
        </ul>
    </nav>

    <main>
        <section class="section-title">
            <h2>Contact Us</h2>
            <p>Send us a message and we will get back to you as soon as possible.</p>
        </section>

        <div class="form-card card">
            <?php if ($message): ?>
                <div class="alert"><?php echo htmlspecialchars($message); ?></div>
            <?php endif; ?>
            <?php if ($error): ?>
                <div class="alert" style="background:#fce5e5; color:#900; border-color:#f1c0c0;">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>
            <form id="contact-form" method="post" action="contact.php">
                <div class="form-group">
                    <label for="full_name">Full Name</label>
                    <input type="text" id="full_name" name="full_name" value="<?php echo htmlspecialchars($values['full_name']); ?>" required />
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($values['email']); ?>" required />
                </div>
                <div class="form-group">
                    <label for="phone">Phone</label>
                    <input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($values['phone']); ?>" required />
                </div>
                <div class="form-group">
                    <label for="location">Location</label>
                    <input type="text" id="location" name="location" value="<?php echo htmlspecialchars($values['location']); ?>" required />
                </div>
                <div class="form-group">
                    <label for="message_text">Message</label>
                    <textarea id="message_text" name="message_text" required><?php echo htmlspecialchars($values['message_text']); ?></textarea>
                </div>
                <button type="submit">Send Message</button>
            </form>
        </div>
    </main>

    <footer>
        <p>&copy; <span id="year"></span> GIKUNDIRO Hotel. All rights reserved.</p>
    </footer>
    <script src="script.js"></script>
</body>
</html>
