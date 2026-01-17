<?php
require_once __DIR__ . '/config/database.php';

$sql = "SELECT * FROM posts ORDER BY criado_em DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$posts = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Projeto PDO + MySQL</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            padding: 20px;
        }
        .post {
            background: #fff;
            padding: 15px;
            margin-bottom: 10px;
            border-radius: 5px;
        }
        h1 {
            margin-bottom: 20px;
        }
    </style>
</head>
<body>

<h1>Lista de Posts (PDO + MySQL)</h1>

<?php if (count($posts) > 0): ?>
    <?php foreach ($posts as $post): ?>
        <div class="post">
            <h2><?= htmlspecialchars($post['titulo']) ?></h2>
            <p><?= nl2br(htmlspecialchars($post['conteudo'])) ?></p>
            <small>Criado em: <?= date('d/m/Y H:i', strtotime($post['criado_em'])) ?></small>
        </div>
    <?php endforeach; ?>
<?php else: ?>
    <p>Nenhum post encontrado.</p>
<?php endif; ?>

</body>
</html>
