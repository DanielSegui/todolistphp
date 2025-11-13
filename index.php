    <?php
session_start();

// Inicializar la lista de tareas si no existe
if (!isset($_SESSION['tasks'])) {
    $_SESSION['tasks'] = [];
}

// Agregar una tarea
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['task'])) {
    $task = trim($_POST['task']);
    if ($task !== '') {
        $_SESSION['tasks'][] = [
            'id' => count($_SESSION['tasks']) + 1,
            'nombre' => htmlspecialchars($task)
        ];
    }
}

// Eliminar una tarea
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    $_SESSION['tasks'] = array_filter($_SESSION['tasks'], fn($t) => $t['id'] !== $id);
}

// Reiniciar sesión
if (isset($_GET['reset'])) {
    $_SESSION['tasks'] = [];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>TODO List PHP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h1 class="text-center mb-4">📝 TODO LIST (PHP + Memoria)</h1>

    <form method="POST" class="input-group mb-3">
        <input type="text" name="task" class="form-control" placeholder="Escribe una tarea..." autofocus>
        <button class="btn btn-success" type="submit">
            <i class="bi bi-plus-lg"></i> Añadir
        </button>
    </form>

    <?php if (empty($_SESSION['tasks'])): ?>
        <p class="text-muted text-center">No hay tareas aún 💤</p>
    <?php else: ?>
        <ul class="list-group">
            <?php foreach ($_SESSION['tasks'] as $index => $task): ?>
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <div><strong><?= $index + 1 ?>.</strong> <?= $task['nombre'] ?></div>
                    <a href="?delete=<?= $task['id'] ?>" class="btn btn-outline-danger btn-sm">
                        <i class="bi bi-trash"></i>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <div class="text-center mt-4">
        <a href="?reset=1" class="btn btn-outline-secondary btn-sm">🔄 Borrar Todo</a>
    </div>
</div>
</body>
</html>
