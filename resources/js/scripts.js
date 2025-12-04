$(document).ready(function() {
    // Establecer fecha actual en el formulario
    const hoy = new Date().toISOString().split('T')[0];
    $('#fecha').val(hoy);
    
    // Variable para almacenar el último registro
    let ultimoRegistro = null;

    // Manejar envío del formulario
    $('#tesis-form').submit(function(e) {
        e.preventDefault();
        
        // Validar formulario
        if (!this.checkValidity()) {
            e.stopPropagation();
            this.classList.add('was-validated');
            return false;
        }
        
        // Obtener datos del formulario
        const registro = {
            fecha: $('#fecha').val(),
            estado: $('#estado').val(),
            nombre: $('#nombre').val(),
            cedula: $('#cedula').val(),
            telefono: $('#telefono').val(),
            programa: $('#programa').val(),
            maestria: $('#maestria').val(),
            tesis: $('#tesis').val(),
            autor: $('#autor').val(),
            autorizado: $('#autorizado').val()
        };
        
        // Guardar como último registro
        ultimoRegistro = registro;
        
        // Mostrar mensaje de éxito
        mostrarMensajeExito(registro);
        
        // Actualizar información del último registro
        actualizarUltimoRegistro();
        
        // Aquí es donde normalmente enviarías los datos al servidor
        console.log('Datos a enviar al servidor:', registro);
        
        // Simular envío exitoso
        setTimeout(() => {
            // Limpiar formulario después de guardar
            limpiarFormulario();
            
            // Mostrar notificación de éxito
            mostrarNotificacion('Registro guardado exitosamente', 'success');
        }, 500);
        
        return true;
    });

    // Función para mostrar mensaje de éxito
    function mostrarMensajeExito(registro) {
        // Crear mensaje con datos del registro
        const fechaFormateada = new Date(registro.fecha).toLocaleDateString('es-ES');
        
        const mensajeHTML = `
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <div class="d-flex">
                    <div class="me-3">
                        <i class="bi bi-check-circle-fill fs-4"></i>
                    </div>
                    <div>
                        <h6 class="alert-heading">¡Registro guardado exitosamente!</h6>
                        <p class="mb-1"><strong>Solicitante:</strong> ${registro.nombre}</p>
                        <p class="mb-1"><strong>Tesis:</strong> ${registro.tesis}</p>
                        <p class="mb-0"><strong>Fecha:</strong> ${fechaFormateada}</p>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        `;
        
        // Insertar mensaje antes del formulario
        $('main .container').prepend(mensajeHTML);
        
        // Auto-eliminar después de 8 segundos
        setTimeout(() => {
            $('.alert').alert('close');
        }, 8000);
    }

    // Función para actualizar información del último registro
    function actualizarUltimoRegistro() {
        if (ultimoRegistro) {
            const fechaFormateada = new Date(ultimoRegistro.fecha).toLocaleDateString('es-ES');
            $('#ultimo-registro').text(`${fechaFormateada} - ${ultimoRegistro.nombre}`);
        }
    }

    // Función para limpiar formulario
    function limpiarFormulario() {
        $('#tesis-form')[0].reset();
        $('#tesis-form').removeClass('was-validated');
        
        // Restablecer fecha actual
        $('#fecha').val(hoy);
        
        // Restablecer estado a "Prestado"
        $('#estado').val('Prestado');
    }

    // Función para mostrar notificación
    function mostrarNotificacion(mensaje, tipo) {
        // Crear elemento de notificación
        const notificacion = document.createElement('div');
        notificacion.className = `toast align-items-center text-bg-${tipo === 'success' ? 'success' : 'danger'} border-0`;
        notificacion.setAttribute('role', 'alert');
        
        notificacion.innerHTML = `
            <div class="d-flex">
                <div class="toast-body">
                    <i class="bi ${tipo === 'success' ? 'bi-check-circle' : 'bi-exclamation-circle'} me-2"></i>
                    ${mensaje}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        `;
        
        // Agregar al contenedor
        document.body.appendChild(notificacion);
        
        // Mostrar notificación
        const toast = new bootstrap.Toast(notificacion);
        toast.show();
        
        // Eliminar después de mostrar
        notificacion.addEventListener('hidden.bs.toast', function() {
            document.body.removeChild(notificacion);
        });
    }

    // Validación en tiempo real
    $('#tesis-form input, #tesis-form select').on('blur', function() {
        if (this.checkValidity()) {
            $(this).addClass('is-valid').removeClass('is-invalid');
        } else {
            $(this).addClass('is-invalid').removeClass('is-valid');
        }
    });

    // Manejar evento de limpieza del formulario
    $('#tesis-form button[type="reset"]').click(function() {
        setTimeout(() => {
            $('#tesis-form').removeClass('was-validated');
            $('#tesis-form input, #tesis-form select').removeClass('is-valid is-invalid');
            $('#fecha').val(hoy);
        }, 100);
    });

    // Efecto visual al pasar sobre campos
    $('.form-control, .form-select').hover(
        function() {
            $(this).addClass('shadow-sm');
        },
        function() {
            $(this).removeClass('shadow-sm');
        }
    );
});