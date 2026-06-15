<?php

class Usuario {
    private $db;

    public function __construct($conexao) { 
        $this->db = $conexao;
    }

    public function buscarPorEmail($email) {
        $email = $this->db->real_escape_string($email);
        $sql = "SELECT * FROM usuarios WHERE email = '$email'";
        $resultado = $this->db->query($sql);
        
        if ($resultado && $resultado->num_rows > 0) {
            return $resultado->fetch_assoc();
        }
        return null;
    }

    public function buscarPorUsername($username) {
        $username = $this->db->real_escape_string($username);
        $sql = "SELECT * FROM usuarios WHERE username = '$username'";
        $resultado = $this->db->query($sql);
        
        if ($resultado && $resultado->num_rows > 0) {
            return $resultado->fetch_assoc();
        }
        return null;
    }

    public function cadastrar($nome, $username, $email, $senha, $data_nascimento, $genero) {
        $nome = $this->db->real_escape_string($nome);
        $username = $this->db->real_escape_string($username);
        $email = $this->db->real_escape_string($email);
        $data_nascimento = $this->db->real_escape_string($data_nascimento);
        $genero = $this->db->real_escape_string($genero);
        
        $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

        $sql = "INSERT INTO usuarios (nome, username, email, senha, data_nascimento, genero, foto) 
                VALUES ('$nome', '$username', '$email', '$senhaHash', '$data_nascimento', '$genero', 'padrao.png')";
        
        return $this->db->query($sql);
    }
}