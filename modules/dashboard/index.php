
<?php
$user = Auth::user();

if (!$user) {
    header("Location: /lab11_php_auth/?page=auth/login");
    exit;
}
?>

<h2>Dashboard</h2>

<p>
    Selamat datang,
    <?= htmlspecialchars($user["nama"], ENT_QUOTES, "UTF-8") ?>.
</p>

<p>
    Email:
    <?= htmlspecialchars($user["email"], ENT_QUOTES, "UTF-8") ?>
</p>

<p>
    Role:
    <?= htmlspecialchars($user["role"], ENT_QUOTES, "UTF-8") ?>
</p>

<a href="/lab11_php_auth/?page=auth/logout">Logout</a>
