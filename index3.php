<?php
require_once "Pessoa.php";
require_once "PessoaDAO.php";

$dao = new PessoaDAO();

echo "<h2>--- Testando o CRUD Completo ---</h2>";

// 1. CREATE 
echo "<h3>1. Criando (Create):</h3>";
$novoCpf = "111.222." . rand(100, 999) . "-00"; // Evita erro de CPF duplicado
$pessoa = new Pessoa("Marcos Silva", "marcos@email.com", 30, $novoCpf);
$dao->create($pessoa);
$id = $pessoa->getId(); // Pega o ID que o banco gerou automaticamente
echo "Pessoa criada com sucesso! ID gerado: <b>$id</b> <br>";


// 2. READ (Lendo os dados que acabamos de salvar)
echo "<h3>2. Lendo (Read):</h3>";
$pessoaDoBanco = $dao->read($id);
echo "Dados atuais no banco: " . $pessoaDoBanco . "<br>";


// 3. UPDATE (Alterando o nome e a idade da pessoa)
echo "<h3>3. Atualizando (Update):</h3>";
$pessoaDoBanco->setNome("Marcos Silva Alterado");
$pessoaDoBanco->setIdade(35);

$dao->update($pessoaDoBanco); // Salva a alteração no banco

// Lê de novo para ter certeza que alterou
$pessoaAtualizada = $dao->read($id);
echo "Dados após a atualização: <b>" . $pessoaAtualizada . "</b><br>";


// 4. DELETE (Excluindo a pessoa do banco)
echo "<h3>4. Deletando (Delete):</h3>";
$dao->delete($id);

// Tenta ler mais uma vez para provar que sumiu
$pessoaExcluida = $dao->read($id);
if ($pessoaExcluida === null) {
    echo "<span style='color: green;'>Sucesso! A pessoa com ID $id foi excluída do banco.</span>";
} else {
    echo "<span style='color: red;'>Erro ao excluir.</span>";
}