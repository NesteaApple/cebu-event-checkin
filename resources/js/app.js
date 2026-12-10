import { Html5Qrcode } from 'html5-qrcode';
import './product-tour';

window.Html5Qrcode = Html5Qrcode;

document.addEventListener('click', (event) => {
    const button = event.target.closest('[data-password-toggle]');
    if (!button) return;

    const input = document.getElementById(button.dataset.passwordToggle);
    if (!input) return;

    const revealing = input.type === 'password';
    input.type = revealing ? 'text' : 'password';
    button.setAttribute('aria-pressed', String(revealing));
    button.setAttribute('aria-label', revealing ? 'Hide password' : 'Show password');
    button.querySelector('[data-eye-open]')?.classList.toggle('hidden', revealing);
    button.querySelector('[data-eye-closed]')?.classList.toggle('hidden', !revealing);
});
