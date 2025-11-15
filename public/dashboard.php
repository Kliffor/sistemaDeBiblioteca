<?php
require_once 'config.php';
require_once 'auth.php';
require_login();

// Contagens simples para o dashboard
$totalBooks = $pdo->query('SELECT COUNT(*) FROM books')->fetchColumn();
$totalReaders = $pdo->query('SELECT COUNT(*) FROM readers')->fetchColumn();
$openLoans = $pdo->query("SELECT COUNT(*) FROM loans WHERE status = 'EM_ABERTO'")->fetchColumn();
?>
<?php include 'header.php'; ?>
<h1>Dashboard</h1>
<div class="cards-grid">
    <div class="card">
        <h2>Livros</h2>
        <p class="number"><?php echo $totalBooks; ?></p>
        <a href="books.php" class="btn-link">Gerenciar livros</a>
    </div>
    <div class="card">
        <h2>Leitores</h2>
        <p class="number"><?php echo $totalReaders; ?></p>
        <a href="readers.php" class="btn-link">Gerenciar leitores</a>
    </div>
    <div class="card">
        <h2>Empréstimos em aberto</h2>
        <p class="number"><?php echo $openLoans; ?></p>
        <a href="loans.php" class="btn-link">Ver empréstimos</a>
    </div>
</div>
<?php include 'footer.php'; ?>
