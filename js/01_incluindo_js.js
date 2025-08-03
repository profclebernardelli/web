/* Arquivo de código JAVASCRIPT */
var texto = "Você clicou no botão - Método 2!"; /* Declara uma variável de escopo global */

function CriaParagrafo() {
    let para = document.createElement("p"); /* Declara uma variável de escopo local */
    para.textContent = texto;
    document.body.appendChild(para);
}            

const botoes = document.querySelectorAll("button"); /* Declara uma constante */

for (var i=0; i<botoes.length; i++) {
    botoes[i].addEventListener("click", CriaParagrafo);
}