
const passwordForm = document.getElementById('passwordForm');
const passwordMessage = document.getElementById('passwordMessage');
const changePasswordButton = document.getElementById('changePasswordButton');

passwordForm.addEventListener('submit', async (event) => {
    event.preventDefault();

    passwordMessage.className = 'password-message';
    passwordMessage.textContent = '';

    const senhaAtual = document.getElementById('senha_atual').value;
    const novaSenha = document.getElementById('nova_senha').value;
    const confirmacao = document.getElementById('nova_senha_confirmation').value;

    if (novaSenha !== confirmacao) {
        passwordMessage.textContent = 'A confirmação da nova senha não corresponde.';
        passwordMessage.classList.add('error');
        return;
    }

    if (novaSenha.length < 6) {
        passwordMessage.textContent = 'A nova senha precisa ter pelo menos 6 caracteres.';
        passwordMessage.classList.add('error');
        return;
    }

    changePasswordButton.disabled = true;
    changePasswordButton.textContent = 'Alterando...';

    try {
        const response = await fetch('/api/perfil/alterar-senha', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            credentials: 'same-origin',
            body: JSON.stringify({
                senha_atual: senhaAtual,
                nova_senha: novaSenha,
                nova_senha_confirmation: confirmacao
            })
        });

        const data = await response.json();

        if (!response.ok || data.erro === 's') {
            throw new Error(data.message || 'Não foi possível alterar a senha.');
        }

        passwordMessage.textContent = data.message;
        passwordMessage.classList.add('success');

        passwordForm.reset();

    } catch (error) {
        passwordMessage.textContent = error.message;
        passwordMessage.classList.add('error');

    } finally {
        changePasswordButton.disabled = false;
        changePasswordButton.textContent = 'Alterar senha';
    }
});
