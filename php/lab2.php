<?php

    //Prática 1
    /*
    define('nome', 'Cleber');
    define('sobrenome', 'Nardelli');

    $nomeCompleto = nome . ' ' . sobrenome;

    echo "O nome completo é $nomeCompleto";
    */

    /*
    //Prática 2
    $salario1 = 1000;
    $salario2 = 2000;
    
    $salario2 = $salario1; //Atribuir Salário1 para Salário2

    ++$salario2; //Incrementar 1 em salário 2;

    $salario1 *= 1.1; //Adicionar 10%

    echo "Valor Salário 1: $salario1, Valor Salário 2: $salario2";

    //Prática 3
    if($salario1 > $salario2) {
        echo "O valor de Salário 1 é maior que Salário 2";
    } else if ($salario2 > $salario1) { 
            echo "O valor de salário 2 é maior que salário 1";
    } else {
            echo "Os valores são iguais";
    }
    
    //Prática 4
    for($i = 0; $i < 100; $i++) {
        $salario1++;
        echo "<br>" . $i;
        if($i === 49) {
            break;
        }
    }
    if($salario1 < $salario2) {
        echo "Valor de Salário1: $salario1";
    }
    */

    /*
    $aCarros = array("Volvo", "BMW", "Toyota");
    echo "Eu gosto de " . $aCarros[0] . ", " . $aCarros[1] . 
         " e " . $aCarros[2] . ".";

    for($i = 0; $i <= count($aCarros); $i++) {
        echo "<br>" . $aCarros[$i];
    }
    */

    /*
    $disc = array("Banco de Dados", "Programação Web", "Eng. Soft");
    $prof = array("Marco", "Cleber", "Jullian");

    for($i = 0; $i < count($disc); $i++) {
        echo "Disciplina: " . $disc[$i] . ", professor: " . $prof[$i] . "<br>";
    }
    */

    /*
    $disProf = array("Banco de Dados" => "Marco",
                     "Programação Web" => "Cleber",
                     "Eng. Software" => "Jullian");
    foreach ($disProf as $disciplina => $professor) {
        echo "Disciplina: $disciplina , Professor: $professor <br>";
    }
    */

    $boletim = array( 
                     array("Disciplina" => "Matemática", "Faltas" => "5", "Média" => "8.5"),
                     array("Disciplina" => "Português", "Faltas" => "2", "Média" => "9"),
                     array("Disciplina" => "Geografia", "Faltas" => "10", "Média" => "6"),
                     array("Disciplina" => "Educação Física", "Faltas" => "2", "Média" => "8")
    );

    echo "<table>
            <tr>
              <td>Disciplina</td>
              <td>Faltas</td>
              <td>Média</td>
            </tr>";

    foreach($boletim as $disciplina) {
        echo "<tr>";
        foreach($disciplina as $chave => $valor) {
            echo "<td>$valor</td>";
        }
        echo "</tr>";
    }
    echo "</table>";

?>