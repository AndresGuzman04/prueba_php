<div id="formEmpresa" class="tipo-form d-none row g-4">

    <div class="col-md-4">
        <label for="nrc" class="form-label">NRC / IVA:</label>
        <input type="text" name="nrc" class="form-control" 
               value="<?= $edit_mode ? htmlspecialchars($cliente['nrc']) : '' ?>">
    </div>

    <div class="col-md-4">
        <label for="telefono" class="form-label">Teléfono:</label>
        <input type="text" name="telefono" class="form-control" 
               value="<?= $edit_mode ? htmlspecialchars($cliente['telefono']) : '' ?>">
    </div>

    <div class="col-md-4">
        <label class="form-label">Giro:</label>
        <select class="form-select"  name="cod_actividad_economica">
            <option value="">Seleccione</option>
            <?php foreach ($giros as $g): ?>
                <option value="<?= $g['id_actividad_economica'] ?>" 
                    <?= $edit_mode && $cliente['cod_actividad_economica'] == $g['id_actividad_economica'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($g['actividad_economica']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="col-md-4">
        <label class="form-label">Tipo de Contribuyente:</label>
        <select class="form-select"  name="fk_id_tipo_contribuyente">
            <option value="">Seleccione</option>
            <?php foreach ($tipos_contribuyente as $tc): ?>
                <option value="<?= $tc['id_tipo_contribuyente'] ?>" 
                    <?= $edit_mode && $cliente['fk_id_tipo_contribuyente'] == $tc['id_tipo_contribuyente'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($tc['tipo_contribuyente']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="col-md-4">
        <label for="tipo_persona" class="form-label">Tipo de persona:</label>
        <select class="form-select" name="tipo_persona" id="tipo_persona">
            <option value="" selected disabled>Seleccione una opción</option>
            <option value="1" <?= $edit_mode && $cliente['tipo_persona'] == '1' ? 'selected' : '' ?>>Natural</option>
            <option value="2" <?= $edit_mode && $cliente['tipo_persona'] == '2' ? 'selected' : '' ?>>Jurídica</option>
        </select>
    </div>

    <div class="col-md-4">
        <label class="form-label">Departamento:</label>
        <select class="form-select departamento" id="departamento" name="cod_departamento">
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
        <label for="descripcion_adicional" class="form-label">Descripción General:</label>
        <textarea name="descripcion_adicional" class="form-control" rows="2"><?= $edit_mode ? htmlspecialchars($cliente['descripcion_adicional']) : '' ?></textarea>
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
