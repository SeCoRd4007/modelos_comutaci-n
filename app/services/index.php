<?php
// Se reutiliza la conexión de clientes para no duplicar archivos de conexión.
// Aquí se cargan todos los clientes existentes para poblar los selectores del formulario de servicios.
include("../clients/config/connectdb.php");
$clientsQuery = $myPDO->prepare("SELECT id, name, last_name FROM client ORDER BY name ASC, last_name ASC");
$clientsQuery->execute();
$clientsList = $clientsQuery->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Servicampo Cali - Servicios</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"
        crossorigin="anonymous" />
    <link rel="stylesheet" href="../assets/css/adminlte.css" />
    <link href="../assets/css/bootstrap.min.css" rel="stylesheet">
    <script src="../assets/js/jquery-4.0.0.min.js"></script>
    <script src="../assets/js/fontawesome.js"></script>
</head>
<body class="layout-fixed sidebar-expand-lg sidebar-mini sidebar-open bg-body-tertiary">
    <div class="app-wrapper">
        <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
            <div class="sidebar-brand">
                <!-- El logo lleva al dashboard principal de Servicampo Cali. -->
                <a href="../index.html" class="brand-link">
                    <img src="../assets/img/servicampoLogo.png" alt="Servicampo Cali"
                        class="brand-image opacity-75 shadow" />
                    <span class="brand-text fw-light">Servicampo Cali</span>
                </a>
            </div>
            <div class="sidebar-wrapper">
                <nav class="mt-2">
                    <!-- Sidebar simplificado para distinguir claramente dónde está el usuario:
                         panel principal, clientes o servicios. -->
                    <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="navigation"
                        aria-label="Navegacion principal" data-accordion="false" id="navigation">
                        <li class="nav-item">
                            <a href="../index.html" class="nav-link">
                                <i class="nav-icon bi bi-speedometer2"></i>
                                <p>Panel principal</p>
                            </a>
                        </li>
                        <li class="nav-item menu-open">
                            <a href="#" class="nav-link active">
                                <i class="nav-icon bi bi-table"></i>
                                <p>
                                    Tablas
                                    <i class="nav-arrow bi bi-chevron-right"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="../clients/index.php" class="nav-link">
                                        <i class="nav-icon fa-solid fa-users"></i>
                                        <p>Clientes</p>
                                    </a>
                                </li>
                            </ul>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="../services/index.php" class="nav-link active">
                                        <i class="nav-icon fa-solid fa-screwdriver-wrench"></i>
                                        <p>Servicios</p>
                                    </a>
                                </li>
                            </ul>
                        </li>
                    </ul>
                </nav>
            </div>
        </aside>
        <div class="container text-center">
            <div class="row">
                <div class="col">
                    <h2>Servicios Servicampo</h2>
                </div>
                <div class="col-12 mb-3">
                    <!-- Aviso que aparece solo cuando la vista de servicios fue filtrada
                         desde la tabla de clientes por un id_client específico. -->
                    <div id="service-client-filter-banner" class="alert alert-info d-none d-flex justify-content-between align-items-center">
                        <span id="service-client-filter-text"></span>
                        <button type="button" class="btn btn-sm btn-outline-primary" id="clear-service-client-filter">
                            Ver todos
                        </button>
                    </div>
                </div>
                <div class="row">
                    <div class="col">
                        <!-- Buscador visual de servicios. La lógica vive en functions_services.js -->
                        <div class="input-group mb-3">
                            <input type="text" class="form-control" id="service-search" placeholder="Buscar servicio..."
                                aria-label="Buscar servicio..." aria-describedby="service-search-button">
                            <button class="btn btn-outline-secondary" type="button" id="service-search-button"><i
                                    class="fa-solid fa-magnifying-glass"></i></button>
                        </div>
                    </div>
                    <div class="col"></div>
                    <div class="col">
                        <!-- Modal de creación de servicios.
                             El cliente ya no se escribe manualmente: se elige desde un select
                             con nombres visibles y valores de id reales. -->
                        <button type="button" class="btn btn-outline-success" data-bs-toggle="modal"
                            data-bs-target="#addServiceModal"><i class="fa-solid fa-plus"></i></button>
                        <div class="modal fade" id="addServiceModal" tabindex="-1" aria-labelledby="addServiceModalLabel"
                            aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h1 class="modal-title fs-5" id="addServiceModalLabel">Agregar servicio</h1>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Cerrar"></button>
                                    </div>
                                    <div class="modal-body">
                                        <form id="formAddService" class="row g-3">
                                            <div class="col-md-12">
                                                <div class="form-floating mb-3">
                                                    <input type="number" class="form-control" id="add_id_service"
                                                        placeholder="ID servicio" required>
                                                    <label for="add_id_service">ID servicio*</label>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-floating mb-3">
                                                    <select class="form-select" id="add_id_client" required>
                                                        <!-- Placeholder por defecto para obligar a elegir un cliente
                                                             y evitar que quede seleccionado el último usado. -->
                                                        <option value="" selected>Seleccione cliente</option>
                                                        <?php foreach ($clientsList as $client) : ?>
                                                            <option value="<?= $client['id'] ?>">
                                                                <?= htmlspecialchars($client['name'] . ' ' . $client['last_name']) ?> - ID <?= $client['id'] ?>
                                                            </option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                    <label for="add_id_client">Cliente*</label>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-floating mb-3">
                                                    <input type="text" class="form-control" id="add_name"
                                                        placeholder="Nombre del servicio" required>
                                                    <label for="add_name">Nombre*</label>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-floating mb-3">
                                                    <textarea class="form-control" id="add_description"
                                                        placeholder="Descripcion del servicio" style="height: 120px"></textarea>
                                                    <label for="add_description">Descripcion*</label>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-outline-danger"
                                            data-bs-dismiss="modal">Cancelar</button>
                                        <button type="submit" class="btn btn-outline-success" form="formAddService">
                                            Guardar
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="row">
                    <div class="col">
                        <div class="card mb-4">
                            <div class="card-header">
                                <h3 class="card-title">Tabla servicios</h3>
                            </div>
                            <div class="card-body">
                                <!-- Tabla principal de servicios.
                                     Se llena por AJAX desde services/CRUD/read.php -->
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>ID servicio</th>
                                            <th>ID cliente</th>
                                            <th>Nombre</th>
                                            <th>Descripcion</th>
                                            <th>Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody id="service-table-body"></tbody>
                                </table>
                            </div>
                            <div class="card-footer clearfix">
                                <!-- Controles dinámicos de paginación y cantidad por página. -->
                                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                                    <div class="d-flex align-items-center gap-2">
                                        <label for="service-per-page-select" class="mb-0">Ver</label>
                                        <select id="service-per-page-select" class="form-select form-select-sm w-auto">
                                            <option value="5">5</option>
                                            <option value="10" selected>10</option>
                                            <option value="25">25</option>
                                            <option value="50">50</option>
                                        </select>
                                        <span>servicios</span>
                                    </div>
                                    <span id="service-pagination-info" class="text-body-secondary small"></span>
                                    <ul id="service-pagination-controls" class="pagination pagination-sm m-0"></ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal fade" id="editServiceModal" tabindex="-1" aria-labelledby="editServiceModalLabel"
            aria-hidden="true">
            <!-- Modal de edición de servicios.
                 Reutiliza la misma lista de clientes para permitir cambiar la relación del servicio. -->
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="editServiceModalLabel">Editar servicio</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                            aria-label="Cerrar"></button>
                    </div>
                    <div class="modal-body">
                        <form id="formEditService" class="row g-3">
                            <div class="col-md-12">
                                <div class="form-floating mb-3">
                                    <input type="number" class="form-control" id="edit_id_service" placeholder="ID servicio"
                                        readonly>
                                    <label for="edit_id_service">ID servicio*</label>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-floating mb-3">
                                    <select class="form-select" id="edit_id_client" required>
                                        <option value="">Seleccione cliente</option>
                                        <?php foreach ($clientsList as $client) : ?>
                                            <option value="<?= $client['id'] ?>">
                                                <?= htmlspecialchars($client['name'] . ' ' . $client['last_name']) ?> - ID <?= $client['id'] ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <label for="edit_id_client">Cliente*</label>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-floating mb-3">
                                    <input type="text" class="form-control" id="edit_name"
                                        placeholder="Nombre del servicio" required>
                                    <label for="edit_name">Nombre*</label>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-floating mb-3">
                                    <textarea class="form-control" id="edit_description"
                                        placeholder="Descripcion del servicio" style="height: 120px"></textarea>
                                    <label for="edit_description">Descripcion*</label>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-danger"
                            data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-outline-warning"
                            form="formEditService">Editar</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="../assets/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/functions_services.js"></script>
    <script src="../assets/js/adminlte.js"></script>
</body>
</html>
