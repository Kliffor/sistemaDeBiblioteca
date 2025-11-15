<?php
require_once 'config.php';
require_once 'auth.php';
require_login();

// Handle create/update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? '';
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';

    if ($id) {
        $stmt = $pdo->prepare('UPDATE readers SET name=?, email=?, phone=? WHERE id=?');
        $stmt->execute([$name, $email, $phone, $id]);
    } else {
        $stmt = $pdo->prepare('INSERT INTO readers (name, email, phone) VALUES (?,?,?)');
        $stmt->execute([$name, $email, $phone]);
    }
    header('Location: readers.php');
    exit;
}

// Handle delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare('DELETE FROM readers WHERE id=?');
    $stmt->execute([$id]);
    header('Location: readers.php');
    exit;
}

// Edit form
$editReader = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $stmt = $pdo->prepare('SELECT * FROM readers WHERE id=?');
    $stmt->execute([$id]);
    $editReader = $stmt->fetch(PDO::FETCH_ASSOC);
}

// List all
$readers = $pdo->query('SELECT * FROM readers ORDER BY name')->fetchAll(PDO::FETCH_ASSOC);
?>
<?php include 'header.php'; ?>
<h1>Leitores</h1>
<section class="grid-2">
    <div>
        <h2><?php echo $editReader ? 'Editar leitor' : 'Novo leitor'; ?></h2>
        <form method="post" class="form-card">
            <input type="hidden" name="id" value="<?php echo $editReader['id'] ?? ''; ?>">
            <label>Nome</label>
            <input type="text" name="name" required value="<?php echo $editReader['name'] ?? ''; ?>">

            <label>E-mail</label>
            <input type="email" name="email" value="<?php echo $editReader['email'] ?? ''; ?>">

            <label>Telefone</label>
            <input type="text" name="phone" value="<?php echo $editReader['phone'] ?? ''; ?>">

            <button type="submit"><?php echo $editReader ? 'Atualizar' : 'Cadastrar'; ?></button>
            <?php if ($editReader): ?>
                <a href="readers.php" class="btn-link">Cancelar edição</a>
            <?php endif; ?>
        </form>
    </div>
    <div>
        <h2>Lista de leitores</h2>
        <table class="table">
            <thead>
                <tr>
                    <th>Nome</th><th>E-mail</th><th>Telefone</th><th>Ações</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($readers as $r): ?>
                <tr>
                    <td><?php echo htmlspecialchars($r['name']); ?></td>
                    <td><?php echo htmlspecialchars($r['email']); ?></td>
                    <td><?php echo htmlspecialchars($r['phone']); ?></td>
                    <td>
                        <a href="readers.php?edit=<?php echo $r['id']; ?>">Editar</a> |
                        <a href="readers.php?delete=<?php echo $r['id']; ?>" onclick="return confirm('Deseja realmente excluir este leitor?');">Excluir</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$readers): ?>
                <tr><td colspan="4">Nenhum leitor cadastrado.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?php include 'footer.php'; ?>
