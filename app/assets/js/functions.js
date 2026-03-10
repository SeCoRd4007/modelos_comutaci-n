// Estado global de la tabla de clientes.
// Se agregó para controlar paginación y cantidad de filas visibles sin recargar la página.
var clientTableState = {
  currentPage: 1,
  perPage: 10
};

// Devuelve solo las filas reales de clientes.
// Excluye filas de sistema como "Cargando datos" o mensajes vacíos para que
// búsqueda y paginación trabajen solo con registros válidos.
function getClientRows() {
  return $("#table-body tr").filter(function () {
    var $cells = $(this).find("td");
    return !($cells.length === 1 && $cells.attr("colspan") === "7");
  });
}

// Devuelve filas de estado del sistema para poder ocultarlas o mostrarlas
// dependiendo del momento de carga o del resultado de la búsqueda.
function getSystemRows() {
  return $("#table-body tr").filter(function () {
    var $cells = $(this).find("td");
    return $cells.length === 1 && $cells.attr("colspan") === "7";
  });
}

// Construye la paginación dinámica.
// Este bloque reemplaza la paginación estática del HTML y genera los números
// según la cantidad real de clientes y la opción "Ver X clientes".
function renderPagination(totalRows) {
  var $pagination = $("#pagination-controls");
  var $info = $("#pagination-info");

  if ($pagination.length === 0 || $info.length === 0) {
    return;
  }

  $pagination.empty();

  if (totalRows === 0) {
    $info.text("Mostrando 0 clientes");
    return;
  }

  var totalPages = Math.max(1, Math.ceil(totalRows / clientTableState.perPage));
  var currentPage = Math.min(clientTableState.currentPage, totalPages);
  var start = (currentPage - 1) * clientTableState.perPage + 1;
  var end = Math.min(start + clientTableState.perPage - 1, totalRows);

  clientTableState.currentPage = currentPage;
  $info.text("Mostrando " + start + " a " + end + " de " + totalRows + " clientes");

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

// Aplica dos comportamientos sobre la misma tabla:
// 1. búsqueda por texto
// 2. paginación sobre el resultado filtrado
// Se hizo así para evitar que búsqueda y paginación se contradigan.
function renderClientTable() {
  var $searchInput = $("#client-search");
  var query = $searchInput.length ? ($searchInput.val() || "").toLowerCase().trim() : "";
  var $rows = getClientRows();
  var $systemRows = getSystemRows();
  var filteredRows = [];

  $("#search-empty-row").remove();
  $systemRows.hide();
  $rows.hide();

  $rows.each(function () {
    var $row = $(this);
    var rowText = $row.text().toLowerCase();

    if (query === "" || rowText.indexOf(query) !== -1) {
      filteredRows.push($row);
    }
  });

  if ($rows.length === 0) {
    $systemRows.show();
    renderPagination(0);
    return;
  }

  if (filteredRows.length === 0) {
    $("#table-body").append("<tr id='search-empty-row'><td colspan='7'>No se encontraron clientes</td></tr>");
    renderPagination(0);
    return;
  }

  var totalPages = Math.max(1, Math.ceil(filteredRows.length / clientTableState.perPage));
  if (clientTableState.currentPage > totalPages) {
    clientTableState.currentPage = totalPages;
  }

  var startIndex = (clientTableState.currentPage - 1) * clientTableState.perPage;
  var endIndex = startIndex + clientTableState.perPage;

  for (var i = startIndex; i < endIndex && i < filteredRows.length; i++) {
    filteredRows[i].show();
  }

  renderPagination(filteredRows.length);
}

// Carga todos los clientes desde el CRUD de lectura.
// Cada vez que se crea, edita o elimina un cliente se vuelve a ejecutar para
// refrescar la tabla y recalcular paginación.
function getAllData() {
  $.ajax({
    url: "CRUD/read.php",
    method: "POST",
    beforeSend: function () {
      $("#table-body").html("<tr><td colspan='7'>Cargando datos...</td></tr>");
      $("#pagination-controls").empty();
      $("#pagination-info").text("Cargando clientes...");
    },
    success: function (response) {
      $("#table-body").html(response);
      clientTableState.currentPage = 1;
      renderClientTable();
    },
    error: function (xhr) {
      console.log(xhr.responseText);
      $("#table-body").html("<tr><td colspan='7'>Error cargando datos</td></tr>");
      $("#pagination-controls").empty();
      $("#pagination-info").text("No fue posible cargar clientes");
    }
  });
}

// Inicializa la cantidad de filas por página al cargar la vista.
$(document).ready(function () {
  var $perPageSelect = $("#per-page-select");

  if ($perPageSelect.length) {
    clientTableState.perPage = parseInt($perPageSelect.val(), 10) || 10;
  }

  getAllData();
});

// La búsqueda se actualiza en tiempo real mientras el usuario escribe.
$(document).on("input", "#client-search", function () {
  clientTableState.currentPage = 1;
  renderClientTable();
});

// Enter también ejecuta la búsqueda para mantener el comportamiento esperado del input.
$(document).on("keydown", "#client-search", function (e) {
  if (e.key === "Enter") {
    e.preventDefault();
    clientTableState.currentPage = 1;
    renderClientTable();
  }
});

// La lupa reutiliza exactamente el mismo flujo de filtrado.
$(document).on("click", "#client-search-button", function () {
  clientTableState.currentPage = 1;
  renderClientTable();
});

// Cuando cambia la cantidad de registros visibles, la tabla vuelve a la primera página.
$(document).on("change", "#per-page-select", function () {
  clientTableState.perPage = parseInt($(this).val(), 10) || 10;
  clientTableState.currentPage = 1;
  renderClientTable();
});

// Navegación entre páginas de la tabla de clientes.
$(document).on("click", "#pagination-controls .page-link", function (e) {
  e.preventDefault();

  var $item = $(this).closest(".page-item");
  if ($item.hasClass("disabled") || $item.hasClass("active")) {
    return;
  }

  clientTableState.currentPage = parseInt($(this).data("page"), 10) || 1;
  renderClientTable();
});

// Alta de clientes por AJAX.
// Después de guardar se cierra el modal, se limpia el formulario y se vuelve a
// cargar la tabla para que el nuevo cliente aparezca en la lista.
$(document).on("submit", "#formAddClient", function (e) {
  e.preventDefault();

  var data = {
    id: $("#add_id").val(),
    name: $("#add_name").val(),
    last_name: $("#add_lastname").val(),
    phone: $("#add_phone").val(),
    email: $("#add_email").val(),
    address: $("#add_address").val()
  };

  $.ajax({
    url: "CRUD/create.php",
    method: "POST",
    data: data,
    dataType: "json",
    success: function (res) {
      if (res.ok) {
        $("#formAddClient")[0].reset();
        bootstrap.Modal.getInstance(document.getElementById("addModal")).hide();
        getAllData();
      } else {
        alert("âŒ " + res.msg);
      }
    },
    error: function (xhr) {
      alert("âŒ AJAX error\n" + xhr.status + "\n" + xhr.responseText);
    }
  });
});

// Carga los datos del cliente seleccionado dentro del modal de edición.
$(document).on("click", ".btn-edit", function () {
  $("#edit_id").val($(this).data("id"));
  $("#edit_name").val($(this).data("name"));
  $("#edit_lastname").val($(this).data("last_name"));
  $("#edit_phone").val($(this).data("phone"));
  $("#edit_email").val($(this).data("email"));
  $("#edit_address").val($(this).data("address"));
});

// Edición de clientes por AJAX.
$(document).on("submit", "#formEditClient", function (e) {
  e.preventDefault();

  var data = {
    id: $("#edit_id").val(),
    name: $("#edit_name").val(),
    last_name: $("#edit_lastname").val(),
    phone: $("#edit_phone").val(),
    email: $("#edit_email").val(),
    address: $("#edit_address").val()
  };

  $.ajax({
    url: "CRUD/update.php",
    method: "POST",
    data: data,
    dataType: "json",
    success: function (res) {
      if (res.ok) {
        bootstrap.Modal.getInstance(document.getElementById("editModal")).hide();
        getAllData();
      } else {
        alert("âŒ " + res.msg);
      }
    },
    error: function (xhr) {
      alert("âŒ AJAX error\n" + xhr.status + "\n" + xhr.responseText);
    }
  });
});

// Eliminación de clientes por AJAX con confirmación previa.
$(document).on("click", ".btn-delete", function () {
  var id = $(this).data("id");

  if (!confirm("Â¿Seguro que deseas eliminar el cliente con ID " + id + "?")) return;

  $.ajax({
    url: "CRUD/delete.php",
    method: "POST",
    data: { id: id },
    dataType: "json",
    success: function (res) {
      if (res.ok) {
        getAllData();
      } else {
        alert("âŒ " + res.msg);
      }
    },
    error: function (xhr) {
      alert("âŒ AJAX error\n" + xhr.status + "\n" + xhr.responseText);
    }
  });
});
