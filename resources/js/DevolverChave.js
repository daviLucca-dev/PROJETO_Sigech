
document.addEventListener('DOMContentLoaded', () => {

    const modal = document.getElementById('keyModal');
    const closeModal = document.getElementById('closeModal');
    const selectedKeyId = document.getElementById('selectedKeyId');
    const selectedKeyCode = document.getElementById('selectedKeyCode');
    const selectButtons = document.querySelectorAll('.select-key-button');

    if (!modal || !closeModal || !selectedKeyId || !selectedKeyCode) {
        console.error('Elementos do modal de devolução não encontrados.');
        return;
    }

    // Abre o modal e identifica a chave selecionada.
    selectButtons.forEach(button => {

        button.addEventListener('click', () => {

            const keyId = button.dataset.keyId;
            const keyCode = button.dataset.keyCode;

            selectedKeyId.value = keyId;
            selectedKeyCode.textContent = keyCode;

            modal.classList.add('open');

        });

    });

    // Fecha o modal pelo botão X.
    closeModal.addEventListener('click', () => {
        modal.classList.remove('open');
    });

    // Fecha ao clicar fora da janela.
    modal.addEventListener('click', event => {

        if (event.target === modal) {
            modal.classList.remove('open');
        }

    });

    // Fecha ao pressionar ESC.
    document.addEventListener('keydown', event => {

        if (event.key === 'Escape') {
            modal.classList.remove('open');
        }

    });

});
