// Validation front du formulaire de connexion

document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('loginForm');
    // Efface dynamiquement les erreurs dès modification
    form.username.addEventListener('input', function() {
        document.getElementById('usernameError').textContent = '';
    });
    form.email.addEventListener('input', function() {
        document.getElementById('emailError').textContent = '';
    });
    form.password.addEventListener('input', function() {
        document.getElementById('passwordError').textContent = '';
    });

    form.addEventListener('submit', function(e) {
        let valid = true;
        document.getElementById('usernameError').textContent = '';
        document.getElementById('emailError').textContent = '';
        document.getElementById('passwordError').textContent = '';

        // Vérification Utilisateur
        const username = form.username.value.trim();
        if (!/^[A-Z][a-z]{2,29}$/.test(username)) {
            document.getElementById('usernameError').textContent = "Nom d'utilisateur invalide.";
            valid = false;
        }

        // Vérification Email
        const email = form.email.value.trim();
        if (!/^([\w.-]+)@([\w-]+)\.([a-zA-Z]{2,})$/.test(email)) {
            document.getElementById('emailError').textContent = "Veuillez entrer une adresse email valide.";
            valid = false;
        }

        // Vérification Mot de passe (au moins 6 caractères)
        const password = form.password.value;
        if (password.length < 6) {
            document.getElementById('passwordError').textContent = "Mot de passe trop court.";
            valid = false;
        }

        if (!valid) e.preventDefault();
    });
});
