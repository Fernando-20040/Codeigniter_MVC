<!DOCTYPE html>
<html>
<head>
    <title>Lista de Alumnos</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Estilos (una sola vez) -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

    <style>
      .icon-btn { cursor: pointer; vertical-align: middle; margin-right: 8px; }
      .icon-muted { opacity: .5; }
    </style>
</head>
<body>
<?= $this->include('layouts/navbar') ?>

<div class="container">
    <h4>Alumnos</h4>

    <a class="btn waves-effect" href="<?= site_url('alumnos/create') ?>">➕ Nuevo Alumno</a>

    <table class="striped highlight responsive-table">
        <thead>
          <tr>
              <th>ID</th>
              <th>Nombre</th>
              <th>Apellido</th>
              <th>Dirección</th>
              <th>Móvil</th>
              <th>Email</th>
              <th>Detalle</th>
              <th>Inactivo</th>
              <th>Acciones</th>
          </tr>
        </thead>
        <tbody>
        <?php foreach ($alumnos as $alumno): 
              // requiere que el controlador envíe el campo booleano/entero 'tieneCursos'
              $tiene = !empty($alumno['tieneCursos']);
        ?>
          <tr>
              <td><?= esc($alumno['alumno']) ?></td>
              <td><?= esc($alumno['nombre']) ?></td>
              <td><?= esc($alumno['apellido']) ?></td>
              <td><?= esc($alumno['direccion']) ?></td>
              <td><?= esc($alumno['movil']) ?></td>
              <td><?= esc($alumno['email']) ?></td>
              <td>
                <!-- Ícono ASIGNAR -->
                <i class="material-icons icon-btn asignar-curso-btn <?= $tiene ? 'green-text' : '' ?>"
                   data-alumno-id="<?= esc($alumno['alumno']) ?>"
                   title="Asignar cursos">school</i>

                <!-- Ícono VER (oculto si no tiene cursos) -->
                <i class="material-icons icon-btn ver-cursos-btn <?= $tiene ? '' : 'hide icon-muted' ?>"
                   data-alumno-id="<?= esc($alumno['alumno']) ?>"
                   title="Ver cursos">visibility</i>
              </td>
              <td><?= !empty($alumno['inactivo']) ? 'Sí' : 'No' ?></td>
              <td>
                  <a class="btn-small blue" href="<?= site_url('alumnos/edit/' . $alumno['alumno']) ?>">✏️ Editar</a>
                  <a class="btn-small red" href="<?= site_url('alumnos/delete/' . $alumno['alumno']) ?>"
                     onclick="return confirm('¿Seguro que quieres eliminar?')">🗑️ Eliminar</a>
              </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<!-- Modal Asignar -->
<div id="modal-asignar" class="modal">
  <div class="modal-content">
    <h5>Asignar cursos</h5>
    <div id="modal-asignar-body"></div>
  </div>
  <div class="modal-footer">
    <a href="#!" class="modal-close waves-effect btn-flat">Cancelar</a>
    <a href="#!" id="guardar-asignacion-btn" class="waves-effect waves-light btn">Guardar</a>
  </div>
</div>

<!-- Modal Ver -->
<div id="modal-ver" class="modal">
  <div class="modal-content">
    <h5>Cursos asignados</h5>
    <ul class="collection" id="lista-asignados"></ul>
  </div>
  <div class="modal-footer">
    <a href="#!" class="modal-close waves-effect btn-flat">Cerrar</a>
  </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
  M.Modal.init(document.querySelectorAll('.modal'));

  // Abrir modal ASIGNAR
  document.querySelectorAll('.asignar-curso-btn').forEach(btn => {
    btn.addEventListener('click', async (e) => {
      const alumnoId = e.currentTarget.dataset.alumnoId;

      const resp = await fetch(`<?= site_url('alumnos') ?>/${alumnoId}/cursos/estado`);
      const data = await resp.json(); 

      const cont = document.getElementById('modal-asignar-body');
      cont.innerHTML = '';
      data.forEach(c => {
        const p = document.createElement('p');
        p.innerHTML = `
          <label>
            <input type="checkbox" class="filled-in curso-checkbox" data-curso-id="${c.id}" ${c.asignado ? 'checked' : ''}/>
            <span>${c.nombre}</span>
          </label>`;
        cont.appendChild(p);
      });

      const modal = M.Modal.getInstance(document.getElementById('modal-asignar'));
      modal.open();

      document.getElementById('guardar-asignacion-btn').onclick = async () => {
        const seleccionados = Array.from(cont.querySelectorAll('.curso-checkbox'))
          .filter(x => x.checked).map(x => x.dataset.cursoId);

        await fetch(`<?= site_url('alumnos') ?>/${alumnoId}/cursos/asignar`, {
          method: 'POST',
          headers: {'Content-Type': 'application/json'},
          body: JSON.stringify({ cursos: seleccionados })
        });

        // Actualiza color/visibilidad de iconos en la fila
        const iconSchool = document.querySelector(`.asignar-curso-btn[data-alumno-id="${alumnoId}"]`);
        const iconView   = document.querySelector(`.ver-cursos-btn[data-alumno-id="${alumnoId}"]`);
        if (seleccionados.length) {
          iconSchool.classList.add('green-text');
          iconView.classList.remove('hide', 'icon-muted');
        } else {
          iconSchool.classList.remove('green-text');
          iconView.classList.add('hide', 'icon-muted');
        }

        modal.close();
      };
    });
  });

  // Abrir modal VER
  document.querySelectorAll('.ver-cursos-btn').forEach(btn => {
    btn.addEventListener('click', async (e) => {
      const alumnoId = e.currentTarget.dataset.alumnoId;
      const resp = await fetch(`<?= site_url('alumnos') ?>/${alumnoId}/cursos`);
      const data = await resp.json(); 
      const ul = document.getElementById('lista-asignados');
      ul.innerHTML = '';
      if (!data.length) {
        ul.innerHTML = '<li class="collection-item">Sin cursos asignados.</li>';
      } else {
        data.forEach(c => {
          const li = document.createElement('li');
          li.className = 'collection-item';
          li.textContent = `${c.nombre}${c.profesor ? ' — ' + c.profesor : ''}`;
          ul.appendChild(li);
        });
      }

      M.Modal.getInstance(document.getElementById('modal-ver')).open();
    });
  });
});
</script>
</body>
</html>
