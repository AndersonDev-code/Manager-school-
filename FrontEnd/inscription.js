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

// 1. Gestion de l'affichage dynamique des champs selon le rôle
const roleSelect = document.getElementById('role');
const zoneEtudiant = document.getElementById('zone-etudiant');
const filiereInput = document.getElementById('filiere_id');
const niveauInput = document.getElementById('niveau');

if (roleSelect && zoneEtudiant) {
    roleSelect.addEventListener('change', function() {
        if (this.value === 'enseignant') {
            zoneEtudiant.style.display = 'none';
            filiereInput.removeAttribute('required');
            niveauInput.removeAttribute('required');
        } else {
            zoneEtudiant.style.display = 'block';
            filiereInput.setAttribute('required', 'required');
            niveauInput.setAttribute('required', 'required');
        }
    });
}

// 2. Logique d'inscription de l'utilisateur
const inscriptionForm = document.getElementById('inscriptionForm');

if (inscriptionForm) {
    inscriptionForm.addEventListener('submit', async function(e) {
        e.preventDefault();

        const password = document.getElementById('password').value;
        const confirmPassword = document.getElementById('confirmPassword').value;

        if (password !== confirmPassword) {
            alert("Les mots de passe ne correspondent pas.");
            return;
        }

        // Préparation des données au format JSON
        const formData = new FormData(this);
        const dataObject = {};
        formData.forEach((value, key) => {
            dataObject[key] = value;
        });

        // Détermination dynamique de l'action PHP selon le rôle choisi
        const choixRole = roleSelect.value;
        if (choixRole === 'enseignant') {
            dataObject['action'] = 'create_enseignant';
        } else {
            dataObject['action'] = 'create_etudiant';
        }

        const submitBtn = this.querySelector('.btn-submit');
        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.innerText = "Inscription en cours...";
        }

        try {
            // Remplace l'adresse par le bon chemin vers ton API principale (ex: index.php)
            const response = await fetch('../api/api.php', { 
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json; charset=UTF-8'
                },
                body: JSON.stringify(dataObject)
            });

            const result = await response.json();

            if (result.status === 'success') {
                alert(result.message);
                window.location.href = "connexion.html";
            } else {
                alert("Erreur : " + result.message);
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.innerText = "S’inscrire";
                }
            }
        } catch (error) {
            console.error("Erreur réseau :", error);
            alert("Erreur lors de la communication avec le serveur.");
            if (submitBtn) {
                submitBtn.disabled = false;
                submitBtn.innerText = "S’inscrire";
            }
        }
    });
}