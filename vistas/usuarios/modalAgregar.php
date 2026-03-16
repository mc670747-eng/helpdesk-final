<!-- Modal -->

<form id="frmAgregarUsuario" method="POST" onsubmit="return agregarNuevoUsuario()">

<div class="modal fade" id="modalAgregarUsuarios" tabindex="-1" role="dialog" aria-labelledby="examen">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title">Agregar usuario</h5>
        <button type="button" class="close" data-dismiss="modal">
          <span>&times;</span>
        </button>
      </div>

      <div class="modal-body">

        <div class="row">
          <div class="col-sm-4">
            <label>Apellido paterno</label>
            <input type="text" class="form-control" id="paterno" name="paterno" required>
          </div>

          <div class="col-sm-4">
            <label>Apellido materno</label>
            <input type="text" class="form-control" id="materno" name="materno" required>
          </div>

          <div class="col-sm-4">
            <label>Nombre</label>
            <input type="text" class="form-control" id="nombre" name="nombre" required>
          </div>
        </div>

        <div class="row mt-2">
          <div class="col-sm-4">
            <label>Fecha de nacimiento</label>
            <input type="date" class="form-control" id="fechaNacimiento" name="fechaNacimiento">
          </div>

          <div class="col-sm-4">
            <label>Sexo</label>
            <select class="form-control" id="sexo" name="sexo" required>
              <option value=""></option>
              <option value="F">Femenino</option>
              <option value="M">Masculino</option>
            </select>
          </div>

          <div class="col-sm-4">
            <label>Teléfono</label>
            <input type="text" class="form-control" id="telefono" name="telefono">
          </div>
        </div>

        <div class="row mt-2">
          <div class="col-sm-4">
            <label>Correo</label>
            <input type="email" class="form-control" id="correo" name="correo">
          </div>

          <div class="col-sm-4">
            <label>Usuario</label>
            <input type="text" class="form-control" id="usuario" name="usuario">
          </div>

          <div class="col-sm-4">
            <label>Password</label>
            <input type="password" class="form-control" id="password" name="password">
          </div>
        </div>

        <div class="row mt-2">
          <div class="col-sm-12">
            <label>Rol de usuario</label>
            <select name="idRol" id="idRol" class="form-control">
              <option value="1">Cliente</option>
              <option value="2">Administrador</option>
            </select>
          </div>
        </div>

        <div class="row mt-2">
          <div class="col-sm-12">
            <label>Ubicación</label>
            <textarea name="ubicacion" id="ubicacion" class="form-control"></textarea>
          </div>
        </div>

      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
        <button type="submit" class="btn btn-primary">Agregar</button>
      </div>

    </div>
  </div>
</div>

</form>