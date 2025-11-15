<?php
require_once 'config.php';
require_once 'auth.php';
require_login();

// Registrar novo empréstimo
if (isset($_POST['action']) && $_POST['action'] === 'new') {
    $book_id = $_POST['book_id'] ?? null;
    $reader_id = $_POST['reader_id'] ?? null;
    $loan_date = $_POST['loan_date'] ?? date('Y-m-d');

    if ($book_id && $reader_id) {
        // Verifica disponibilidade
        $stmt = $pdo->prepare('SELECT available_copies FROM books WHERE id=?');
        $stmt->execute([$book_id]);
        $available = $stmt->fetchColumn();

        if ($available > 0) {
            $pdo->beginTransaction();
            try {
                $stmt = $pdo->prepare("INSERT INTO loans (book_id, reader_id, loan_date, status) VALUES (?,?,?, 'EM_ABERTO')");
                $stmt->execute([$book_id, $reader_id, $loan_date]);

                $stmt = $pdo->prepare('UPDATE books SET available_copies = available_copies - 1 WHERE id=?');
                $stmt->execute([$book_id]);

                $pdo->commit();
            } catch (Exception $e) {
                $pdo->rollBack();
            }
        }
    }
    header('Location: loans.php');
    exit;
}

// Registrar devolução
if (isset($_GET['return'])) {
    $loan_id = $_GET['return'];

    // Recupera empréstimo
    $stmt = $pdo->prepare('SELECT * FROM loans WHERE id=?');
    $stmt->execute([$loan_id]);
    $loan = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($loan && $loan['status'] === 'EM_ABERTO') {
        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare("UPDATE loans SET status='DEVOLVIDO', return_date=? WHERE id=?");
            $stmt->execute([date('Y-m-d'), $loan_id]);

            $stmt = $pdo->prepare('UPDATE books SET available_copies = available_copies + 1 WHERE id=?');
            $stmt->execute([$loan['book_id']]);

            $pdo->commit();
        } catch (Exception $e) {
            $pdo->rollBack();
        }
    }
    header('Location: loans.php');
    exit;
}

// Dados para o formulário
$books = $pdo->query('SELECT * FROM books ORDER BY title')->fetchAll(PDO::FETCH_ASSOC);
$readers = $pdo->query('SELECT * FROM readers ORDER BY name')->fetchAll(PDO::FETCH_ASSOC);

// Lista de empréstimos
$sql = "SELECT l.*, b.title AS book_title, r.name AS reader_name
        FROM loans l
        JOIN books b ON b.id = l.book_id
        JOIN readers r ON r.id = l.reader_id
        ORDER BY l.loan_date DESC";
$loans = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
?>
<?php include 'header.php'; ?>
<h1>Empréstimos</h1>
<section class="grid-2">
    <div>
        <h2>Novo empréstimo</h2>
        <form method="post" class="form-card">
            <input type="hidden" name="action" value="new">
            <label>Livro</label>
            <select name="book_id" required>
                <option value="">Selecione um livro</option>
                <?php foreach ($books as $b): ?>
                    <option value="<?php echo $b['id']; ?>">
                        <?php echo htmlspecialchars($b['title']); ?> (disp: <?php echo $b['available_copies']; ?>)
                    </option>
                <?php endforeach; ?>
            </select>

            <label>Leitor</label>
            <select name="reader_id" required>
                <option value="">Selecione um leitor</option>
                <?php foreach ($readers as $r): ?>
                    <option value="<?php echo $r['id']; ?>">
                        <?php echo htmlspecialchars($r['name']); ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label>Data do empréstimo</label>
            <input type="date" name="loan_date" value="<?php echo date('Y-m-d'); ?>">

            <button type="submit">Registrar</button>
        </form>
    </div>
    <div>
        <h2>Empréstimos registrados</h2>
        <table class="table">
            <thead>
                <tr>
                    <th>Livro</th><th>Leitor</th><th>Data empréstimo</th><th>Data devolução</th><th>Status</th><th>Ações</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($loans as $l): ?>
                <tr>
                    <td><?php echo htmlspecialchars($l['book_title']); ?></td>
                    <td><?php echo htmlspecialchars($l['reader_name']); ?></td>
                    <td><?php echo htmlspecialchars($l['loan_date']); ?></td>
                    <td><?php echo htmlspecialchars($l['return_date']); ?></td>
                    <td><?php echo htmlspecialchars($l['status']); ?></td>
                    <td>
                        <?php if ($l['status'] === 'EM_ABERTO'): ?>
                            <a href="loans.php?return=<?php echo $l['id']; ?>">Registrar devolução</a>
                        <?php else: ?>
                            -
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$loans): ?>
                <tr><td colspan="6">Nenhum empréstimo registrado.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?php include 'footer.php'; ?>
