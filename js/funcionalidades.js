document.addEventListener("DOMContentLoaded", function () {
  // Mostrar fecha actual de forma dinámica.
  const fechaActual = document.getElementById("fechaActual");
  if (fechaActual) {
    fechaActual.textContent = new Date().toLocaleDateString("es-MX", {
      weekday: "long",
      year: "numeric",
      month: "long",
      day: "numeric"
    });
  }

  // Calculadora: suma, resta, multiplicación y división.
  const btnCalcular = document.getElementById("btnCalcular");
  const btnLimpiar = document.getElementById("btnLimpiar");

  if (btnCalcular) {
    btnCalcular.addEventListener("click", function () {
      const inputA = document.getElementById("numero1");
      const inputB = document.getElementById("numero2");
      const operacion = document.getElementById("operacion").value;
      const salida = document.getElementById("resultadoCalculadora");

      if (inputA.value.trim() === "" || inputB.value.trim() === "") {
        salida.className = "calculator-result error";
        salida.textContent = "Ingresa los dos números para continuar.";
        return;
      }

      const a = Number(inputA.value);
      const b = Number(inputB.value);
      if (!Number.isFinite(a) || !Number.isFinite(b)) {
        salida.className = "calculator-result error";
        salida.textContent = "Ingresa valores numéricos válidos.";
        return;
      }
      if (operacion === "dividir" && b === 0) {
        salida.className = "calculator-result error";
        salida.textContent = "No es posible dividir entre cero.";
        return;
      }

      let resultado;
      switch (operacion) {
        case "sumar": resultado = a + b; break;
        case "restar": resultado = a - b; break;
        case "multiplicar": resultado = a * b; break;
        case "dividir": resultado = a / b; break;
        default:
          salida.className = "calculator-result error";
          salida.textContent = "Selecciona una operación válida.";
          return;
      }

      salida.className = "calculator-result success";
      salida.textContent = "Resultado: " + resultado;
    });
  }

  if (btnLimpiar) {
    btnLimpiar.addEventListener("click", function () {
      document.getElementById("numero1").value = "";
      document.getElementById("numero2").value = "";
      document.getElementById("operacion").value = "sumar";
      const salida = document.getElementById("resultadoCalculadora");
      salida.className = "calculator-result";
      salida.textContent = "El resultado aparecerá aquí.";
    });
  }
});
