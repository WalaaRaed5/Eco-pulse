<?php if (isset($_SESSION["user_id"])): ?>
    <div class="account">
        <span>Hi, <?php echo htmlspecialchars($_SESSION["user_name"]); ?></span>
        <a href="logout.php" class="nav-login login">Logout</a>
    </div>
<?php else: ?>
    <a href="login2.php" class="nav-login login">Login</a>
<?php endif; ?>
