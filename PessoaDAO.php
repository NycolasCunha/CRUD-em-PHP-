<?php
require_once "Conexao.php";
require_once "Pessoa.php";

class PessoaDAO {
    private $conn;

    public function __construct() {
        $this->conn = Conexao::getConexao();
    }

    public function create(Pessoa $p) {
        $sql = "INSERT INTO pessoa (nome, email, idade, cpf) VALUES (?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$p->getNome(), $p->getEmail(), $p->getIdade(), $p->getCpf()]);
        
        $p->setId($this->conn->lastInsertId());
        return $p;
    }

    public function read($id) {
        $sql = "SELECT * FROM pessoa WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$id]);
        $dado = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($dado) {
            return new Pessoa(
                $dado['nome'], 
                $dado['email'], 
                $dado['idade'], 
                $dado['cpf'] ?? '', 
                $dado['id']
            );
        }
        return null;
    }

    public function update(Pessoa $p) {
        $sql = "UPDATE pessoa SET nome = ?, email = ?, idade = ?, cpf = ? WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            $p->getNome(), 
            $p->getEmail(), 
            $p->getIdade(), 
            $p->getCpf(), 
            $p->getId()
        ]);
    }

    
    public function delete($id) {
        $sql = "DELETE FROM pessoa WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$id]);
    }
}