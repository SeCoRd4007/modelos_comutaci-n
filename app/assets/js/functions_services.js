// Estado de la tabla de servicios.
// Además de paginación, aquí se guardó el filtro por cliente para conectar
// la vista de clientes con la de servicios mediante la URL.
var serviceTableState = {
  currentPage: 1,
  perPage: 10,
  clientIdFilter: ""
};

// Obtiene únicamente filas reales de servicios.
function getServiceRows() {
  return $("#service-table-body tr").filter(function () {
    var $cells = $(this).find("td");
    return !($cells.length === 1 && $cells.attr("colspan") === "5");
  });
}

// Obtiene filas temporales o mensajes del sistema.
function getServiceSystemRows() {
  return $("#service-table-body tr").filter(function () {
    var $cells = $(this).find("td");
    return $cells.length === 1 && $cells.attr("colspan") === "5";
  });
}

// Genera la paginación dinámica para servicios.
function renderServicePagination(totalRows) {
  var $pagination = $("#service-pagination-controls");
  var $info = $("#service-pagination-info");

  if ($pagination.length === 0 || $info.length === 0) {
    return;
  }

  $pagination.empty();

  if (totalRows === 0) {
    $info.text("Mostrando 0 servicios");
    return;
  }

  var totalPages = Math.max(1, Math.ceil(totalRows / serviceTableState.perPage));
  var currentPage = Math.min(serviceTableState.currentPage, totalPages);
  var start = (currentPage - 1) * serviceTableState.perPage + 1;
  var end = Math.min(start + serviceTableState.perPage - 1, totalRows);

  serviceTableState.currentPage = currentPage;
  $info.text("Mostrando " + start + " a " + end + " de " + totalRows + " servicios");

  var previousDisabled = currentPage === 1 ? " disabled" : "";
  $pagination.append(
    "<li class='page-item" + previousDisabled + "'>" +
      "<a class='page-link' href='#' data-page='" + (currentPage - 1) + "' aria-label='Anterior'>&laquo;</a>" +
    "</li>"
  );

  for (var page = 1; page <= totalPages; page++) {
    var activeClass = page === currentPage ? " active" : "";
    $pagination.append(
      "<li class='page-item" + activeClass + "'>" +
        "<a class='page-link' href='#' data-page='" + page + "'>" + page + "</a>" +
      "</li>"
    );
  }

  var nextDisabled = currentPage === totalPages ? " disabled" : "";
  $pagination.append(
    "<li class='page-item" + nextDisabled + "'>" +
      "<a class='page-link' href='#' data-page='" + (currentPage + 1) + "' aria-label='Siguiente'>&raquo;</a>" +
    "</li>"
  );
}

// Filtra y pagina la tabla de servicios.
// Aquí también se aplica el filtro por cliente cuando la página fue abierta
// desde la tabla de clientes con el parámetro ?client_id=...
function renderServiceTable() {
  var $searchInput = $("#service-search");
  var query = $searchInput.length ? ($searchInput.val() || "").toLowerCase().trim() : "";
  var $rows = getServiceRows();
  var $systemRows = getServiceSystemRows();
  var filteredRows = [];

  $("#service-search-empty-row").remove();
  $systemRows.hide();
  $rows.hide();

  $rows.each(function () {
    var $row = $(this);
    var rowText = $row.text().toLowerCase();
    var rowClientId = String($row.data("id-client") || "");
    var matchesClient = serviceTableState.clientIdFilter === "" || rowClientId === serviceTableState.clientIdFilter;

    if (matchesClient && (query === "" || rowText.indexOf(query) !== -1)) {
      filteredRows.push($row);
    }
  });

  if ($rows.length === 0) {
    $systemRows.show();
    renderServicePagination(0);
    return;
  }

  if (filteredRows.length === 0) {
    $("#service-table-body").append("<tr id='service-search-empty-row'><td colspan='5'>No se encontraron servicios</td></tr>");
    renderServicePagination(0);
    return;
  }

  var totalPages = Math.max(1, Math.ceil(filteredRows.length / serviceTableState.perPage));
  if (serviceTableState.currentPage > totalPages) {
    serviceTableState.currentPage = totalPages;
  }

  var startIndex = (serviceTableState.currentPage - 1) * serviceTableState.perPage;
  var endIndex = startIndex + serviceTableState.perPage;

  for (var i = startIndex; i < endIndex && i < filteredRows.length; i++) {
    filteredRows[i].show();
  }

  renderServicePagination(filteredRows.length);
}

// Carga todos los servicios desde el CRUD de lectura.
function getAllServices() {
  $.ajax({
    url: "CRUD/read.php",
    method: "POST",
    beforeSend: function () {
      $("#service-table-body").html("<tr><td colspan='5'>Cargando datos...</td></tr>");
      $("#service-pagination-controls").empty();
      $("#service-pagination-info").text("Cargando servicios...");
    },
    success: function (response) {
      $("#service-table-body").html(response);
      serviceTableState.currentPage = 1;
      renderServiceTable();
    },
    error: function (xhr) {
      console.log(xhr.responseText);
      $("#service-table-body").html("<tr><td colspan='5'>Error cargando datos</td></tr>");
      $("#service-pagination-controls").empty();
      $("#service-pagination-info").text("No fue posible cargar servicios");
    }
  });
}

// Muestra un aviso visual cuando la tabla está filtrada por un cliente específico.
// Esto ayuda a entender por qué no se ven todos los servicios al entrar desde clientes.
function syncServiceClientFilterBanner() {
  var $banner = $("#service-client-filter-banner");
  var $text = $("#service-client-filter-text");

  if ($banner.length === 0 || $text.length === 0) {
    return;
  }

  if (serviceTableState.clientIdFilter === "") {
    $banner.addClass("d-none");
    $text.text("");
    return;
  }

  $text.text("Mostrando servicios del cliente con ID " + serviceTableState.clientIdFilter);
  $banner.removeClass("d-none");
}

