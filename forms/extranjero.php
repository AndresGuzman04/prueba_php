<div id="formExtranjero" class="tipo-form d-none row g-4">

    <div class="col-md-4">
        <label class="form-label">País:</label>
        <select class="form-select"  name="fk_id_pais">
            <option value="">Seleccione</option>
            <?php foreach ($paises as $pais): 
    // Suponiendo que quieres guardar el primer código telefónico como identificador
    $codigoTelefono = $pais['callingCodes'][0] ?? '';
    // Si prefieres guardar el ID del país, usa $pais['id'] en su lugar
?>
<option value="<?= htmlspecialchars($codigoTelefono) ?>"
    <?= ($edit_mode && $cliente['fk_id_pais'] == $codigoTelefono) ? 'selected' : '' ?>>
    <?= htmlspecialchars($pais['name']) ?> (+<?= $codigoTelefono ?>)
</option>
<?php endforeach; ?>
        </select>       
    </div>

    <div class="col-md-4">
        <label for="telefono" class="form-label">Teléfono:</label>
        <input type="text" name="telefono"class="form-control" 
               value="<?= $edit_mode ? htmlspecialchars($cliente['telefono']) : '' ?>">
    </div>

    <div class="col-md-4">
        <label for="descripcion_adicional" class="form-label">Descripción General:</label>
        <input type="text" name="descripcion_adicional" class="form-control" 
               value="<?= $edit_mode ? htmlspecialchars($cliente['descripcion_adicional']) : '' ?>">
    </div>

    <div class="col-md-4">
        <label for="direccion" class="form-label">Dirección:</label>
        <input type="text" name="direccion"class="form-control" 
               value="<?= $edit_mode ? htmlspecialchars($cliente['direccion']) : '' ?>">
    </div>

    <div class="col-md-4">
        <label for="ciudad" class="form-label">Ciudad:</label>
        <input type="text" name="ciudad" class="form-control" 
               value="<?= $edit_mode ? htmlspecialchars($cliente['ciudad']) : '' ?>">
    </div>

</div>