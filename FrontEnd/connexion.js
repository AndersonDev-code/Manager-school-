function togglePasswordVisibility(inputId, button) {
    const passwordInput = document.getElementById(inputId);
    if (!passwordInput) return;

    const eyeOpen = button.querySelector('.eye-open');
    const eyeClosed = button.querySelector('.eye-closed');

    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        if (eyeOpen) eyeOpen.style.display = 'none';
        if (eyeClosed) eyeClosed.style.display = 'block';
    } else {
        passwordInput.type = 'password';
        if (eyeOpen) eyeOpen.style.display = 'block';
        if (eyeClosed) eyeClosed.style.display = 'none';
    }
}



// 2. LOGIQUE DE CONNEXION (Asynchrone via AJAX/Fetch)
const loginForm = document.getElementById('loginForm');

if (loginForm) {
    loginForm.addEventListener('submit', async function(e) {
        e.preventDefault();

        const formData = new FormData(this);
        const submitBtn = this.querySelector('.btn-submit');
        
        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.innerText = "Vérification...";
        }

       try {
            // Envoi de la requête AJAX
            const response = await fetch('../api/login.php', {
                method: 'POST',
                body: formData
            });

            // 1. On récupère d'abord la réponse sous forme de texte brut
            const textResponse = await response.text();
            console.log("Réponse brute du serveur :", textResponse);

            // 2. On essaie de la parser manuellement
            try {
                const result = JSON.parse(textResponse);

                if (result.success) {
                    localStorage.setItem('currentUser', JSON.stringify({
                        username: result.user.username,
                        role: result.user.role
                    }));
                    alert(result.message);
                    window.location.href = result.redirect; 
                } else {
                    alert(result.message);
                    if (submitBtn) {
                        submitBtn.disabled = false;
                        submitBtn.innerText = "Se connecter";
                    }
                }
            } catch (jsonError) {
                // SI CE N'EST PAS DU JSON : On affiche la vraie erreur PHP !
                alert("Le serveur a renvoyé une erreur textuelle :\n\n" + textResponse);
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

// Ta fonction existante pour afficher/masquer le mot de passe
function togglePasswordVisibility(id, btn) {
    const input = document.getElementById(id);
    const eyeOpen = btn.querySelector('.eye-open');
    const eyeClosed = btn.querySelector('.eye-closed');
    
    if (input.type === 'password') {
        input.type = 'text';
        eyeOpen.style.display = 'none';
        eyeClosed.style.display = 'block';
    } else {
        input.type = 'password';
        eyeOpen.style.display = 'block';
        eyeClosed.style.display = 'none';
    }
}