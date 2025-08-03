// Função de validação básica do formulário
document.addEventListener("DOMContentLoaded", function () {
    const form = document.querySelector("form");
    
    form.addEventListener("submit", function (event) {
        const respostas = document.querySelectorAll("input[type='number']");
        let isValid = true;

        // Verificar se todos os campos de resposta estão preenchidos e dentro do intervalo de 0 a 10
        respostas.forEach(function (input) {
            const value = parseInt(input.value);
            if (isNaN(value) || value < 0 || value > 10) {
                isValid = false;
                input.classList.add("input-error");
            } else {
                input.classList.remove("input-error");
            }
        });

        if (!isValid) {
            event.preventDefault(); // Impede o envio do formulário se houver erros
            alert("Por favor, preencha todas as perguntas com valores entre 0 e 10.");
        }
    });
});

// Função para ser usada para limpar o formulário após submissão
function limparFormulario() {
    const form = document.querySelector("form");
    form.reset();
}