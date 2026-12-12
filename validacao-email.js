// Validação de duplicidade com a resposta real do servidor, sem sair da página.
document.querySelectorAll('form').forEach(form => {
    const email = form.querySelector('input[name="txtemail"]');
    if (!email) return;
    const campos = [...form.querySelectorAll('input')];
    campos.forEach(campo => {
        campo.addEventListener('input', () => campo.setCustomValidity(''));
        campo.addEventListener('change', () => campo.setCustomValidity(''));
    });
    form.addEventListener('reset', () => campos.forEach(campo => campo.setCustomValidity('')));
    const data = form.querySelector('input[name="txtdata"]');
    if (data) {
        const hoje = new Date();
        data.min = '1000-01-01';
        data.max = [hoje.getFullYear(), String(hoje.getMonth()+1).padStart(2,'0'), String(hoje.getDate()).padStart(2,'0')].join('-');
    }
    let enviando = false;
    form.addEventListener('submit', async event => {
        const destino = new URL(event.submitter?.getAttribute('formaction') || form.action, location.href);
        if (!['cada.php', 'alter.php'].includes(destino.pathname.split('/').pop())) return;
        event.preventDefault();
        if (enviando) return;
        enviando = true;
        const dados = new FormData(form);
        const emailEnviado = String(dados.get('txtemail') || '');
        try {
            const resposta = await fetch(destino, {
                method: 'POST',
                body: dados,
                headers: {'X-Requested-With': 'XMLHttpRequest'}
            });
            const tipo = resposta.headers.get('content-type') || '';
            if (!tipo.includes('application/json')) {
                alert('Não foi possível concluir a operação. Confira os dados e tente novamente.');
                return;
            }
            const resultado = await resposta.json();
            if (resultado.tipo === 'validacao') {
                const campo = campos.find(c => c.name === resultado.campo);
                if (campo && String(dados.get(campo.name) ?? '') === campo.value) {
                    campo.setCustomValidity(resultado.mensagem);
                    campo.focus();
                    campo.reportValidity();
                } else if (!campo) {
                    alert(resultado.mensagem);
                }
                return;
            }
            if (resultado.tipo === 'duplicado') {
                if (email.value === emailEnviado) {
                    email.setCustomValidity(resultado.mensagem);
                    email.focus();
                    email.reportValidity();
                }
                return;
            }
            if (resposta.ok && resultado.tipo === 'sucesso') {
                alert(resultado.mensagem);
                location.href = destino.pathname.endsWith('/cada.php') ? 'crud_cada.html' : 'crud_alter.php';
                return;
            }
            alert('Não foi possível concluir a operação.');
        } catch (erro) {
            alert('Não foi possível confirmar a operação. Consulte o registro antes de tentar novamente.');
        } finally {
            enviando = false;
        }
    });
});
