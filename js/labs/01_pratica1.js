function getValor1() {
    return parseFloat(document.getElementById("valor1").value);
}

function getValor2() {
    return parseFloat(document.getElementById("valor2").value);
}

function soma() {
    informaResultado(getValor1() + getValor2());
}

function multiplica() {
    informaResultado(getValor1() * getValor2());
}

function subtrai() {
    informaResultado(getValor1() - getValor2());
}

function divide() {
    try {
        informaResultado(getValor1() / getValor2());
    } catch {
        window.alert("Divisão por Zero");
    }
}

function informaResultado(valor) {
    var elResultado = document.getElementById("resultado");
    elResultado.value = valor;
    if(valor < 0) {
        elResultado.style = "background-color: red";
    } else if (valor > 0) {
        elResultado.style = "background-color: green";
    } else {
        elResultado.style = "background-color: gray";
    }
}