<div id="formConsumidor" class="tipo-form d-none row g-4">
    <div class="col-md-4">
        <label for="direccion" class="form-label">Dirección:</label>
        <input type="text" name="direccion" class="form-control" 
               value="<?= $edit_mode ? htmlspecialchars($cliente['direccion']) : '' ?>">
    </div>
</div>

