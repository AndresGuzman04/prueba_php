<div id="formProveedor" class="tipo-form d-none row g-4">

    <div class="col-md-4">
        <label class="form-label">Departamento:</label>
        <select class="form-select departamento"  name="cod_departamento">
            <option value="">Seleccione</option>
            <?php foreach ($departamentos as $d): ?>
                <option value="<?= $d['id_departamento'] ?>" 
                    <?= $edit_mode && $cliente['cod_departamento'] == $d['id_departamento'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($d['departamento']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="col-md-4">
        <label class="form-label">Municipio:</label>
        <select class="form-select municipio"  name="cod_municipio">
            <option value="">Seleccione primero departamento</option>
        </select>
    </div>

    <div class="col-md-4">
        <label for="telefono" class="form-label">Teléfono:</label>
        <input type="text" name="telefono" class="form-control" 
               value="<?= $edit_mode ? htmlspecialchars($cliente['telefono']) : '' ?>">
    </div>

    <div class="col-md-4">
        <label for="descripcion_adicional" class="form-label">Descripción General:</label>
        <input type="text" name="descripcion_adicional"  class="form-control" 
               value="<?= $edit_mode ? htmlspecialchars($cliente['descripcion_adicional']) : '' ?>">
    </div>

    <div class="col-md-4">
        <label for="direccion" class="form-label">Dirección:</label>
        <input type="text" name="direccion" class="form-control" 
               value="<?= $edit_mode ? htmlspecialchars($cliente['direccion']) : '' ?>">
    </div>

    <div class="col-md-4">
        <label for="ciudad" class="form-label">Ciudad:</label>
        <input type="text" name="ciudad" class="form-control" 
               value="<?= $edit_mode ? htmlspecialchars($cliente['ciudad']) : '' ?>">
    </div>

</div>