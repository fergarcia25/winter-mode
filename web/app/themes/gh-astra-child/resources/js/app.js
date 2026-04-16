
import 'bootstrap';
import '../css/app.scss';
import 'bootstrap-icons/font/bootstrap-icons.css';


// importar imágenes
import '../images/logo-sm.png';
import '../images/logo-full.png';

import '../images/pic1.png';
import '../images/pic2.png';
import '../images/pic3.png';

import '../images/bg-footer.jpg';


document.addEventListener('DOMContentLoaded', function () {

    const passwordInput = document.getElementById('new_password');
    const confirmInput = document.getElementById('confirm_password');

    if (!passwordInput || !confirmInput) return;

    const strengthBar = document.querySelector('.strength-bar');
    const strengthText = document.getElementById('strength-text');
    const matchText = document.getElementById('match-text');

    passwordInput.addEventListener('input', function () {
        const value = passwordInput.value;
        let strength = 0;

        if (value.length >= 8) strength++;
        if (/[A-Z]/.test(value)) strength++;
        if (/[0-9]/.test(value)) strength++;
        if (/[^A-Za-z0-9]/.test(value)) strength++;

        const width = strength * 25;
        strengthBar.style.width = width + "%";

        const levels = ["Muy débil", "Débil", "Media", "Fuerte"];
        const colors = ["#ff3b30", "#ff9500", "#ffd60a", "#30d158"];

        strengthBar.style.background = colors[strength - 1] || "#2c2c2e";
        strengthText.textContent = levels[strength - 1] || "";
    });

    confirmInput.addEventListener('input', function () {
        if (confirmInput.value === passwordInput.value) {
            matchText.textContent = "Las contraseñas coinciden";
            matchText.style.color = "#30d158";
        } else {
            matchText.textContent = "Las contraseñas no coinciden";
            matchText.style.color = "#ff3b30";
        }
    });

    document.querySelectorAll('.toggle-password').forEach(toggle => {
        toggle.addEventListener('click', function () {
            const input = this.previousElementSibling;
            input.type = input.type === "password" ? "text" : "password";
        });
    });
    
});
