let btnSpinner = null;

document.addEventListener('DOMContentLoaded', function() {
    'use strict';

    // Seleciona todos os formulários que usam a classe 'ajax-form'
    const forms = document.querySelectorAll('.ajax-form');

    forms.forEach(form => {
        // Encontra os elementos dinamicamente DENTRO deste formulário específico
        const submitBtn = form.querySelector('[type="submit"]');
        const btnText = submitBtn ? submitBtn.querySelector('.btn-text') : null;
        const btnIcon = submitBtn ? submitBtn.querySelector('.btn-icon') : null;
        const feedbackArea = form.querySelector('.feedback-area');

        // Guarda o estado original do botão para poder restaurar depois
        const originalText = btnText ? btnText.textContent : 'Enviar';
        const originalIcon = btnIcon ? btnIcon.getAttribute('name') : null;
        
        // Pega o texto de "carregando" do atributo data ou usa um padrão
        const loadingText = submitBtn ? (submitBtn.getAttribute('data-loading-text') || 'Aguarde...') : 'Aguarde...';

        let isSubmitting = false;

        // Helper para exibir mensagens de feedback
        function setFeedback(message, type) {
            if (!feedbackArea) return; // Se não tiver área de feedback, ignora

            // Limpa as classes de estado anteriores
            feedbackArea.classList.remove(
                'hidden', 
                'text-green-800', 'bg-green-50', 'border-green-200', 
                'text-red-800', 'bg-red-50', 'border-red-200', 
                'text-yellow-800', 'bg-yellow-50', 'border-yellow-200'
            );
            
            feedbackArea.textContent = message;

            if (type === 'success') {
                feedbackArea.classList.add('text-green-800', 'bg-green-50', 'border-green-200');
            } else if (type === 'error') {
                feedbackArea.classList.add('text-red-800', 'bg-red-50', 'border-red-200');
            } else if (type === 'info') {
                feedbackArea.classList.add('text-yellow-800', 'bg-yellow-50', 'border-yellow-200');
            }
            
            if (message) {
                feedbackArea.classList.remove('hidden');
            } else {
                feedbackArea.classList.add('hidden');
            }
        }

        // Restaura o botão ao estado inicial
function resetButton() {
    if (submitBtn) submitBtn.disabled = false;

    if (btnText) {
        btnText.textContent = originalText;
    }

    if (btnIcon && originalIcon) {
        btnIcon.setAttribute('name', originalIcon);
        btnIcon.style.display = '';
    }

    // Remove o spinner atual
    const spinner = submitBtn?.querySelector('.btn-spinner');
    if (spinner) {
        spinner.remove();
    }

    isSubmitting = false;
}

// Coloca o botão em estado de carregamento
function setLoadingState() {
    if (submitBtn) submitBtn.disabled = true;

    if (btnText) {
        btnText.textContent = loadingText;
    }

    if (btnIcon) {
        btnIcon.style.display = 'none';
    }

    // Cria um novo spinner a cada requisição
    if (submitBtn) {
        const spinner = document.createElement('span');

        spinner.className = `
            btn-spinner
            inline-block
            w-4 h-4
            border-2
            border-current
            border-t-transparent
            rounded-full
            animate-spin
            mr-2
        `;

        submitBtn.insertBefore(spinner, btnText);
    }

    isSubmitting = true;
}

        // Intercepta o envio do formulário
        form.addEventListener('submit', function(event) {
            event.preventDefault();

            if (isSubmitting) return;

            setFeedback('', '');
            setLoadingState();

            const formData = new FormData(form);
            const actionUrl = form.getAttribute('action');
            const method = form.getAttribute('method') || 'POST';

            fetch(actionUrl, {
                method: method.toUpperCase(),
                body: formData
            })
            .then(async response => {
                let data = null;
                let jsonError = false;
                const contentType = response.headers.get('content-type');

                if (contentType && contentType.includes('application/json')) {
                    try {
                        data = await response.json();
                    } catch (_) {
                        jsonError = true;
                    }
                } else {
                    try { await response.text(); } catch (_) {}
                    jsonError = true;
                }

                if (jsonError || data === null) {
                    setFeedback('O servidor retornou uma resposta inválida.', 'error');
                    resetButton();
                    return;
                }

                if (data.redirect) {
                    window.location.href = data.redirect;
                    return;
                }

                if (data.message) {
                    setFeedback(data.message, 'success');
                } else if (data.error) {
                    setFeedback(data.error, 'error');
                } else if (response.ok) {
                    setFeedback('Operação realizada com sucesso.', 'success');
                    // Opcional: form.reset(); para limpar os campos após sucesso
                } else {
                    setFeedback('Ocorreu um erro ao processar a requisição.', 'error');
                }

                resetButton();
            })
            .catch(error => {
                setFeedback('Não foi possível conectar ao servidor. Verifique sua conexão.', 'error');
                resetButton();
                console.error('Fetch error:', error);
            });
        });
    });
});