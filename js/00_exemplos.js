/* Literais - declaração de objeto */
var vendas = "Chevrolet";

function tipoCarro(nome) {
    if (nome == "Minivan") {
      return nome;
    } else {
      return "Outro tipo: " + nome + ".";
    }
}

var carro = {
  meuCarro: "Spin",
  getCarro: tipoCarro("Minivan"),
  especial: vendas,
};

console.log(carro.meuCarro); // Spin
console.log(carro.getCarro); // Minivan
console.log(carro.especial); // Chevrolet

/* Conteúdo literal quotado */
var texto = "Meu carro \"é um chevrolet\" do tipo minivan.";
console.log(texto);

/* Operador de igualdade é também considerado de atribuição */
x = 3;
if(x=2) {
  x = 5;
}
window.alert(x);

var x = true;
var y = false;

if (x = y) { /* Irá atribuir y a x */
  console.log("Funcionou");
}
if ((x = y)) { /* Irá comparar x com y */
  console.log("Funcionou");
}
/* ... ou ... */
if(x == y) {
  console.log("Funcionou");
}
/* ... ou ... */
if(x === y) {
  console.log("Funcionou");
}

/* Demais métodos de operadores de comparação */
var var1 = 3;
var var2 = 4;

/* Exemplos que retornam verdadeiro */
console.log(3 == var1);
console.log("3" == var1);
console.log(3 == '3');

console.log(var1 != 4);
console.log(var2 != "3");

/* Operadores aritméticos */
console.log(12 % 5); //2;

/* Operadores lógicos */
console.log(true && true); // t && t retorna true
console.log(true && false); // t && f retorna false
console.log(false && true); // f && t retorna false
console.log(false && 3 == 4); // f && f retorna false
console.log("Gato" && "Cão"); // t && t retorna Cão
console.log(false && "Gato"); // f && t retorna false
console.log("Gato" && false); // t && f retorna false

/* Operador ternário */
var status = idade >= 18 ? "adulto" : "menor de idade";
/* Operador de String */
var str1 = "minha";
var str2 = "string";
console.log(str1 + str2);

/* Declaração Switch */
var diasemana = 1
switch (diasemana) {
  case 1 :
     console.log("Domingo");
     break;
  case 2 :
    console.log("Segunda");
    break;
 default:
    console.log("Não sei");
    break;
}

/* Bloco try ... catch */
try {
  diasemana = getDiaSemana(2); // função que irá lançar exceção
} catch (e) {
  diasemana = "Não sei";
  console.log(e); // passa a exceção para o manipulador de erro -> sua função local.
}

try {
  throw "Ocorreu um erro"; // lançamento da exceção
} catch (e) {
  console.log(e);
}

try {
  throw "Ocorreu um erro"; // lançamento da exceção
} catch (e) {
  console.log(e);
} finally {
  console.log("Fazer outra coisa sempre");
}

/* Repetição - FOR */
var passo;
for (passo = 0; passo < 5; passo++) {
  // Executa 5 vezes, com os valores de passos de 0 a 4.
  console.log("Ande um passo para o leste");
}

do {
  i += 1;
  console.log(i);
} while (i < 5);

n = 0;
x = 0;
while (n < 3) {
  n++;
  x += n;
}

/* For in e For of */
let arr = [3, 5, 7];
arr.novo = "Novo Item";

for (let i in arr) {
  console.log(i); // logs "0", "1", "2", "novo"
}

for (let i of arr) {
  console.log(i); // logs "3", "5", "7"
}

/* Funções */
function nomeSobrenome(nome, sobrenome) {
   return nome + " " + sobrenome;
}

console.log(nomeSobrenome("Cleber", "Nardelli"));

/* Função de Expressão e Função Anônima */
var nomeSobrenome = function monta(nome, sobrenome) {
   return nome + " " + sobrenome;
}
console.log(nomeSobrenome("Cleber", "Nardelli"));

var arr = new Array("casa", "aparamento", "sítio");
var arr = Array("casa", "apartamento", "sítio");
var arr = ["casa", "apartamento", "sítio"];

var arr = new Array(1);
var arr = Array(1);
var arr = [];

/* Array - Povoando */
var emp = [];
emp[0] = "casa";
emp[1] = "apartamento";
emp[2] = "sítio";

/* Array - Referenciando */
var arr = ["um", "dois", "três"];
arr[2]; // três
arr["length"]; // 3

/* DOM */
var pars = document.getElementsByTagName("p");
console.log(pars[0].nodeName);
pars[0].setAttribute("class", "minhaClass");