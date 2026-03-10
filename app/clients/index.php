<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Servicampo Cali - Clientes</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes" />
    <link rel="preload" href="../assets/css/adminlte.css" as="style" />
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
                <a href="../index.html" class="brand-link">
                    <img src="../assets/img/servicampoLogo.png" alt="Servicampo Cali"
                        class="brand-image opacity-75 shadow" />
                    <span class="brand-text fw-light">Servicampo Cali</span>
                </a>
            </div>
            <div class="sidebar-wrapper">
                <nav class="mt-2">
                    <!--begin::Sidebar Menu-->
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
                                    <a href="../clients/index.php" class="nav-link active">
                                        <i class="nav-icon fa-solid fa-users"></i>
                                        <p>Clientes</p>
                                    </a>
                                </li>
                            </ul>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="../services/index.php" class="nav-link">
                                        <i class="nav-icon fa-solid fa-screwdriver-wrench"></i>
                                        <p>Servicios</p>
                                    </a>
                                </li>
                            </ul>
                        </li>
                    </ul>
                    <!--end::Sidebar Menu-->
                </nav>
            </div>
        </aside>
        <div class="container text-center">
            <div class="row">
                <div class="col">
                    <h2>Clientes Servicampo</h2>
                </div>
                <div class="row">
                    <div class="col">
                        <div class="input-group mb-3">
                            <input type="text" class="form-control" id="client-search" placeholder="Buscar cliente..."
                                aria-label="Buscar cliente..." aria-describedby="client-search-button">
                            <button class="btn btn-outline-secondary" type="button" id="client-search-button"><i
                                    class="fa-solid fa-magnifying-glass"></i></button>
                        </div>
                    </div>
                    <div class="col">
                    </div>
                    <div class="col">
                        <button type="button" class="btn btn-outline-success" data-bs-toggle="modal"
                            data-bs-target="#addModal"><i class="fa-solid fa-plus"></i></button>
                        <div class="modal fade" id="addModal" tabindex="-1" aria-labelledby="addModalLabel"
                            aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h1 class="modal-title fs-5" id="addModalLabel">Agregar cliente</h1>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Cerrar"></button>
                                    </div>

                                    <div class="modal-body">
                                        <form id="formAddClient" class="row g-3">

                                            <div class="col-md-12">
                                                <div class="form-floating mb-3">
                                                    <input type="number" class="form-control" id="add_id"
                                                        placeholder="1234567890" required>
                                                    <label for="add_id">Cedula*</label>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-floating mb-3">
                                                    <input type="text" class="form-control" id="add_name"
                                                        placeholder="Jane" required>
                                                    <label for="add_name">Nombre*</label>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-floating mb-3">
                                                    <input type="text" class="form-control" id="add_lastname"
                                                        placeholder="Doe" required>
                                                    <label for="add_lastname">Apellido*</label>
                                                </div>
                                            </div>

                                            <div class="col-md-12">
                                                <div class="form-floating mb-3">
                                                    <input type="email" class="form-control" id="add_email"
                                                        placeholder="name@example.com">
                                                    <label for="add_email">Email*</label>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-floating mb-3">
                                                    <input type="text" class="form-control" id="add_address"
                                                        placeholder="Carrera 27 #3-A45">
                                                    <label for="add_address">Direccion*</label>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-floating mb-3">
                                                    <input type="number" class="form-control" id="add_phone"
                                                        placeholder="3214567890">
                                                    <label for="add_phone">Telefono*</label>
                                                </div>
                                            </div>

                                        </form>
                                    </div>

                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-outline-danger"
                                            data-bs-dismiss="modal">Cancelar</button>

                                        <button type="submit" class="btn btn-outline-success" form="formAddClient">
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
                                    <h3 class="card-title">Tabla clientes</h3>
                                </div>
                                <!-- /.card-header -->
                                <div class="card-body">
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th>ID</th>
                                                <th>Nombre</th>
                                                <th>Apellido</th>
                                                <th>Teléfono</th>
                                                <th>Email</th>
                                                <th>Dirección</th>
                                                <th>Acciones</th>
                                            </tr>
                                        </thead>
                                        <tbody id="table-body"></tbody>
                                    </table>
                                </div>
                                <!-- /.card-body -->
                                <div class="card-footer clearfix">
                                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                                        <div class="d-flex align-items-center gap-2">
                                            <label for="per-page-select" class="mb-0">Ver</label>
                                            <select id="per-page-select" class="form-select form-select-sm w-auto">
                                                <option value="5">5</option>
                                                <option value="10" selected>10</option>
                                                <option value="25">25</option>
                                                <option value="50">50</option>
                                            </select>
                                            <span>clientes</span>
                                        </div>
                                        <span id="pagination-info" class="text-body-secondary small"></span>
                                        <ul id="pagination-controls" class="pagination pagination-sm m-0"></ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel"
                    aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h1 class="modal-title fs-5" id="editModalLabel">Editar cliente</h1>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Cerrar"></button>
                            </div>
                            <div class="modal-body">
                                <form id="formEditClient" class="row g-3">

                                    <div class="col-md-12">
                                        <div class="form-floating mb-3">
                                            <input type="number" class="form-control" id="edit_id" placeholder="ID*"
                                                readonly>
                                            <label for="edit_id">Cedula*</label>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-floating mb-3">
                                            <input type="text" class="form-control" id="edit_name" placeholder="Nombre*"
                                                required>
                                            <label for="edit_name">Nombre*</label>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-floating mb-3">
                                            <input type="text" class="form-control" id="edit_lastname"
                                                placeholder="Apellido*" required>
                                            <label for="edit_lastname">Apellido*</label>
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <div class="form-floating mb-3">
                                            <input type="email" class="form-control" id="edit_email"
                                                placeholder="Email*">
                                            <label for="edit_email">Email*</label>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-floating mb-3">
                                            <input type="text" class="form-control" id="edit_address"
                                                placeholder="Dirección*">
                                            <label for="edit_address">Dirección*</label>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-floating mb-3">
                                            <input type="number" class="form-control" id="edit_phone"
                                                placeholder="Teléfono*">
                                            <label for="edit_phone">Teléfono*</label>
                                        </div>
                                    </div>

                                </form>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-outline-danger"
                                    data-bs-dismiss="modal">Cancelar</button>
                                <button type="submit" class="btn btn-outline-warning"
                                    form="formEditClient">Editar</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="../assets/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/functions.js"></script>
    <script src="../assets/js/adminlte.js"></script>
</body>
</html>


