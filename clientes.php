<?php
session_start();
require_once('bd.php');

// Configuración
$host = "127.0.0.1";
$db   = "facturasmart";
$user = "root";
$password = "";
$port = 3306;


// Conectar a la BD
$conexion = new ConexionPDO($host, $db, $user, $password, $port);
$conn = $conexion->getConnection();

$accion = $_POST['accion'] ?? '';
$id_cliente = $_POST['id_cliente'] ?? 0;

// Logica para manejar las acciones del formulario
if ($accion) {
    switch ($accion) {
        case 'Agregar':
                // echo '<pre>';
                // var_dump($_POST);
                // echo '</pre>';
                // exit;
            $sql = "INSERT INTO venta_catalogo_cliente SET
                tipo_cliente = :tipo_cliente,
                cod_tipo_documento = :cod_tipo_documento,
                dui_nit = :dui_nit,
                nombre = :nombre,
                nombre_comercial = :nombre_comercial,
                correo = :correo,
                nrc = :nrc,
                telefono = :telefono,
                cod_actividad_economica = :cod_actividad_economica,
                fk_id_tipo_contribuyente = :fk_id_tipo_contribuyente,
                tipo_persona = :tipo_persona,
                cod_departamento = :cod_departamento,
                cod_municipio = :cod_municipio,
                descripcion_adicional = :descripcion_adicional,
                ciudad = :ciudad,
                fk_id_pais = :fk_id_pais,
                direccion = :direccion";
            $stmt = $conn->prepare($sql);
            $stmt->execute([
                ':tipo_cliente' => $_POST['tipo_cliente'],
                ':cod_tipo_documento' => $_POST['cod_tipo_documento'],
                ':dui_nit' => $_POST['dui_nit'],
                ':nombre' => $_POST['nombre'],
                ':nombre_comercial' => $_POST['nombre_comercial'],
                ':correo' => $_POST['correo'],
                ':nrc' => $_POST['nrc'],
                ':telefono' => $_POST['telefono'],
                ':cod_actividad_economica' => $_POST['cod_actividad_economica'],
                ':fk_id_tipo_contribuyente' => $_POST['fk_id_tipo_contribuyente'],
                ':tipo_persona' => $_POST['tipo_persona'],
                ':cod_departamento' => $_POST['cod_departamento'],
                ':cod_municipio' => $_POST['cod_municipio'],
                ':descripcion_adicional' => $_POST['descripcion_adicional'],
                ':ciudad' => $_POST['ciudad'],
                ':fk_id_pais' => $_POST['fk_id_pais'],
                ':direccion' => $_POST['direccion']
            ]);
            $_SESSION['mensaje'] = "Cliente agregado correctamente.";
            header("Location: clientes.php");
            exit;
            break;

        case 'Modificar':
            $sql = "UPDATE venta_catalogo_cliente SET
                tipo_cliente = :tipo_cliente,
                cod_tipo_documento = :cod_tipo_documento,
                dui_nit = :dui_nit,
                nombre = :nombre,
                nombre_comercial = :nombre_comercial,
                correo = :correo,
                nrc = :nrc,
                telefono = :telefono,
                cod_actividad_economica = :cod_actividad_economica,
                fk_id_tipo_contribuyente = :fk_id_tipo_contribuyente,
                tipo_persona = :tipo_persona,
                cod_departamento = :cod_departamento,
                cod_municipio = :cod_municipio,
                descripcion_adicional = :descripcion_adicional,
                ciudad = :ciudad,
                fk_id_pais = :fk_id_pais,
                direccion = :direccion
                WHERE id_catalogo_cliente = :id";
            $stmt = $conn->prepare($sql);
            $stmt->execute([
                ':tipo_cliente' => $_POST['tipo_cliente'],
                ':cod_tipo_documento' => $_POST['cod_tipo_documento'],
                ':dui_nit' => $_POST['dui_nit'],
                ':nombre' => $_POST['nombre'],
                ':nombre_comercial' => $_POST['nombre_comercial'],
                ':correo' => $_POST['correo'],
                ':nrc' => $_POST['nrc'],
                ':telefono' => $_POST['telefono'],
                ':cod_actividad_economica' => $_POST['cod_actividad_economica'],
                ':fk_id_tipo_contribuyente' => $_POST['fk_id_tipo_contribuyente'],
                ':tipo_persona' => $_POST['tipo_persona'],
                ':cod_departamento' => $_POST['cod_departamento'],
                ':cod_municipio' => $_POST['cod_municipio'],
                ':descripcion_adicional' => $_POST['descripcion_adicional'],
                ':ciudad' => $_POST['ciudad'],
                ':fk_id_pais' => $_POST['fk_id_pais'],
                ':direccion' => $_POST['direccion'],
                ':id' => $_POST['id_cliente']
            ]);
            $_SESSION['mensaje'] = "Cliente modificado correctamente.";
            header("Location: clientes.php");
            exit;
            break;

        case 'Seleccionar':
            $id_cliente = $_POST['id_cliente'] ?? 0;
            $stmt = $conn->prepare("SELECT * FROM venta_catalogo_cliente WHERE id_catalogo_cliente = :id");
            $stmt->execute([':id' => $id_cliente]);
            $cliente_editar = $stmt->fetch(PDO::FETCH_ASSOC);
            break;

        case 'Borrar':
              $id_cliente = $_POST['id_cliente'] ?? 0;
                $stmt = $conn->prepare("DELETE FROM venta_catalogo_cliente WHERE id_catalogo_cliente = :id");
                $stmt->execute([':id' => $id_cliente]);
                $_SESSION['mensaje'] = "Cliente eliminado correctamente.";
                header("Location: clientes.php");
                exit;
                break;

        case 'Cancelar':
            header("Location: clientes.php");
            exit;
            break;
    }
}


