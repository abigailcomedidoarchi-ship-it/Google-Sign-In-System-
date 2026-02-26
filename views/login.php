<?php include 'views/templates/header.php'; ?>

<h2>Login</h2>

<?php if (!empty($message)) echo "<p class='message'>$message</p>"; ?>

<form method="POST">
    <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token']; ?>">
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit">Login</button>
</form>

<hr>

<a href="index.php?action=google">
    <button type="button" style="background:#4285F4;color:white;padding:10px;border:none;">
        Sign in with Google
    </button>
</a>

<p><a href="index.php?action=register">Create Account</a></p>

<?php include 'views/templates/footer.php'; ?>