<!DOCTYPE html>
<html>
<head>
    <title>Listado de Cursos</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
</head>
<body>
<?= $this->include('layouts/navbar') ?>
<div class="container">
    <h4><?= esc($titulo ?? 'Cursos') ?></h4>

    <a class="btn waves-effect" href="<?= site_url('cursos/create') ?>">
        <i class="material-icons left">add</i>Nuevo Curso
    </a>

    <table class="striped highlight responsive-table">
        <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Profesor</th>
            <th>Inactivo</th>
            <th>Acciones</th>
        </tr>
        </thead>
        <tbody>
        <?php if (!empty($cursos)): foreach ($cursos as $row): ?>
            <tr>
                <td><?= esc($row['curso']) ?></td>
                <td><?= esc($row['nombre']) ?></td>
                <td><?= esc($row['profesor']) ?></td>
                <td><?= !empty($row['inactivo']) ? 'Sí' : 'No' ?></td>
                <td>
                    <a class="btn-small blue" href="<?= site_url('cursos/edit/'.$row['curso']) ?>">
                        <i class="material-icons left">edit</i>Editar
                    </a>
                    <a class="btn-small red" href="<?= site_url('cursos/delete/'.$row['curso']) ?>"
                       onclick="return confirm('¿Seguro que quieres eliminar este curso?')">
                        <i class="material-icons left">delete</i>Eliminar
                    </a>
                </td>
            </tr>
        <?php endforeach; else: ?>
            <tr><td colspan="5">No hay cursos registrados.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>
</body>
</html>
