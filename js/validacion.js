document.addEventListener("DOMContentLoaded", function () {
  const form = document.getElementById("contactForm");
  const message = document.getElementById("formMessage");
  const dateInput = document.getElementById("fecha");

  // Impide elegir una fecha anterior al día actual.
  const getLocalToday = () => {
    const today = new Date();
    return new Date(today.getTime() - today.getTimezoneOffset() * 60000)
      .toISOString().slice(0, 10);
  };

  if (dateInput) dateInput.min = getLocalToday();
  if (!form || !message) return;

  form.addEventListener("submit", function (event) {
    event.preventDefault();
    message.textContent = "";
    message.className = "form-message";

    const nombre = document.getElementById("nombre");
    const correo = document.getElementById("correo");
    const telefono = document.getElementById("telefono");
    const objetivo = document.getElementById("objetivo");
    const modalidad = form.querySelector('input[name="modalidad"]:checked');
    const fecha = document.getElementById("fecha");
    const mensaje = document.getElementById("mensaje");
    const acepto = document.getElementById("acepto");

    const errores = [];
    if (nombre.value.trim().length < 3) errores.push("Escribe tu nombre completo (mínimo 3 caracteres).");
    if (correo.value.trim() === "" || !correo.validity.valid) errores.push("Escribe un correo electrónico válido.");
    const digitosTelefono = telefono.value.replace(/\D/g, "");
    if (!telefono.validity.valid || digitosTelefono.length < 10 || digitosTelefono.length > 15) {
      errores.push("Escribe un teléfono con entre 10 y 15 dígitos.");
    }
    if (!objetivo.value) errores.push("Selecciona tu objetivo principal.");
    if (!modalidad) errores.push("Selecciona una modalidad de entrenamiento.");
    if (!fecha.value) errores.push("Selecciona una fecha para comenzar.");
    if (fecha.value && fecha.value < getLocalToday()) errores.push("La fecha no puede ser anterior a hoy.");
    if (mensaje.value.trim().length < 10) errores.push("El mensaje debe contener al menos 10 caracteres.");
    if (!acepto.checked) errores.push("Debes confirmar que la información es correcta.");

    if (errores.length) {
      message.classList.add("error");
      message.textContent = errores.join(" ");
      return;
    }

    // La ADA solicita el FrontEnd: los datos se validan, pero no se guardan todavía.
    const datosPreparados = {
      nombre: nombre.value.trim(),
      correo: correo.value.trim(),
      telefono: telefono.value.trim(),
      objetivo: objetivo.value,
      modalidad: modalidad.value,
      fecha: fecha.value,
      mensaje: mensaje.value.trim(),
      acepto: acepto.checked
    };
    console.log("Datos preparados para una futura conexión con la base de datos:", datosPreparados);

    message.classList.add("success");
    message.textContent = "¡Formulario validado correctamente! Los datos están preparados para una futura conexión con la base de datos.";
    form.reset();
    if (dateInput) dateInput.min = getLocalToday();
  });
});
