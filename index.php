<?php
session_start();
require_once 'User.php';
$auth = new User();
$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';

if (isset($_GET['action']) && $_GET['action'] == 'logout') {
    $auth->logout();
    header("Location: index.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['do_reg'])) {
        $auth->register($_POST);
        $msg = "Registration successful! Please login.";
    } elseif (isset($_POST['do_login'])) {
        if (!$auth->login($_POST['u'], $_POST['p'])) $err = "Invalid credentials";
    } elseif (isset($_POST['do_update'])) {
        $auth->update($_POST['n'], $_POST['c'], $_POST['y'], $_POST['i']);
        $msg = "Profile updated successfully!";
    } elseif (isset($_POST['do_del'])) {
        $auth->logout();
        header("Location: index.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>SIS - Student Information System</title>
</head>
<body>
<div class="container">
    <?php if (isset($_SESSION['active_user'])): ?>
        <nav class="nav-panel">
            <div class="nav-links">
                <a href="?page=dashboard" class="<?php echo $page == 'dashboard' ? 'active' : ''; ?>">Dashboard</a>
                <a href="?page=profile" class="<?php echo $page == 'profile' ? 'active' : ''; ?>">Edit Profile</a>
            </div>
            <a href="?action=logout" class="logout-link">Logout</a>
        </nav>
        
        <div class="content">
            <?php if ($page == 'dashboard'): ?>
                <div class="welcome-card">
                    <h2>Welcome, <?php echo $_SESSION['active_user']['name']; ?>!</h2>
                    <p>Current Course: <?php echo $_SESSION['active_user']['course']; ?></p>
                </div>
                <h3>Your Information</h3>
                <p><strong>Year Level:</strong> <?php echo $_SESSION['active_user']['year']; ?></p>
                <p><strong>Contact:</strong> <?php echo $_SESSION['active_user']['contact']; ?></p>
            <?php else: ?>
                <h2>Manage Profile</h2>
                <?php if(isset($msg)) echo "<div class='msg-success'>$msg</div>"; ?>
                <form method="POST">
                    <label>Full Name</label><input type="text" name="n" value="<?php echo $_SESSION['active_user']['name']; ?>">
                    <label>Course</label><input type="text" name="c" value="<?php echo $_SESSION['active_user']['course']; ?>">
                    <label>Year</label><input type="text" name="y" value="<?php echo $_SESSION['active_user']['year']; ?>">
                    <label>Contact</label><input type="text" name="i" value="<?php echo $_SESSION['active_user']['contact']; ?>">
                    <button type="submit" name="do_update" class="btn-primary">Save Changes</button>
                    <button type="submit" name="do_del" class="btn-danger">Delete Account</button>
                </form>
            <?php endif; ?>
        </div>

    <?php else: ?>
        <div class="content">
            <?php if (isset($_GET['reg'])): ?>
                <h2>Create Account</h2>
                <form method="POST">
                    <input type="text" name="username" placeholder="Username" required>
                    <input type="password" name="password" placeholder="Password" required>
                    <input type="text" name="name" placeholder="Full Name" required>
                    <input type="text" name="course" placeholder="Course" required>
                    <input type="text" name="year" placeholder="Year Level" required>
                    <input type="text" name="contact" placeholder="Contact Details" required>
                    <button type="submit" name="do_reg" class="btn-primary">Register</button>
                </form>
                <a href="index.php" class="btn-secondary">Already have an account? Login</a>
            <?php else: ?>
                <h2>Student Login</h2>
                <?php if(isset($msg)) echo "<div class='msg-success'>$msg</div>"; ?>
                <?php if(isset($err)) echo "<div class='msg-error'>$err</div>"; ?>
                <form method="POST">
                    <input type="text" name="u" placeholder="Username" required>
                    <input type="password" name="p" placeholder="Password" required>
                    <button type="submit" name="do_login" class="btn-primary">Login</button>
                </form>
                <a href="?reg=1" class="btn-secondary">New student? Create profile</a>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>
</body>
</html>
