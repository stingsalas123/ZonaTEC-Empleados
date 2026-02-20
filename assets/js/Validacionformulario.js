document.getElementById("documento").addEventListener("change", function() {
  var seleccion = document.getElementById("documento").value;
  var numdocumenInput = document.getElementById("numdocumen");
  
  numdocumenInput.value = ''; // Limpiar el valor del campo de entrada
  numdocumenInput.disabled = false; // Habilitar el input en cada cambio de opción
  
  if (seleccion === "1") {
    numdocumenInput.maxLength = 8; // Permitir solo 8 dígitos
    numdocumenInput.minLength = 8; // Permitir solo 8 dígitos
  } else if (seleccion === "2") {
    numdocumenInput.maxLength = 12; // Permitir solo 12 dígitos
    numdocumenInput.minLength = 12; // Permitir solo 12 dígitos
  } else if (seleccion === "3") {
    numdocumenInput.maxLength = 11; // Permitir solo 11 dígitos
    numdocumenInput.minLength = 11; // Permitir solo 11 dígitos
  } else if (seleccion === "4") {
    numdocumenInput.maxLength = 12; // Permitir solo 12 dígitos
    numdocumenInput.minLength = 12; // Permitir solo 12 dígitos
  } else {
    numdocumenInput.disabled = true; // Si no se selecciona ninguna opción válida, deshabilitar el input
  }
});

document.getElementById("numdocumen").addEventListener("input", function() {
  var seleccion = document.getElementById("documento").value;
  var numdocumenInput = document.getElementById("numdocumen");
  var numdocumen = numdocumenInput.value;

  var mensajeError = document.getElementById("mensajeError"); // Obtener el elemento div
  
  if ((seleccion === "1" || seleccion === "3") && !(/^\d+$/.test(numdocumen))) {
    numdocumenInput.value = numdocumen.slice(0, -1); // Eliminar la última letra ingresada
  mensajeError.textContent = "Solo se permiten números en esta opción"; // Asignar el mensaje de error al contenido del div
  } else {
    mensajeError.textContent = ""; // Limpiar el contenido del div si no hay error
  }
});
const inputCel = document.getElementById('cel');

  // Función para validar el contenido del input
  function validarNumero(event) {
    const input = event.target;
    const regex = /^[0-9]*$/; // Expresión regular para permitir solo números

    if (!regex.test(input.value)) {
      // Si el valor del input no coincide con la expresión regular, eliminar el último caracter ingresado
      input.value = input.value.slice(0, -1);
    }
  }

  // Agregar el evento de escucha para el input
  inputCel.addEventListener('input', validarNumero);
// Habilitar el campo de dirección cuando se selecciona una opción en el campo Zona
var zonaSelect = document.getElementById('zona');
var direccionInput = document.getElementById('direccion');
zonaSelect.addEventListener('change', function () {
    direccionInput.disabled = this.options[this.selectedIndex].value === '';
    direccionInput.value = '';
});

// Validar solo números en el campo Celular
var celInput = document.getElementById('cel');
celInput.addEventListener('input', function () {
    this.value = this.value.replace(/[^0-9]/g, '');
});