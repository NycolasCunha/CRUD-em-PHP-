<?php
require_once "Pessoa.php";
require_once "PessoaDAO.php";

echo "<h2>--- Testando o Sistema da Agenda ---</h2>";

try {
    $dao = new PessoaDAO();

    $cpfAleatorio = "000.000." . rand(100, 999) . "-00"; 
    $novaPessoa = new Pessoa("Carlos Henrique", "carlos@email.com", 25, $cpfAleatorio);

    echo "<p><b>1. Objeto criado na memória:</b><br> " . $novaPessoa . "</p>";

    // 2. Salvando no Banco de Dados usando o DAO
    $dao->create($novaPessoa);
    $idGerado = $novaPessoa->getId();
    echo "<p style='color: green;'><b>2. Sucesso! Salvo no banco com o ID:</b> " . $idGerado . "</p>";

    // 3. Buscando do Banco de Dados para ter certeza que funcionou
    echo "<p><b>3. Buscando o ID $idGerado direto do banco de dados...</b></p>";
    $pessoaDoBanco = $dao->read($idGerado);

    if ($pessoaDoBanco) {
        echo "<p><b>Resultado retornado do banco:</b><br> <mark>" . $pessoaDoBanco . "</mark></p>";
    } else {
        echo "<p style='color: red;'>Pessoa não encontrada.</p>";
    }

} catch (Exception $e) {
    echo "<p style='color: red;'><b>Erro:</b> " . $e->getMessage() . "</p>";
}