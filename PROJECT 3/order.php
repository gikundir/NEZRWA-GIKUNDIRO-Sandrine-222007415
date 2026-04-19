<?php
include 'db.php';
$message = '';
$error = '';
$values = [
    'full_name' => '',
    'email' => '',
    'phone' => '',
    'menu_item' => '',
    'address' => '',
    'order_date' => ''
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $values['full_name'] = trim($_POST['full_name'] ?? '');
    $values['email'] = trim($_POST['email'] ?? '');
    $values['phone'] = trim($_POST['phone'] ?? '');
    $values['menu_item'] = trim($_POST['menu_item'] ?? '');
    $values['address'] = trim($_POST['address'] ?? '');
    $values['order_date'] = trim($_POST['order_date'] ?? '');

    if (empty($values['full_name']) || empty($values['email']) || empty($values['phone']) || empty($values['menu_item']) || empty($values['address']) || empty($values['order_date'])) {
        $error = 'Please complete all fields before submitting your order.';
    } else {
        $stmt = $conn->prepare('INSERT INTO orders (full_name, email, phone, menu_item, address, order_date) VALUES (?, ?, ?, ?, ?, ?)');
        if ($stmt) {
            $stmt->bind_param('ssssss', $values['full_name'], $values['email'], $values['phone'], $values['menu_item'], $values['address'], $values['order_date']);
            if ($stmt->execute()) {
                $message = 'Thank you! Your order has been received successfully.';
                $values = array_fill_keys(array_keys($values), '');
            } else {
                $error = 'Unable to place order at this moment. Please try again later.';
            }
            $stmt->close();
        } else {
            $error = 'Database error: failed to prepare order query.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Order - GIKUNDIRO Hotel</title>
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
            <h2>Place Your Order</h2>
            <p>Fill out your details and select a menu item. We will process your order into the hotel database.</p>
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
            <form id="order-form" method="post" action="order.php">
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
                    <label for="menu_item">Select Menu</label>
                    <select id="menu_item" name="menu_item" required>
                        <option value="">Choose an item</option>
                        <option value="Grilled Tilapia" <?php echo $values['menu_item']==='Grilled Tilapia' ? 'selected': ''; ?>>Grilled Tilapia</option>
                        <option value="Fish Curry" <?php echo $values['menu_item']==='Fish Curry' ? 'selected': ''; ?>>Fish Curry</option>
                        <option value="Fish & Chips" <?php echo $values['menu_item']==='Fish & Chips' ? 'selected': ''; ?>>Fish & Chips</option>
                        <option value="Passion Fruit Juice" <?php echo $values['menu_item']==='Passion Fruit Juice' ? 'selected': ''; ?>>Passion Fruit Juice</option>
                        <option value="Mango Juice" <?php echo $values['menu_item']==='Mango Juice' ? 'selected': ''; ?>>Mango Juice</option>
                        <option value="Fresh Lemonade" <?php echo $values['menu_item']==='Fresh Lemonade' ? 'selected': ''; ?>>Fresh Lemonade</option>
                        <option value="Mineral Water" <?php echo $values['menu_item']==='Mineral Water' ? 'selected': ''; ?>>Mineral Water</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="address">Address</label>
                    <textarea id="address" name="address" required><?php echo htmlspecialchars($values['address']); ?></textarea>
                </div>
                <div class="form-group">
                    <label for="order_date">Date</label>
                    <input type="date" id="order_date" name="order_date" value="<?php echo htmlspecialchars($values['order_date']); ?>" required />
                </div>
                <button type="submit">Submit Order</button>
            </form>
        </div>
    </main>

    <footer>
        <p>&copy; <span id="year"></span> GIKUNDIRO Hotel. All rights reserved.</p>
    </footer>
    <script src="script.js"></script>
</body>
</html>
