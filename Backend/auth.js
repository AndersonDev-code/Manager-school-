
// 1. LOGIQUE DE CONNEXION (Asynchrone via AJAX/Fetch)
const loginForm = document.getElementById('loginForm');

if (loginForm) {
    loginForm.addEventListener('submit', async function(e) {
        e.preventDefault();

        const formData = new FormData(this);
        const submitBtn = this.querySelector('.btn-submit') || this.querySelector('button[type="submit"]');
        
        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.innerText = "Vérification...";
        }

        try {
            // FORCE la méthode POST pour éviter l'erreur GET/HEAD with body
            const response = await fetch('../api/login.php', {
                method: 'POST', 
                body: formData
            });

            // Récupération brute du texte pour éviter le crash silencieux de JSON.parse
            const textResponse = await response.text();
            console.log("Réponse du serveur :", textResponse);

            try {
                const result = JSON.parse(textResponse);

                if (result.success) {
                    // Sauvegarde une session locale légère pour l'affichage du nom de l'utilisateur
                    localStorage.setItem('currentUser', JSON.stringify({
                        username: result.user.username,
                        role: result.user.role
                    }));

                    alert(result.message);
                    
                    // Redirection vers le fichier HTML à la racine du FrontEnd
                    window.location.href = result.redirect; 
                } else {
                    alert(result.message);
                    if (submitBtn) {
                        submitBtn.disabled = false;
                        submitBtn.innerText = "Se connecter";
                    }
                }
            } catch (jsonError) {
                // Si PHP a renvoyé du texte ou une erreur système, on l'affiche proprement
                alert("Le serveur a renvoyé une réponse invalide :\n" + textResponse);
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.innerText = "Se connecter";
                }
            }

        } catch (error) {
            console.error("Erreur réseau :", error);
            alert("Erreur lors de la communication avec le serveur.");
            if (submitBtn) {
                submitBtn.disabled = false;
                submitBtn.innerText = "Se connecter";
            }
        }
    });
}

// 2. UTILITAIRE : Basculer la visibilité du mot de passe
function togglePasswordVisibility(inputId, btn) {
    const input = document.getElementById(inputId);
    if (!input) return;
    
    const openEye = btn.querySelector('.eye-open');
    const closedEye = btn.querySelector('.eye-closed');
    
    if (input.type === 'password') {
        input.type = 'text';
        if (openEye) openEye.style.display = 'none';
        if (closedEye) closedEye.style.display = 'block';
    } else {
        input.type = 'password';
        if (openEye) openEye.style.display = 'block';
        if (closedEye) closedEye.style.display = 'none';
    }
}


// Vérifie si l'utilisateur est connecté, sinon le renvoie à la page de login
function checkAuth() {
    const user = localStorage.getItem('currentUser');
    if (!user) {
        alert("Accès refusé. Veuillez vous connecter.");
        // Redirige vers ta page de connexion (ajuste le chemin si nécessaire)
        window.location.href = "connexion.html"; 
    }
}

// Déconnexion complète
function logout() {
    if (confirm("Voulez-vous vraiment vous déconnecter ?")) {
        localStorage.removeItem('currentUser');
        window.location.href = "connexion.html";
    }
}