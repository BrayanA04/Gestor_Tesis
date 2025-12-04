<!DOCTYPE html>
<html lang="es" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Préstamos - UNEFA</title>
    
    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    
    <!-- CSS personalizado -->
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
</head>
<body>
    <!-- Container principal -->
    <div class="container-fluid g-0 min-vh-100">
        <!-- Header -->
        <header class="bg-primary bg-gradient border-bottom border-5 border-warning">
            <div class="container py-3">
                <div class="row align-items-center">
                    <div class="col-md-2 text-center">
                        <div class="bg-white rounded-circle p-3 d-inline-block">
                            <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/1/11/Escudo_UNEFA.svg/800px-Escudo_UNEFA.svg.png" 
                                 alt="Escudo UNEFA" 
                                 class="img-fluid" 
                                 style="max-height: 80px;">
                        </div>
                    </div>
                    <div class="col-md-10">
                        <h1 class="h4 text-white mb-1">UNEFA - Biblioteca Digital</h1>
                        <h2 class="h6 text-warning mb-0">Sistema de Registro de Préstamos de Tesis</h2>
                    </div>
                </div>
            </div>
        </header>

        <!-- Contenido principal -->
        <main class="container my-4">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <!-- Alert informativo -->
                    <div class="alert alert-info mb-4" role="alert">
                        <i class="bi bi-info-circle-fill"></i> 
                        <strong>Sistema de Registro</strong> - Complete el formulario para registrar un nuevo préstamo de tesis.
                    </div>

                    <!-- Formulario completo -->
                    <div class="card border-primary shadow">
                        <div class="card-header bg-primary text-white">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-journal-plus me-2"></i>
                                <h4 class="card-title mb-0">Registro de Préstamo de Tesis</h4>
                            </div>
                        </div>
                        
                        <div class="card-body">
                            <form id="tesis-form">
                                <!-- Sección 1: Datos del Préstamo -->
                                <div class="mb-4">
                                    <h5 class="border-bottom pb-2 mb-3 text-primary">
                                        <i class="bi bi-calendar-check me-2"></i>Datos del Préstamo
                                    </h5>
                                    
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label for="fecha" class="form-label">
                                                <i class="bi bi-calendar"></i> Fecha de Registro
                                            </label>
                                            <input type="date" class="form-control" id="fecha" required>
                                        </div>
                                        
                                        <div class="col-md-6">
                                            <label for="estado" class="form-label">
                                                <i class="bi bi-check-circle"></i> Estado del Préstamo
                                            </label>
                                            <select class="form-select" id="estado" required>
                                                <option value="Prestado" selected>Prestado</option>
                                                <option value="Devuelto">Devuelto</option>
                                                <option value="En consulta">En consulta</option>
                                                <option value="Reservado">Reservado</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <!-- Sección 2: Datos del Solicitante -->
                                <div class="mb-4">
                                    <h5 class="border-bottom pb-2 mb-3 text-primary">
                                        <i class="bi bi-person me-2"></i>Datos del Solicitante
                                    </h5>
                                    
                                    <div class="row g-3">
                                        <div class="col-md-12 mb-3">
                                            <label for="nombre" class="form-label">
                                                <i class="bi bi-person-badge"></i> Nombres y Apellidos
                                            </label>
                                            <input type="text" class="form-control" id="nombre" 
                                                   placeholder="Ingrese nombre completo del solicitante" required>
                                        </div>
                                        
                                        <div class="col-md-6">
                                            <label for="cedula" class="form-label">
                                                <i class="bi bi-card-text"></i> Cédula de Identidad
                                            </label>
                                            <input type="text" class="form-control" id="cedula" 
                                                   placeholder="Ej: V-12345678" required>
                                        </div>
                                        
                                        <div class="col-md-6">
                                            <label for="telefono" class="form-label">
                                                <i class="bi bi-telephone"></i> Número de Teléfono
                                            </label>
                                            <input type="tel" class="form-control" id="telefono" 
                                                   placeholder="Ej: 0412-1234567" required>
                                        </div>
                                    </div>
                                </div>

                                <!-- Sección 3: Programa y Maestría -->
                                <div class="mb-4">
                                    <h5 class="border-bottom pb-2 mb-3 text-primary">
                                        <i class="bi bi-mortarboard me-2"></i>Programa Académico
                                    </h5>
                                    
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label for="programa" class="form-label">
                                                <i class="bi bi-bookmark"></i> Programa
                                            </label>
                                            <select class="form-select" id="programa" required>
                                                <option value="" selected disabled>Seleccionar Programa</option>
                                                <option value="Maestría">Maestría</option>
                                                <option value="Especialización">Especialización</option>
                                                <option value="Doctorado">Doctorado</option>
                                                <option value="Post Doctorado">Post Doctorado</option>
                                            </select>
                                        </div>
                                        
                                        <div class="col-md-6">
                                            <label for="maestria" class="form-label">
                                                <i class="bi bi-award"></i> Maestría
                                            </label>
                                            <select class="form-select" id="maestria" required>
                                                <option value="" selected disabled>Seleccionar Maestría</option>
                                                <option value="Recursos Humanos">Recursos Humanos</option>
                                                <option value="Logística">Logística</option>
                                                <option value="Mantenimiento">Mantenimiento</option>
                                                <option value="Ambiental">Ambiental</option>
                                                <option value="Ciencia Jurídica M.">Ciencia Jurídica M.</option>
                                                <option value="Tecnología Educativa">Tecnología Educativa</option>
                                                <option value="Tecnología de la I. C.">Tecnología de la I. C.</option>
                                                <option value="Gobierno Electrónico">Gobierno Electrónico</option>
                                                <option value="Educación Superior">Educación Superior</option>
                                                <option value="Extracción Crudos P.">Extracción Crudos P.</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <!-- Sección 4: Datos de la Tesis -->
                                <div class="mb-4">
                                    <h5 class="border-bottom pb-2 mb-3 text-primary">
                                        <i class="bi bi-journal-text me-2"></i>Datos de la Tesis/Libro
                                    </h5>
                                    
                                    <div class="row g-3">
                                        <div class="col-md-12 mb-3">
                                            <label for="tesis" class="form-label">
                                                <i class="bi bi-journal-bookmark"></i> Título de la Tesis/Libro
                                            </label>
                                            <input type="text" class="form-control" id="tesis" 
                                                   placeholder="Ingrese el título completo de la tesis o libro" required>
                                        </div>
                                        
                                        <div class="col-md-12 mb-3">
                                            <label for="autor" class="form-label">
                                                <i class="bi bi-pencil"></i> Autor(es) de la Tesis
                                            </label>
                                            <input type="text" class="form-control" id="autor" 
                                                   placeholder="Ingrese el autor o autores de la tesis" required>
                                        </div>
                                    </div>
                                </div>

                                <!-- Sección 5: Autorización -->
                                <div class="mb-4">
                                    <h5 class="border-bottom pb-2 mb-3 text-primary">
                                        <i class="bi bi-person-check me-2"></i>Autorización
                                    </h5>
                                    
                                    <div class="row g-3">
                                        <div class="col-md-12">
                                            <label for="autorizado" class="form-label">
                                                <i class="bi bi-person-bounding-box"></i> Autorizado por
                                            </label>
                                            <input type="text" class="form-control" id="autorizado" 
                                                   placeholder="Ingrese el nombre de quien autoriza el préstamo" required>
                                        </div>
                                    </div>
                                </div>

                                <!-- Botones de acción -->
                                <div class="mt-5">
                                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                        <button type="reset" class="btn btn-outline-secondary me-md-2">
                                            <i class="bi bi-x-circle"></i> Limpiar Formulario
                                        </button>
                                        <button type="submit" class="btn btn-success">
                                            <i class="bi bi-save"></i> Guardar Registro
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                        
                        <div class="card-footer bg-light">
                            <div class="row">
                                <div class="col-md-6">
                                    <small class="text-muted">
                                        <i class="bi bi-clock"></i> Último registro: 
                                        <span id="ultimo-registro">Ninguno</span>
                                    </small>
                                </div>
                                <div class="col-md-6 text-end">
                                    <small class="text-muted">
                                        <i class="bi bi-info-circle"></i> Todos los campos son obligatorios
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Instrucciones -->
                    <div class="card mt-4 border-info">
                        <div class="card-header bg-info text-white">
                            <i class="bi bi-question-circle"></i> Instrucciones de Uso
                        </div>
                        <div class="card-body">
                            <ol class="mb-0">
                                <li>Complete todos los campos del formulario</li>
                                <li>Verifique que la información sea correcta</li>
                                <li>Presione "Guardar Registro" para almacenar la información</li>
                                <li>Use "Limpiar Formulario" para empezar uno nuevo</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <!-- Footer simple -->
        <footer class="bg-dark text-white mt-5">
            <div class="container py-3">
                <div class="row">
                    <div class="col-12 text-center">
                        <p class="mb-1">Universidad Nacional Experimental Politécnica de la Fuerza Armada</p>
                        <p class="mb-0 small text-muted">Sistema de Registro de Préstamos de Tesis - Versión 1.0</p>
                    </div>
                </div>
            </div>
        </footer>
    </div>

    <!-- Bootstrap JS Bundle con Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <!-- JS personalizado -->
    <script src="{{ asset('js/script.js') }}"></script>
</body>
</html>