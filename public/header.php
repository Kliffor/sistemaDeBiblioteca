<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>EEEFM Joseph Stalin Romano - Sistema de Biblioteca</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="topbar">
    <div class="logo">LibraryHub</div>
    <?php if (isset($_SESSION['user_name'])): ?>
    <nav class="nav">
        <a href="dashboard.php">Dashboard</a>
        <a href="books.php">Livros</a>
        <a href="readers.php">Leitores</a>
        <a href="loans.php">Empréstimos</a>
        <a href="users.php">Usuários</a>
        <a href="logout.php" class="logout">Sair (<?php echo htmlspecialchars($_SESSION['user_name']); ?>)</a>
    </nav>
    <?php endif; ?>
</header>
<main class="container">
