<?php
require_once 'Database.php';
require_once 'ContactRepository.php';

$db = new Database("localhost", "PS25", "root", "");
$repo = new ContactRepository($db->getPdo());

$message = "";
$editItem = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action    = $_POST['action'] ?? 'create';
    $vardas    = $_POST['vardas'] ?? '';
    $pavarde   = $_POST['pavarde'] ?? '';
    $telefonas = $_POST['telefonas'] ?? '';

    if ($vardas !== '' && $pavarde !== '' && $telefonas !== '') {
        if ($action === 'update' && !empty($_POST['id'])) {
            $repo->update((int)$_POST['id'], $vardas, $pavarde, $telefonas);
            $message = "Įrašas atnaujintas.";
        } else {
            $newId = $repo->create($vardas, $pavarde, $telefonas);
            $message = "Pridėtas įrašas #ID: {$newId}";
        }
    } else {
        $message = "Užpildykite visus laukus.";
    }
}

if (isset($_GET['delete'])) {
    $repo->delete((int)$_GET['delete']);
    header("Location: index.php");
    exit;
}

if (isset($_GET['edit'])) {
    $editItem = $repo->findById((int)$_GET['edit']);
}

$rows = $repo->getAll();
?>
<!DOCTYPE html>
<html lang="lt">
<head>
    <meta charset="UTF-8">
    <title>PDO CRUD (OOP)</title>
</head>
<body>
    <h1>Kontaktai (PDO CRUD)</h1>
    <?php if ($message !== ""): ?>
        <p><b><?= htmlspecialchars($message) ?></b></p>
    <?php endif; ?>

    <form method="post">
        <input type="hidden" name="action" value="<?= $editItem ? 'update' : 'create' ?>">
        <?php if ($editItem): ?>
            <input type="hidden" name="id" value="<?= (int)$editItem['id'] ?>">
        <?php endif; ?>

        <label>Vardas: <input type="text" name="vardas" value="<?= htmlspecialchars($editItem['vardas'] ?? '') ?>" required></label>
        <label>Pavardė: <input type="text" name="pavarde" value="<?= htmlspecialchars($editItem['pavarde'] ?? '') ?>" required></label>
        <label>Telefonas: <input type="text" name="telefonas" value="<?= htmlspecialchars($editItem['telefonas'] ?? '') ?>" required></label>
        <button type="submit"><?= $editItem ? 'Išsaugoti' : 'Pridėti' ?></button>
        <?php if ($editItem): ?>
            <a href="index.php">Atšaukti</a>
        <?php endif; ?>
    </form>

    <hr>

    <table border="1" cellpadding="6" cellspacing="0">
        <tr>
            <th>ID</th>
            <th>Vardas</th>
            <th>Pavardė</th>
            <th>Telefonas</th>
            <th>Veiksmai</th>
        </tr>
        <?php foreach ($rows as $row): ?>
            <tr>
                <td><?= (int)$row['id'] ?></td>
                <td><?= htmlspecialchars($row['vardas']) ?></td>
                <td><?= htmlspecialchars($row['pavarde']) ?></td>
                <td><?= htmlspecialchars($row['telefonas']) ?></td>
                <td>
                    <a href="?edit=<?= (int)$row['id'] ?>">Redaguoti</a> |
                    <a href="?delete=<?= (int)$row['id'] ?>" onclick="return confirm('Šalinti?')">Šalinti</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>