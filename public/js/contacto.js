const formulario = document.querySelector('.contacto__formulario');
const campos = [...formulario.querySelectorAll('.contacto__entrada')];
const formatoEmail = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
const erroresVacio = {
    nombre: 'Escribe tu nombre.',
    email: 'Escribe tu correo electrónico.',
    mensaje: 'Escribe un mensaje.'
};

function validarCampo(campo) {
    const valor = campo.value.trim();
    const error = formulario.querySelector(`#${campo.id}-error`);
    let mensaje = '';

    if (!valor) {
        mensaje = erroresVacio[campo.name];
    } else if (campo.type === 'email' && (campo.validity.typeMismatch || !formatoEmail.test(valor))) {
        mensaje = 'Escribe un correo válido, como nombre@empresa.pe.';
    }

    error.textContent = mensaje;

    if (mensaje) {
        campo.setAttribute('aria-invalid', 'true');
    } else {
        campo.removeAttribute('aria-invalid');
    }

    return !mensaje;
}

for (const campo of campos) {
    campo.addEventListener('input', () => {
        if (campo.hasAttribute('aria-invalid')) {
            validarCampo(campo);
        }
    });
}

formulario.addEventListener('submit', (evento) => {
    const invalidos = campos.filter((campo) => !validarCampo(campo));
    if (invalidos.length > 0) {
        evento.preventDefault();
        invalidos[0].focus();
    }
});

formulario.noValidate = true;
