

document.querySelectorAll('.btn-eliminar').forEach(btn => {
    btn.addEventListener('click', function() {
        const form = this.closest('form');
        Swal.fire({
            title: '¿Eliminar cliente?',
            text: "No podrás revertir esto",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Sí, eliminar',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();  
            }
        });
    });
});


    // Efectos de colapsar formulario
    const collapseElement = document.getElementById('formCliente');
    const icon = document.getElementById('iconToggle');

    collapseElement.addEventListener('show.bs.collapse', function () {
        icon.classList.add('rotate');
        icon.classList.remove('fa-plus');
        icon.classList.add('fa-xmark');

    });

    collapseElement.addEventListener('hide.bs.collapse', function () {
        icon.classList.remove('rotate');
        icon.classList.remove('fa-xmark');
        icon.classList.add('fa-plus');
        $('#clienteForm')[0].reset();

        $('select').val('');
   
        $('.tipo-form').addClass('d-none');
    });

 
    // Función para mostrar/ocultar los formularios según el tipo de cliente
function mostrarFormularioPorTipo() {
    let tipo = $('#tipo_cliente').val();
    // Ocultar todos los formularios específicos
    $('.tipo-form').addClass('d-none');
    // Mostrar el correspondiente
    if (tipo == '1') {
        $('#formConsumidor').removeClass('d-none');
    } else if (tipo == '2') {
        $('#formEmpresa').removeClass('d-none');
    } else if (tipo == '3') {
        $('#formExtranjero').removeClass('d-none');
    } else if (tipo == '4') {
        $('#formProveedor').removeClass('d-none');
    }
}

$(document).ready(function() {
    // Ejecutar al cargar la página (para modo edición)
    mostrarFormularioPorTipo();
    
    // Ejecutar cuando el usuario cambie la selección
    $('#tipo_cliente').on('change', mostrarFormularioPorTipo);
});


    // $('#giro').select2({
    //     placeholder: 'Seleccione un giro',
    //     allowClear: true,
    //     width: '100%'
    // });

    // $('#pais').select2({
    //     placeholder: 'Seleccione un país',
    //     allowClear: true
    // });

    // Habilita todos los campos de los formularios (para que los visibles funcionen)
function enableAllFormFields() {
    document.querySelectorAll('.tipo-form input, .tipo-form select, .tipo-form textarea').forEach(field => {
        field.disabled = false;
    });
}

// Deshabilita los campos dentro de los divs ocultos (clase 'd-none')
function disableHiddenFormFields() {
    document.querySelectorAll('.tipo-form.d-none').forEach(hiddenDiv => {
        hiddenDiv.querySelectorAll('input, select, textarea').forEach(field => {
            field.disabled = true;
        });
    });
}

// Modifica la función que muestra/oculta según tipo de cliente
// (debes reemplazar la función actual 'mostrarFormularioPorTipo' por esta)
window.mostrarFormularioPorTipo = function() {
    enableAllFormFields();  // Primero habilitar todos
    let tipo = $('#tipo_cliente').val();
    $('.tipo-form').addClass('d-none');
    if (tipo == '1') $('#formConsumidor').removeClass('d-none');
    else if (tipo == '2') $('#formEmpresa').removeClass('d-none');
    else if (tipo == '3') $('#formExtranjero').removeClass('d-none');
    else if (tipo == '4') $('#formProveedor').removeClass('d-none');
};

// Interceptar el envío del formulario para deshabilitar campos ocultos
document.getElementById('clienteForm').addEventListener('submit', function() {
    disableHiddenFormFields();
});



