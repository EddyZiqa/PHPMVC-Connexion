// Validation front du formulaire d'inscription

document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('registerForm');

    // Efface dynamiquement les erreurs dès modification
    form.username.addEventListener('input', function() {
        document.getElementById('usernameError').textContent = '';
    });
    form.password.addEventListener('input', function() {
        document.getElementById('passwordError').textContent = '';
    });
    form.email.addEventListener('input', function() {
        document.getElementById('emailError').textContent = '';
    });
    form.fonction.addEventListener('input', function() {
        document.getElementById('fonctionError').textContent = '';
    });

    form.addEventListener('submit', function(e) {
        let valid = true;

        // Réinitialise les messages d'erreur
        document.getElementById('usernameError').textContent = '';
        document.getElementById('passwordError').textContent = '';
        document.getElementById('emailError').textContent = '';
        document.getElementById('fonctionError').textContent = '';

        // Vérification Utilisateur
        const username = form.username.value.trim();
        if (!/^[A-Z][a-z]{2,29}$/.test(username)) {
            document.getElementById('usernameError').textContent = "Veuillez entrer un nom d'utilisateur valide (Majuscule suivie de 2 à 29 minuscules).";
            valid = false;
        }

        // Vérification Mot de passe
        const password = form.password.value;
        if (!/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[$@%*+\-_!]).{6,}$/.test(password)) {
            document.getElementById('passwordError').textContent = "Mot de passe : 6 caractères, 1 majuscule, 1 minuscule, 1 chiffre, 1 spécial ($@%*+-_!).";
            valid = false;
        }

        // Vérification Email
        const email = form.email.value.trim();
        if (!/^([\w.-]+)@([\w-]+)\.([a-zA-Z]{2,})$/.test(email)) {
            document.getElementById('emailError').textContent = "Veuillez entrer une adresse email valide.";
            valid = false;
        }

        // Vérification Fonction
        const fonction = form.fonction.value.trim();
        if (!/^.{3,30}$/.test(fonction)) {
            document.getElementById('fonctionError').textContent = "Veuillez saisir une fonction (3 à 30 caractères).";
            valid = false;
        }

        if (!valid) e.preventDefault();
    });
});
