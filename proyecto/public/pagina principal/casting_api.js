const API_URL = "api_casting.php";
const form = document.getElementById("castingForm");
const cuerpoTabla = document.getElementById("cuerpoTabla");
const formTitle = document.getElementById("form-title");
const reiniciarBtn = document.getElementById("reiniciarBtn");

let editMode = false;

// ==========================
// 📌 Cargar datos al inicio
// ==========================
async function cargarCastings() {
  cuerpoTabla.innerHTML = "<tr><td colspan='10'>Cargando...</td></tr>";

  const res = await fetch(API_URL);
  const data = await res.json();

  cuerpoTabla.innerHTML = "";

  data.forEach(casting => {
    const fila = document.createElement("tr");
    fila.innerHTML = `
      <td>${casting.id}</td>
      <td>${casting.nombre_completo}</td>
      <td>${casting.email}</td>
      <td>${casting.telefono}</td>
      <td>${casting.edad}</td>
      <td>${casting.genero}</td>
      <td>${casting.ciudad}</td>
      <td>${casting.rol}</td>
      <td>${casting.estado}</td>
      <td>
        <button onclick="editarCasting(${casting.id})">✏️</button>
        <button onclick="eliminarCasting(${casting.id})">🗑️</button>
      </td>
    `;
    cuerpoTabla.appendChild(fila);
  });
}

// ==========================
// 🧾 Agregar o actualizar casting
// ==========================
form.addEventListener("submit", async e => {
  e.preventDefault();

  const datos = {
    id: document.getElementById("castingId").value,
    nombre_completo: document.getElementById("nombre_completo").value,
    email: document.getElementById("email").value,
    telefono: document.getElementById("telefono").value,
    edad: document.getElementById("edad").value,
    genero: document.getElementById("genero").value,
    ciudad: document.getElementById("ciudad").value,
    rol: document.getElementById("rol").value,
    estado: document.getElementById("estado").value
  };

  const metodo = editMode ? "PUT" : "POST";

  const res = await fetch(API_URL, {
    method: metodo,
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify(datos)
  });

  const result = await res.json();
  alert(result.mensaje || result.error);

  form.reset();
  editMode = false;
  formTitle.textContent = "Agregar Casting";
  cargarCastings();
});

// ==========================
// ✏️ Editar casting
// ==========================
async function editarCasting(id) {
  const res = await fetch(`${API_URL}?id=${id}`);
  const casting = await res.json();

  document.getElementById("castingId").value = casting.id;
  document.getElementById("nombre_completo").value = casting.nombre_completo;
  document.getElementById("email").value = casting.email;
  document.getElementById("telefono").value = casting.telefono;
  document.getElementById("edad").value = casting.edad;
  document.getElementById("genero").value = casting.genero;
  document.getElementById("ciudad").value = casting.ciudad;
  document.getElementById("rol").value = casting.rol;
  document.getElementById("estado").value = casting.estado;

  formTitle.textContent = "Editar Casting";
  editMode = true;
}

// ==========================
// 🗑️ Eliminar casting
// ==========================
async function eliminarCasting(id) {
  if (!confirm("¿Seguro que deseas eliminar este registro?")) return;

  const res = await fetch(API_URL, {
    method: "DELETE",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({ id })
  });

  const result = await res.json();
  alert(result.mensaje || result.error);
  cargarCastings();
}

// ==========================
// 🔁 Botón Reiniciar
// ==========================
reiniciarBtn.addEventListener("click", () => {
  form.reset();
  editMode = false;
  formTitle.textContent = "Agregar Casting";
});

// ==========================
// 🚀 Cargar tabla al inicio
// ==========================
cargarCastings();
