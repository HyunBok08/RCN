const API_URL = "../api/castings_api.php";

// 🟢 Mostrar castings en una tabla o lista
function cargarCastings() {
  fetch(API_URL)
    .then(res => res.json())
    .then(data => {
      console.log("Castings:", data);
      // Aquí puedes generar dinámicamente las filas de una tabla o tarjetas
    })
    .catch(err => console.error("Error cargando castings:", err));
}

// 🟡 Crear un nuevo casting
function crearCasting(casting) {
  fetch(API_URL, {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify(casting)
  })
    .then(res => res.json())
    .then(data => {
      alert(data.mensaje || data.error);
      cargarCastings();
    });
}

// 🔵 Editar un casting existente
function editarCasting(casting) {
  fetch(API_URL, {
    method: "PUT",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify(casting)
  })
    .then(res => res.json())
    .then(data => {
      alert(data.mensaje || data.error);
      cargarCastings();
    });
}

// 🔴 Eliminar un casting
function eliminarCasting(id) {
  fetch(API_URL, {
    method: "DELETE",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({ id })
  })
    .then(res => res.json())
    .then(data => {
      alert(data.mensaje || data.error);
      cargarCastings();
    });
}

// Ejecutar al cargar
document.addEventListener("DOMContentLoaded", cargarCastings);




// panel_admin.js

let currentTurn = 1; // Turno inicial

// =================== TURNOS =================== //
function updateTurnDisplay() {
  document.getElementById("currentTurnDisplay").textContent = String(currentTurn).padStart(3, "0");
  document.getElementById("currentTurnStat").textContent = String(currentTurn);
}

function nextTurn() {
  currentTurn++;
  updateTurnDisplay();
}

function previousTurn() {
  if (currentTurn > 1) {
    currentTurn--;
    updateTurnDisplay();
  }
}

function resetTurns() {
  if (confirm("¿Seguro que quieres reiniciar los turnos?")) {
    currentTurn = 1;
    updateTurnDisplay();
  }
}

// =================== ESTADÍSTICAS =================== //
async function loadStats() {
  try {
    const response = await fetch("casting_usuarios.php"); // Archivo que devuelve los registros
    const data = await response.json();

    const total = data.length;
    const waiting = data.filter(item => item.estado === "waiting").length;
    const completed = data.filter(item => item.estado === "completed").length;

    document.getElementById("totalRegistrations").textContent = total;
    document.getElementById("waitingCount").textContent = waiting;
    document.getElementById("completedCount").textContent = completed;

    updateTurnDisplay();
    loadTable(data);
  } catch (error) {
    console.error("Error al cargar estadísticas:", error);
  }
}

// =================== TABLA =================== //
function loadTable(data) {
  const tableBody = document.getElementById("registrationsTable");
  tableBody.innerHTML = "";

  if (data.length === 0) {
    tableBody.innerHTML = `
      <tr>
        <td colspan="10" class="empty-state">
          <div class="empty-state-icon">📭</div>
          <div>No hay registros disponibles</div>
        </td>
      </tr>`;
    return;
  }

  data.forEach((item, index) => {
    const estadoClase =
      item.estado === "completed" ? "status-completed" :
      item.estado === "cancelled" ? "status-cancelled" :
      "status-waiting";

    const fila = `
      <tr>
        <td>${item.foto ? `<img src="${item.foto}" class="avatar">` : `<div class="avatar-placeholder">${item.nombre.charAt(0)}</div>`}</td>
        <td>${String(index + 1).padStart(3, "0")}</td>
        <td>${item.nombre}</td>
        <td>${item.email}</td>
        <td>${item.telefono}</td>
        <td>${item.edad}</td>
        <td>${item.genero}</td>
        <td>${item.ciudad}</td>
        <td>${item.rol}</td>
        <td><span class="status-badge ${estadoClase}">${item.estado}</span></td>
        <td>${item.fecha}</td>
        <td class="action-buttons">
          <button class="action-btn view" onclick="viewDetails(${index})">👁️ Ver</button>
          <button class="action-btn edit" onclick="editRecord(${index})">✏️ Editar</button>
          <button class="action-btn delete" onclick="deleteRecord(${index})">🗑️ Eliminar</button>
        </td>
      </tr>`;
    tableBody.innerHTML += fila;
  });
}

// =================== MODALES =================== //
function viewDetails(index) {
  const modal = document.getElementById("viewModal");
  modal.classList.add("show");
}

function closeModal(id) {
  document.getElementById(id).classList.remove("show");
}

// =================== FILTRO =================== //
function filterTable() {
  const search = document.getElementById("searchInput").value.toLowerCase();
  const roleFilter = document.getElementById("roleFilter").value;
  const statusFilter = document.getElementById("statusFilter").value;

  const rows = document.querySelectorAll("#registrationsTable tr");
  rows.forEach(row => {
    const cells = row.getElementsByTagName("td");
    if (cells.length > 0) {
      const nombre = cells[2].textContent.toLowerCase();
      const email = cells[3].textContent.toLowerCase();
      const telefono = cells[4].textContent.toLowerCase();
      const rol = cells[8].textContent;
      const estado = cells[9].textContent.toLowerCase();

      const matchesSearch =
        nombre.includes(search) || email.includes(search) || telefono.includes(search);
      const matchesRole = roleFilter === "" || rol === roleFilter;
      const matchesStatus = statusFilter === "" || estado.includes(statusFilter);

      row.style.display = matchesSearch && matchesRole && matchesStatus ? "" : "none";
    }
  });
}

// =================== INICIO =================== //
document.addEventListener("DOMContentLoaded", () => {
  updateTurnDisplay();
  loadStats();
});
