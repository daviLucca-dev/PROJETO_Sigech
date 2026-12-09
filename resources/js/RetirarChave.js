
document.addEventListener("DOMContentLoaded", function () {

    const currentTime = document.getElementById("currentTime");
    const mobileMenu = document.getElementById("mobileMenu");
    const sidebar = document.querySelector(".sidebar");

    const logoutButton = document.getElementById("logoutButton");

    const modal = document.getElementById("keyModal");
    const closeModal = document.getElementById("closeModal");
    const confirmSelection = document.getElementById("confirmSelection");
    const selectedKeyCode = document.getElementById("selectedKeyCode");

    /* RELÓGIO */

    function updateClock() {
        const now = new Date();

        const hours = String(now.getHours()).padStart(2, "0");
        const minutes = String(now.getMinutes()).padStart(2, "0");

        if (currentTime) {
            currentTime.textContent = `${hours}:${minutes}`;
        }
    }

    updateClock();
    setInterval(updateClock, 1000);

    /* MENU MOBILE */

    if (mobileMenu && sidebar) {
        mobileMenu.addEventListener("click", function () {
            sidebar.classList.toggle("open");
        });
    }

    
/* SELEÇÃO DE CHAVE */

const selectedKeyId = document.getElementById("selectedKeyId");

document.querySelectorAll(".select-key-button").forEach(function (button) {

    button.addEventListener("click", function () {

        const keyCode = button.dataset.keyCode;
        const keyId = button.dataset.keyId;

        selectedKeyCode.textContent = keyCode;
        selectedKeyId.value = keyId;

        modal.classList.add("open");

    });

});

/* FECHAR MODAL */

function closeSelectionModal() {
    modal.classList.remove("open");
}

if (closeModal) {
    closeModal.addEventListener("click", closeSelectionModal);
}

if (modal) {
    modal.addEventListener("click", function (event) {
        if (event.target === modal) {
            closeSelectionModal();
        }
    });
}


    /* FECHAR MODAL */

    function closeSelectionModal() {
        modal.classList.remove("open");
    }

    if (closeModal) {
        closeModal.addEventListener("click", closeSelectionModal);
    }

    if (confirmSelection) {
        confirmSelection.addEventListener("click", closeSelectionModal);
    }

    if (modal) {
        modal.addEventListener("click", function (event) {
            if (event.target === modal) {
                closeSelectionModal();
            }
        });
    }

    /* LOGOUT */

    if (logoutButton) {

        logoutButton.addEventListener("click", async function () {

            logoutButton.disabled = true;

            try {

                const response = await fetch('/api/logout', {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json'
                    },
                    credentials: 'same-origin'
                });

                const data = await response.json();

                if (!response.ok || data.erro !== 'n') {
                    throw new Error(data.message || 'Erro ao sair do sistema.');
                }

                document.cookie = 'token=; path=/; max-age=0; SameSite=Lax';
                document.cookie = 'usuario_id=; path=/; max-age=0; SameSite=Lax';

                window.location.href = '/LoginPage';

            } catch (error) {

                console.error('Erro ao realizar logout:', error);

                alert('Não foi possível sair do sistema. Tente novamente.');

                logoutButton.disabled = false;

            }

        });

    }

});
