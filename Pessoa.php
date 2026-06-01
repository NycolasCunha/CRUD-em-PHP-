<?php
class Pessoa {
    private $nome;
    private $email;
    private $idade;
    private $cpf;
    private $id;

    public function __construct($nome, $email, $idade, $cpf, $id = null) {
        $this->setNome($nome);
        $this->setEmail($email);
        $this->setIdade($idade);
        $this->setCpf($cpf);
        $this->setId($id);
    }

    public function getNome()  { return $this->nome; }
    public function getEmail() { return $this->email; }
    public function getIdade() { return $this->idade; }
    public function getCpf()   { return $this->cpf; }
    public function getId()    { return $this->id; }

    public function setNome($n) { $this->nome = trim($n); }
    
    public function setEmail($e) {
        if (!filter_var($e, FILTER_VALIDATE_EMAIL)) {
            throw new Exception("Email inválido!");
        }
        $this->email = $e;
    }

    public function setIdade($i) { $this->idade = max(0, (int)$i); }
    public function setCpf($cpf) { $this->cpf = trim($cpf); }
    public function setId($id)   { $this->id = $id; }

    public function __toString() {
        return "{$this->nome} <{$this->email}> — {$this->idade} anos (CPF: {$this->cpf})";
    }
}