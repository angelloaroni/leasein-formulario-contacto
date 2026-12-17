const formulario = document.querySelector('.contacto__formulario');
const campos = [...formulario.querySelectorAll('.contacto__entrada')];
const boton = formulario.querySelector('button[type="submit"]');
const estado = formulario.querySelector('.contacto__estado');
const mensaje = formulario.elements.namedItem('mensaje');
const ayudaMensaje = formulario.querySelector('#contacto-mensaje-ayuda');
const formatoEmail = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
const erroresVacio = {
    nombre: 'Escribe tu nombre.',
    email: 'Escribe tu correo electrónico.',
    mensaje: 'Escribe un mensaje.'
};

function validarCampo(campo) {
    const valor = campo.value.trim();
    const error = formulario.querySelector(`#${campo.id}-error`);
    let aviso = '';

    if (!valor) {
        aviso = erroresVacio[campo.name];
    } else if (campo.type === 'email' && (campo.validity.typeMismatch || !formatoEmail.test(valor))) {
        aviso = 'Escribe un correo válido, como nombre@empresa.pe.';
    }

    error.textContent = aviso;

    if (aviso) {
        campo.setAttribute('aria-invalid', 'true');
    } else {
        campo.removeAttribute('aria-invalid');
    }

    return !aviso;
}

function mostrarEstado(tipo, texto) {
    estado.dataset.estado = tipo;
    estado.textContent = texto;
}

function bloquearEnvio(enCurso) {
    boton.disabled = enCurso;
    for (const campo of campos) {
        campo.readOnly = enCurso;
    }
}

for (const campo of campos) {
    campo.addEventListener('input', () => {
        if (campo.hasAttribute('aria-invalid')) {
            validarCampo(campo);
        }
        if (estado.dataset.estado === 'exito') {
            mostrarEstado('', '');
        }
    });
}

mensaje.addEventListener('input', () => {
    ayudaMensaje.hidden = mensaje.value.length === 0;
});

formulario.addEventListener('submit', async (evento) => {
    evento.preventDefault();
    if (boton.disabled) {
        return;
    }

    mostrarEstado('', '');
    const invalidos = campos.filter((campo) => !validarCampo(campo));
    if (invalidos.length > 0) {
        invalidos[0].focus();
        return;
    }

    const datos = new FormData();
    for (const campo of campos) {
        datos.set(campo.name, campo.value.trim());
    }

    bloquearEnvio(true);
    mostrarEstado('enviando', 'Enviando mensaje…');
    try {
        const respuesta = await fetch(formulario.action, {
            method: formulario.method,
            headers: { Accept: 'application/json' },
            body: datos,
            signal: AbortSignal.timeout(15000)
        });

        if (!respuesta.ok || (await respuesta.json())?.guardado !== true) {
            throw new Error('El servidor no confirmó el guardado.');
        }

        formulario.reset();
        ayudaMensaje.hidden = true;
        mostrarEstado('exito', 'Gracias por contactarnos');
    } catch {
        mostrarEstado('error', 'No pudimos confirmar el envío. Conservamos tus datos en el formulario para que puedas intentarlo de nuevo.');
    } finally {
        bloquearEnvio(false);
    }
});

formulario.noValidate = true;
