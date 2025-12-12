<?php

require_once 'conexao.php';

// Busca Tarefas Pendentes
$sql = "select * from task where completed = 'N' ";
$taskPendentes = $conexao->query($sql);

// Busca Tarefas Concluídas
$sql = "select * from task where completed = 'S' ";
$taskConcluidas = $conexao->query($sql);
?>

<section class="tasks">
    <h2>Pendentes</h2>
    <ul>
        <?php while ($row = $taskPendentes->fetch_assoc()): ?>
            <li>
            <strong><?= htmlspecialchars($row['title']) ?></strong>
            <a href="toggle.php?id=<?= $row['id'] ?>&do=c">Concluir</a>
            <a href="delete.php?id=<?= $row['id'] ?>">Excluir</a>
            </li>
        <?php endwhile; ?>
    </ul>

    <h2>Concluídas</h2>
    <ul>
        <?php while ($row = $taskConcluidas->fetch_assoc()): ?>
            <li>
            <strong><?= htmlspecialchars($row['title']) ?></strong>
            <a href="toggle.php?id=<?= $row['id'] ?>&do=d">Desfazer</a>
            <a href="delete.php?id=<?= $row['id'] ?>">Excluir</a>
            </li>
        <?php endwhile; ?>
    </ul>
</section>