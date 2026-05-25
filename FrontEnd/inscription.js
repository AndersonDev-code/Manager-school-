document.addEventListener("DOMContentLoaded", function () {
    const inscriptionForm = document.getElementById('inscriptionForm');
    const password = document.getElementById('password');
    const confirmPassword = document.getElementById('confirmPassword');

    if (inscriptionForm) {
        inscriptionForm.addEventListener('submit', function (e) {
            // 1. Empêcher l'envoi par défaut pour vérifier la cohérence
            e.preventDefault();

            // 2. Vérification stricte de la correspondance des mots de passe
            if (password.value !== confirmPassword.value) {
                alert("Erreur : Les mots de passe ne correspondent pas.");
                return;
            }

            // 3. Simulation d'inscription réussie et redirection
            alert("Compte créé avec succès ! Redirection vers la page de connexion.");
            
            // Renvoie l'utilisateur vers ta page de connexion existante
            window.location.href = "connexion.html";
        });
    }
});
function togglePasswordVisibility(inputId, button) {
    const passwordInput = document.getElementById(inputId);
    const eyeOpen = button.querySelector('.eye-open');
    const eyeClosed = button.querySelector('.eye-closed');

    if (passwordInput.type === 'password') {
        // Afficher le mot de passe
        passwordInput.type = 'text';
        eyeOpen.style.display = 'none';
        eyeClosed.style.display = 'block';
    } else {
        // Masquer le mot de passe
        passwordInput.type = 'password';
        eyeOpen.style.display = 'block';
        eyeClosed.style.display = 'none';
    }
}