//querys para cargar datos en los selects y tabla
$clientes = $conn->query("SELECT * FROM venta_catalogo_cliente ORDER BY id_catalogo_cliente")->fetchAll(PDO::FETCH_ASSOC);

// Tipos de documento
$tipos_documento = $conn->query("SELECT id_tipo_documento, tipo_documento FROM venta_mh_tipo_documento")->fetchAll(PDO::FETCH_ASSOC);
// Actividades económicas (giros)
$giros = $conn->query("SELECT id_actividad_economica, actividad_economica FROM venta_mh_actividad_economica")->fetchAll(PDO::FETCH_ASSOC);
// Tipos contribuyente
$tipos_contribuyente = $conn->query("SELECT id_tipo_contribuyente, tipo_contribuyente FROM venta_mh_tipo_contribuyente")->fetchAll(PDO::FETCH_ASSOC);
// Departamentos
$departamentos = $conn->query("SELECT id_departamento, departamento FROM venta_mh_departamento")->fetchAll(PDO::FETCH_ASSOC);

$todos_los_municipios = $conn->query("SELECT * FROM venta_mh_municipio")->fetchAll(PDO::FETCH_ASSOC);

function obtenerPaises() {
    $url = 'https://www.apicountries.com/countries';
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    $response = curl_exec($ch);
    curl_close($ch);
    return json_decode($response, true) ?: [];
}
$paises = obtenerPaises();

$edit_mode = isset($cliente_editar);
if ($edit_mode) {
    $cliente = $cliente_editar;
} else {
    $cliente = null;
}

$edit_mode = isset($cliente_editar);
$collapse_class = 'collapse';
$icon_class = 'fa-plus';
if ($edit_mode) {
    $collapse_class = 'collapse show';   
    $icon_class = 'fa-xmark rotate';    
}

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Clientes</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">

    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0/dist/js/select2.min.js"></script>

    <!-- SweetAlert2 CSS y JS desde CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="js/toast.js"></script>

    <style>
        #iconToggle {
            transition: transform 0.3s ease;
        }

        .rotate {
            transform: rotate(180deg);
        }
    </style>
    
</head>
<body>

<?php if (isset($_SESSION['mensaje'])): ?>
    <script>
        //Swal.fire('Notificación', '<?= $_SESSION['mensaje'] ?>', 'success');
        Toast.fire('Notificación', '<?= $_SESSION['mensaje'] ?>', 'success');
    </script>
    <?php unset($_SESSION['mensaje']); ?>
<?php endif; ?>