// Inicializa la vista de servicios.
// Si la URL trae client_id, se guarda para filtrar la tabla automáticamente.
$(document).ready(function () {
  var $perPageSelect = $("#service-per-page-select");
  var params = new URLSearchParams(window.location.search);
  var clientId = params.get("client_id");

  if ($perPageSelect.length) {
    serviceTableState.perPage = parseInt($perPageSelect.val(), 10) || 10;
  }

  if (clientId) {
    serviceTableState.clientIdFilter = clientId;
  }

  syncServiceClientFilterBanner();
  getAllServices();
});

// Búsqueda en tiempo real sobre servicios.
$(document).on("input", "#service-search", function () {
  serviceTableState.currentPage = 1;
  renderServiceTable();
});

// Enter ejecuta el mismo filtro de búsqueda.
$(document).on("keydown", "#service-search", function (e) {
  if (e.key === "Enter") {
    e.preventDefault();
    serviceTableState.currentPage = 1;
    renderServiceTable();
  }
});

// La lupa ejecuta el mismo flujo de búsqueda.
$(document).on("click", "#service-search-button", function () {
  serviceTableState.currentPage = 1;
  renderServiceTable();
});

// Cambio de cantidad de servicios visibles por página.
$(document).on("change", "#service-per-page-select", function () {
  serviceTableState.perPage = parseInt($(this).val(), 10) || 10;
  serviceTableState.currentPage = 1;
  renderServiceTable();
});

// Permite quitar el filtro por cliente y volver a ver todos los servicios.
// Además limpia el parámetro de la URL para que el estado quede consistente.
$(document).on("click", "#clear-service-client-filter", function () {
  serviceTableState.clientIdFilter = "";
  serviceTableState.currentPage = 1;
  syncServiceClientFilterBanner();

  var url = new URL(window.location.href);
  url.searchParams.delete("client_id");
  window.history.replaceState({}, "", url.pathname + url.search);

  renderServiceTable();
});

// Navegación entre páginas de servicios.
$(document).on("click", "#service-pagination-controls .page-link", function (e) {
  e.preventDefault();

  var $item = $(this).closest(".page-item");
  if ($item.hasClass("disabled") || $item.hasClass("active")) {
    return;
  }

  serviceTableState.currentPage = parseInt($(this).data("page"), 10) || 1;
  renderServiceTable();
});

// Alta de servicios por AJAX.
// El cliente se elige desde un select con nombres visibles, pero el valor que
// se envía al backend sigue siendo el id_client real.
$(document).on("submit", "#formAddService", function (e) {
  e.preventDefault();

  var data = {
    id_service: $("#add_id_service").val(),
    id_client: $("#add_id_client").val(),
    name: $("#add_name").val(),
    description: $("#add_description").val()
  };

  $.ajax({
    url: "CRUD/create.php",
    method: "POST",
    data: data,
    dataType: "json",
    success: function (res) {
      if (res.ok) {
        $("#formAddService")[0].reset();
        $("#add_id_client").val("");
        bootstrap.Modal.getInstance(document.getElementById("addServiceModal")).hide();
        getAllServices();
      } else {
        alert("âŒ " + res.msg);
      }
    },
    error: function (xhr) {
      alert("âŒ AJAX error\n" + xhr.status + "\n" + xhr.responseText);
    }
  });
});

// Carga el servicio seleccionado dentro del modal de edición.
$(document).on("click", ".btn-edit-service", function () {
  $("#edit_id_service").val($(this).data("id_service"));
  $("#edit_id_client").val(String($(this).data("id_client")));
  $("#edit_name").val($(this).data("name"));
  $("#edit_description").val($(this).data("description"));
});

// Cada vez que se abre el modal de alta se reinicia el formulario y el cliente
// vuelve al placeholder "Seleccione cliente" para no arrastrar selecciones previas.
$(document).on("show.bs.modal", "#addServiceModal", function () {
  $("#formAddService")[0].reset();
  $("#add_id_client").val("");
});

// Edición de servicios por AJAX.
$(document).on("submit", "#formEditService", function (e) {
  e.preventDefault();

  var data = {
    id_service: $("#edit_id_service").val(),
    id_client: $("#edit_id_client").val(),
    name: $("#edit_name").val(),
    description: $("#edit_description").val()
  };

  $.ajax({
    url: "CRUD/update.php",
    method: "POST",
    data: data,
    dataType: "json",
    success: function (res) {
      if (res.ok) {
        bootstrap.Modal.getInstance(document.getElementById("editServiceModal")).hide();
        getAllServices();
      } else {
        alert("âŒ " + res.msg);
      }
    },
    error: function (xhr) {
      alert("âŒ AJAX error\n" + xhr.status + "\n" + xhr.responseText);
    }
  });
});

// Eliminación de servicios por AJAX con confirmación previa.
$(document).on("click", ".btn-delete-service", function () {
  var idService = $(this).data("id_service");

  if (!confirm("Â¿Seguro que deseas eliminar el servicio con ID " + idService + "?")) return;

  $.ajax({
    url: "CRUD/delete.php",
    method: "POST",
    data: { id_service: idService },
    dataType: "json",
    success: function (res) {
      if (res.ok) {
        getAllServices();
      } else {
        alert("âŒ " + res.msg);
      }
    },
    error: function (xhr) {
      alert("âŒ AJAX error\n" + xhr.status + "\n" + xhr.responseText);
    }
  });
});
