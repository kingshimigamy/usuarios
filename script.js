const uname = document.querySelector('[name="uname"]');
const pass = document.querySelector('[name="pass"]');
const btnContainer = document.querySelector('.btn-container');
const btn = document.querySelector('#login-btn');
const form = document.querySelector('form');
const msg = document.querySelector('.msg');

btn.disabled = true; // Desactiva el botón al inicio

function shiftButton() {
    const isEmpty = uname.value === '' || pass.value === '';

    if (isEmpty) {
        btn.disabled = true;
        msg.style.color = 'rgb(218, 49, 49)';
        msg.innerText = 'Por favor, llena ambos campos antes de continuar';

        // Permitir que el botón se mueva (remueve no-shift)
        btn.classList.remove('no-shift');

        const positions = ['shift-left', 'shift-top', 'shift-right', 'shift-bottom'];
        const currentPosition = positions.find(dir => btn.classList.contains(dir));
        const nextPosition = positions[(positions.indexOf(currentPosition) + 1) % positions.length] || 'shift-left';

        btn.classList.remove(...positions);
        btn.classList.add(nextPosition);
    } else {
        btn.disabled = false;
        msg.style.color = '#92ff92';
        msg.innerText = '¡Perfecto! Ya puedes iniciar sesión';

        btn.classList.remove('shift-left', 'shift-top', 'shift-right', 'shift-bottom');
        btn.classList.add('no-shift'); // Fijar si está todo lleno
    }
}

// Eventos para validar
btnContainer.addEventListener('mouseover', shiftButton);
btn.addEventListener('mouseover', shiftButton);
form.addEventListener('input', shiftButton);
btn.addEventListener('touchstart', shiftButton);