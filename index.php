<!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <title>To-Do List</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
</head>
<body>
  <header>
    <h1>To-Do List</h1>
  </header>
  <main>
    <section class="new-task">
        <form action="processaTask.php" method="post">
            <input type="text" name="title" placeholder="Nova tarefa..." required>
            <input type="text" name="description" placeholder="Descrição da tarefa...">
            <button type="submit">Adicionar</button>
        </form>
    </section>

    <?php include_once 'tasks.php'; ?>

</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>