<div class="container">
    <div class="card mt-5">
        <div class="card-header p-3 d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Clientes</h5>
            
            <?php if (!$edit_mode): ?>
                <button class="btn btn-primary mb-3" type="button" data-bs-toggle="collapse" data-bs-target="#formCliente">
                    <i id="iconToggle" class="fa-solid <?= $icon_class ?>"></i>
                </button>
            <?php endif; ?>
            <?php if ($edit_mode): ?>
                <form action="clientes.php" method="post">
                    <button type="submit" name="accion" value="Cancelar" class="btn btn-secondary">Cancelar</button>
                </form>
            <?php endif; ?>
        </div>


        <div class="<?= $collapse_class ?>" id="formCliente">
            <div class="card card-body">
                
                <form id="clienteForm" method="POST" action="clientes.php">
                    
                    <div class="card-body">
                        <div class="row g-4">

                            <input type="hidden" name="id_cliente" value="<?= $edit_mode ? $cliente['id_catalogo_cliente'] : '' ?>">

                            <!----Tipo de cliente----->
                            <div class="col-md-4">
                                <label for="tipo_cliente" class="form-label">Tipo de cliente:</label>
                                <select class="form-select" name="tipo_cliente" id="tipo_cliente" required>
                                    <option value="" selected disabled>Seleccione una opción</option>
                                    <option value="1" <?= $edit_mode && $cliente['tipo_cliente'] == 1 ? 'selected' : '' ?>>Consumidor Final</option>
                                    <option value="2" <?= $edit_mode && $cliente['tipo_cliente'] == 2 ? 'selected' : '' ?>>Empresa</option>
                                    <option value="3" <?= $edit_mode && $cliente['tipo_cliente'] == 3 ? 'selected' : '' ?>>Extranjero</option>
                                    <option value="4" <?= $edit_mode && $cliente['tipo_cliente'] == 4 ? 'selected' : '' ?>>Proveedor</option>
                                </select>
                            </div>

                            <!----Tipo de documento----->
                            <div class="col-md-4">
                                <label class="form-label">Tipo de documento:</label>
                                <select class="form-select" id="cod_tipo_documento" name="cod_tipo_documento" required>
                                    <option value="">Seleccione</option>
                                    <?php foreach ($tipos_documento as $td): ?>
                                        <option value="<?= $td['id_tipo_documento'] ?>" <?= $edit_mode && $cliente['cod_tipo_documento'] == $td['id_tipo_documento'] ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($td['tipo_documento']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <!-----documento---->
                            <div class="col-sm-4 mb-2">
                                <label for="dui_nit" class="form-label">Nº Documento:</label>
                                <input type="text" name="dui_nit" id="dui_nit" class="form-control" value="<?= $edit_mode ? htmlspecialchars($cliente['dui_nit']) : '' ?>" required>
                            </div>

                            <!---Razon Social/nombre---->
                            <div class="col-md-4">
                                <label for="nombre" class="form-label">Razón Social / Nombre del cliente:</label>
                                <input type="text" name="nombre" id="nombre" class="form-control" value="<?= $edit_mode ? htmlspecialchars($cliente['nombre']) : '' ?>" required>
                            </div>

                            <!---Nombre Comercial---->
                            <div class="col-md-4">
                                <label for="nombre_comercial" class="form-label">Nombre Comercial:</label>
                                <input type="text" name="nombre_comercial" id="nombre_comercial" class="form-control" value="<?= $edit_mode ? htmlspecialchars($cliente['nombre_comercial']) : '' ?>">
                            </div>

                            <!---Correo ---->
                            <div class="col-md-4">
                                <label for="correo" class="form-label">Correo:</label>
                                <input type="email" name="correo" id="correo" class="form-control" value="<?= $edit_mode ? htmlspecialchars($cliente['correo']) : '' ?>" required>
                            </div>

                            <?php 
                                include('forms/consumidor.php');
                                include('forms/empresa.php');
                                include('forms/extranjero.php');
                                include('forms/proveedor.php');  
                            ?>

                        </div>

                    </div>
                    <div class="card-footer text-center">
                        <button type="submit" name="accion" 
                            value="<?= $edit_mode ? 'Modificar' : 'Agregar' ?>" 
                            class="btn <?= $edit_mode ? 'btn-warning' : 'btn-primary' ?>">
                            <?= $edit_mode ? 'Actualizar' : 'Guardar' ?>
                        </button>
                        
                    </div>
                </form>

            </div>
        </div>

        <div class="card-body">

            <div class="table-responsive">
                <table id="tablaClientes" class="table">
                    <thead>
                        <tr>
                            <th>Razon Social</th>
                            <th>Nombre Comercial</th>
                            <th>Telefono</th>
                            <th>Direccion</th>
                            <th>Nº Documento</th>
                            <th>NRC</th>
                            <th>Correo</th>
                            <th width="5rem" class="flex">Acción</th>
                        </tr>
                    </thead>
                    <tbody id="clienteTableList">
                        <?php foreach ($clientes as $row): ?>
                            <tr>
                                <td><?= htmlspecialchars($row['nombre']) ?></td>
                                <td><?= htmlspecialchars($row['nombre_comercial']) ?></td>
                                <td><?= htmlspecialchars($row['telefono']) ?></td>
                                <td><?= htmlspecialchars($row['direccion']) ?></td>
                                <td><?= htmlspecialchars($row['dui_nit']) ?></td>
                                <td><?= htmlspecialchars($row['nrc']) ?></td>
                                <td><?= htmlspecialchars($row['correo']) ?></td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <form method="POST" class="m-0">
                                            <input type="hidden" name="id_cliente" value="<?= $row['id_catalogo_cliente'] ?>">
                                            <button type="submit" name="accion" value="Seleccionar" class="btn btn-info btn-sm">
                                                <i class="fa-solid fa-pen"></i>
                                            </button>
                                        </form>
                                        <form method="POST" class="m-0" id="formBorrar_<?= $row['id_catalogo_cliente'] ?>">
                                            <input type="hidden" name="id_cliente" value="<?= $row['id_catalogo_cliente'] ?>">
                                            <input type="hidden" name="accion" value="Borrar">  
                                            <button type="button" class="btn-eliminar btn btn-danger btn-sm" data-id="<?= $row['id_catalogo_cliente'] ?>">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

        </div>

</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<script src="js/scripts.js"></script>

<script>

// Pasar los municipios a JavaScript como un objeto agrupado por departamento
const municipiosPorDepartamento = {};
<?php foreach ($todos_los_municipios as $m): ?>
    if (!municipiosPorDepartamento[<?= $m['cod_mh_departamento'] ?>]) {
        municipiosPorDepartamento[<?= $m['cod_mh_departamento'] ?>] = [];
    }
    municipiosPorDepartamento[<?= $m['cod_mh_departamento'] ?>].push({
        id: <?= $m['id_municipio'] ?>,
        nombre: "<?= addslashes($m['municipio']) ?>"
    });
<?php endforeach; ?>

// Función para cargar municipios en un select específico
function cargarMunicipiosEnSelect(departamentoId, selectMunicipio, selectedId = null) {
    const municipios = municipiosPorDepartamento[departamentoId] || [];
    let options = '<option value="">Seleccione municipio</option>';
    municipios.forEach(m => {
        options += `<option value="${m.id}" ${selectedId == m.id ? 'selected' : ''}>${m.nombre}</option>`;
    });
    selectMunicipio.innerHTML = options;
}

// Evento change para cualquier .departamento dentro del formulario visible
$(document).on('change', '.departamento', function() {
    const $departamento = $(this);
    const $formContainer = $departamento.closest('.tipo-form'); // formulario visible actual
    const $municipioSelect = $formContainer.find('.municipio');
    if ($municipioSelect.length) {
        cargarMunicipiosEnSelect($departamento.val(), $municipioSelect[0], null);
    }
});

// Inicializar municipios en modo edición (cuando hay departamento preseleccionado)
<?php if ($edit_mode && !empty($cliente['cod_departamento'])): ?>
    $(document).ready(function() {
        // Buscar el formulario visible actual
        const $formVisible = $('.tipo-form:not(.d-none)');
        const $departamentoVisible = $formVisible.find('.departamento');
        const $municipioVisible = $formVisible.find('.municipio');
        if ($departamentoVisible.length && $municipioVisible.length) {
            // Forzar el valor del departamento (por si no está seleccionado)
            $departamentoVisible.val(<?= $cliente['cod_departamento'] ?>);
            cargarMunicipiosEnSelect(<?= $cliente['cod_departamento'] ?>, $municipioVisible[0], <?= $cliente['cod_municipio'] ?>);
        }
    });
<?php endif; ?>

    // Inicializar DataTable (con datos estáticos del HTML)
    $(document).ready(function() {
        $('#tablaClientes').DataTable({
            order: []
        });
    });
</script>

</html>