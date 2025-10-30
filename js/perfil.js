let fotoSeleccionada = "perfil1.png";

document.addEventListener("DOMContentLoaded", () => {
  cargarPerfil();

  document.querySelector("#formPerfil").addEventListener("submit", e => {
    e.preventDefault();
    guardarPerfil();
  });
});

function seleccionarFoto(img) {
  document.querySelectorAll(".avatar-list img").forEach(i => i.classList.remove("active"));
  img.classList.add("active");
  fotoSeleccionada = img.dataset.foto;
  document.querySelector("#fotoActual").src = "../imagenes-principales/" + fotoSeleccionada;
}

function cargarPerfil() {
  const uid = document.querySelector("#uid").value;
  fetch("../ajax/perfil/perfil_datos.php", {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({ uid })
  })
    .then(r => r.json())
    .then(d => {
      if (!d.ok) return;
      document.querySelector("#nombre").value = d.data.nombre;
      document.querySelector("#correo").value = d.data.correo;
      fotoSeleccionada = d.data.foto;
      document.querySelector("#fotoActual").src = "../imagenes-principales/" + d.data.foto;
      document.querySelectorAll(`.avatar-list img[data-foto='${d.data.foto}']`).forEach(i => i.classList.add("active"));
    });
}

function guardarPerfil() {
  const nombre = document.querySelector("#nombre").value.trim();
  const correo = document.querySelector("#correo").value.trim();
  const clave1 = document.querySelector("#clave1").value.trim();
  const clave2 = document.querySelector("#clave2").value.trim();
  const uid = document.querySelector("#uid").value;

  if (clave1 && clave1 !== clave2) {
    Swal.fire("Error", "Las contraseñas no coinciden.", "error");
    return;
  }

  fetch("../ajax/perfil/perfil_guardar.php", {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({ uid, nombre, correo, clave1, foto: fotoSeleccionada })
  })
    .then(r => r.json())
    .then(d => {
      Swal.fire(d.ok ? "Éxito" : "Error", d.msg, d.ok ? "success" : "error");
      if (d.verificacion) {
        verificarNuevoCorreo(d.uid, correo);
      }
    })
    .catch(e => console.error(e));
}

function verificarNuevoCorreo(uid, correo) {
  Swal.fire({
    title: "Verifica tu nuevo correo",
    input: "text",
    inputLabel: `Se envió un código a ${correo}`,
    inputPlaceholder: "Ingresa el código recibido",
    showCancelButton: true,
    confirmButtonText: "Verificar",
    preConfirm: (code) => {
      return fetch("../ajax/perfil/perfil_cambiar_correo.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ uid, code })
      })
      .then(r => r.json())
      .then(d => {
        if (!d.ok) throw new Error(d.msg);
        return d;
      })
      .catch(err => Swal.showValidationMessage(err.message));
    }
  }).then(res => {
    if (res.value && res.value.ok) {
      Swal.fire("Correo actualizado", "Tu nuevo correo fue verificado correctamente.", "success");
      cargarPerfil();
    }
  });
}
