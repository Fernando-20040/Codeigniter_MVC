<!DOCTYPE html>
<html>
<head>
    <title><?= esc($titulo ?? 'Curso') ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css" rel="stylesheet">
</head>
<body>
<?= $this->include('layouts/navbar') ?>
<div class="container">
    <h4><?= esc($titulo ?? 'Curso') ?></h4>

    <form action="<?= esc($action) ?>" method="post">
        <?= csrf_field() ?>

        <div class="input-field">
            <input type="text" id="nombre" name="nombre" value="<?= esc($curso['nombre'] ?? '') ?>" required>
            <label for="nombre" class="<?= isset($curso) ? 'active' : '' ?>">Nombre del curso</label>
        </div>

        <div class="input-field">
            <input type="text" id="profesor" name="profesor" value="<?= esc($curso['profesor'] ?? '') ?>">
            <label for="profesor" class="<?= isset($curso) ? 'active' : '' ?>">Profesor</label>
        </div>

        <p>
            <label>
                <input type="checkbox" name="inactivo" <?= !empty($curso['inactivo']) ? 'checked' : '' ?> />
                <span>Inactivo</span>
            </label>
        </p>
        <br>

        <button class="btn waves-effect" type="submit">Guardar</button>
        <a class="btn grey" href="<?= site_url('cursos') ?>">Cancelar</a>
    </form>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>
<script>document.addEventListener('DOMContentLoaded', ()=>{M.updateTextFields();});</script>
</body>
</html>
