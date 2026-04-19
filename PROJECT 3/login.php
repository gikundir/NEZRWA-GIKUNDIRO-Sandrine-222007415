<?php
include 'db.php';
$error = '';
$loggedIn = isset($_SESSION['user']);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$loggedIn) {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (empty($username) || empty($password)) {
        $error = 'Please enter both username and password.';
    } else {
        $stmt = $conn->prepare('SELECT password_hash FROM users WHERE username = ? LIMIT 1');
        if ($stmt) {
            $stmt->bind_param('s', $username);
            $stmt->execute();
            $stmt->bind_result($password_hash);
            if ($stmt->fetch()) {
                if (hash('sha256', $password) === $password_hash) {
                    $_SESSION['user'] = $username;
                    $loggedIn = true;
                } else {
                    $error = 'Invalid username or password.';
                }
            } else {
                $error = 'Invalid username or password.';
            }
            $stmt->close();
        } else {
            $error = 'Login failed: database error.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login - GIKUNDIRO Hotel</title>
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
            <?php if ($loggedIn): ?>
                <li><a href="logout.php">Logout</a></li>
            <?php else: ?>
                <li><a href="login.php">Login</a></li>
            <?php endif; ?>
        </ul>
    </nav>

    <main>
        <section class="section-title">
            <h2><?php echo $loggedIn ? 'Customer Orders & Messages' : 'Admin Login'; ?></h2>
            <p><?php echo $loggedIn ? 'Welcome back. View order records and contact messages below.' : 'Please login to view customer order information.'; ?></p>
        </section>

        <?php if (!$loggedIn): ?>
            <div class="form-card card">
                <?php if ($error): ?>
                    <div class="alert" style="background:#fce5e5; color:#900; border-color:#f1c0c0;">
                        <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>
                <form method="post" action="login.php">
                    <div class="form-group">
                        <label for="username">Username</label>
                        <input type="text" id="username" name="username" required />
                    </div>
                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" required />
                    </div>
                    <button type="submit">Login</button>
                </form>
            </div>
        <?php else: ?>
            <div class="card">
                <h3>Recent Orders</h3>
                <table class="menu-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Full Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Menu</th>
                            <th>Order Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $orderStmt = $conn->prepare('SELECT id, full_name, email, phone, menu_item, order_date FROM orders ORDER BY created_at DESC');
                        if ($orderStmt && $orderStmt->execute()) {
                            $orderStmt->bind_result($id, $full_name, $email, $phone, $menu_item, $order_date);
                            while ($orderStmt->fetch()):
                        ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($id); ?></td>
                                    <td><?php echo htmlspecialchars($full_name); ?></td>
                                    <td><?php echo htmlspecialchars($email); ?></td>
                                    <td><?php echo htmlspecialchars($phone); ?></td>
                                    <td><?php echo htmlspecialchars($menu_item); ?></td>
                                    <td><?php echo htmlspecialchars($order_date); ?></td>
                                </tr>
                        <?php
                            endwhile;
                            $orderStmt->close();
                        } else {
                            echo '<tr><td colspan="6">No orders available yet.</td></tr>';
                        }
                        ?>
                    </tbody>
                </table>
            </div>
            <div class="card" style="margin-top:1.5rem;">
                <h3>Contact Messages</h3>
                <table class="menu-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Full Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Location</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $contactStmt = $conn->prepare('SELECT id, full_name, email, phone, location FROM contacts ORDER BY created_at DESC');
                        if ($contactStmt && $contactStmt->execute()) {
                            $contactStmt->bind_result($cid, $cname, $cemail, $cphone, $clocation);
                            while ($contactStmt->fetch()):
                        ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($cid); ?></td>
                                    <td><?php echo htmlspecialchars($cname); ?></td>
                                    <td><?php echo htmlspecialchars($cemail); ?></td>
                                    <td><?php echo htmlspecialchars($cphone); ?></td>
                                    <td><?php echo htmlspecialchars($clocation); ?></td>
                                </tr>
                        <?php
                            endwhile;
                            $contactStmt->close();
                        } else {
                            echo '<tr><td colspan="5">No contact messages yet.</td></tr>';
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </main>

    <footer>
        <p>&copy; <span id="year"></span> GIKUNDIRO Hotel. All rights reserved.</p>
    </footer>
    <script src="script.js"></script>
</body>
</html>
