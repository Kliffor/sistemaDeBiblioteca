<?php
require_once 'config.php';
require_once 'auth.php';
require_login();

// Handle create/update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? '';
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if ($id) {
        if ($password) {
            $stmt = $pdo->prepare('UPDATE users SET name=?, email=?, password=? WHERE id=?');
            $stmt->execute([$name, $email, $password, $id]);
        } else {
            $stmt = $pdo->prepare('UPDATE users SET name=?, email=? WHERE id=?');
            $stmt->execute([$name, $email, $id]);
        }
    } else {
        $stmt = $pdo->prepare('INSERT INTO users (name, email, password) VALUES (?,?,?)');
        $stmt->execute([$name, $email, $password ?: '123456']);
    }
    header('Location: users.php');
    exit;
}

// Handle delete (não permitir excluir a si mesmo)
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    if ($id != $_SESSION['user_id']) {
        $stmt = $pdo->prepare('DELETE FROM users WHERE id=?');
        $stmt->execute([$id]);
    }
    header('Location: users.php');
    exit;
}

// Edit form
$editUser = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $stmt = $pdo->prepare('SELECT * FROM users WHERE id=?');
    $stmt->execute([$id]);
    $editUser = $stmt->fetch(PDO::FETCH_ASSOC);
}

// List all
$users = $pdo->query('SELECT * FROM users ORDER BY name')->fetchAll(PDO::FETCH_ASSOC);
?>
<?php include 'header.php'; ?>
<h1>Usuários</h1>
<section class="grid-2">
    <div>
        <h2><?php echo $editUser ? 'Editar usuário' : 'Novo usuário'; ?></h2>
        <form method="post" class="form-card">
            <input type="hidden" name="id" value="<?php echo $editUser['id'] ?? ''; ?>">
            <label>Nome</label>
            <input type="text" name="name" required value="<?php echo $editUser['name'] ?? ''; ?>">

            <label>E-mail</label>
            <input type="email" name="email" required value="<?php echo $editUser['email'] ?? ''; ?>">

            <label>Senha <?php echo $editUser ? '(deixe em branco para manter)' : ''; ?></label>
            <input type="password" name="password">

            <button type="submit"><?php echo $editUser ? 'Atualizar' : 'Cadastrar'; ?></button>
            <?php if ($editUser): ?>
                <a href="users.php" class="btn-link">Cancelar edição</a>
            <?php endif; ?>
        </form>
    </div>
    <div>
        <h2>Lista de usuários</h2>
        <table class="table">
            <thead>
                <tr>
                    <th>Nome</th><th>E-mail</th><th>Ações</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($users as $u): ?>
                <tr>
                    <td><?php echo htmlspecialchars($u['name']); ?></td>
                    <td><?php echo htmlspecialchars($u['email']); ?></td>
                    <td>
                        <a href="users.php?edit=<?php echo $u['id']; ?>">Editar</a>
                        <?php if ($u['id'] != $_SESSION['user_id']): ?>
                            | <a href="users.php?delete=<?php echo $u['id']; ?>" onclick="return confirm('Deseja realmente excluir este usuário?');">Excluir</a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$users): ?>
                <tr><td colspan="3">Nenhum usuário cadastrado.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?php include 'footer.php'; ?>
