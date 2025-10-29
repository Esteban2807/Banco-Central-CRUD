const ojo = document.querySelector("#ojo");
const inputContrasena = document.querySelector("#contrasena");

function showPassword() {
  if (inputContrasena.type === "password") {
    inputContrasena.type = "text";
    ojo.src = "img/ojo-close.svg";
  } else {
    inputContrasena.type = "password";
    ojo.src = "img/ojo-open.svg";
  }
}
function confirm() {
  Swal.fire({
    title: "¿Seguro que deseas cerrar sesión?",
    showDenyButton: true,
    background: "#000",
    color: "#fff",
    showCancelButton: false,
    confirmButtonText: "Cerrar sesión",
    denyButtonText: `No cerrar sesión`,
    confirmButtonColor: "rgba(48, 8, 8, 1)",
    denyButtonColor: "rgba(48, 8, 8, 1)",
  }).then((result) => {
    /* Read more about isConfirmed, isDenied below */
    if (result.isConfirmed) {
      window.location.href = "config/op_logout.php";
    }
  });
}
function eliminar(id, url) {
  Swal.fire({
    title: "¿Seguro que deseas eliminar el registro?",
    showDenyButton: true,
    background: "#000",
    color: "#fff",
    showCancelButton: false,
    confirmButtonText: "Eliminar",
    denyButtonText: `No eliminar`,
    confirmButtonColor: "rgba(48, 8, 8, 1)",
    denyButtonColor: "rgba(48, 8, 8, 1)",
  }).then((result) => {
    /* Read more about isConfirmed, isDenied below */
    if (result.isConfirmed) {
      window.location.href =   url + "?id=" + id;
    }
  });
}
