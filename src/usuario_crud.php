<?php

// Função para cadastrar um usuário
function cadastrarUsuario(PDO $conexao, string $nome, string $email, string $senha, string $dataDeNascimento, string $tipoUsuario, string $sexo, ?string $telefone = null): void {

    $query = "INSERT INTO usuarios (nomeCompleto, email, senha, dataDeNascimento, tipoUsuario, sexo, telefone)
    VALUES (:nome, :email, :senha, :dataDeNascimento, :tipoUsuario, :sexo, :telefone)";

    $consulta = $conexao->prepare($query);
    $consulta->bindValue(':nome', $nome);
    $consulta->bindValue(':email', $email);
    $consulta->bindValue(':senha', $senha);
    $consulta->bindValue(':dataDeNascimento', $dataDeNascimento);
    $consulta->bindValue(':tipoUsuario', $tipoUsuario);
    $consulta->bindValue(':sexo', $sexo);
    $telefone = $telefone === '' ? null : $telefone;
    $consulta->bindValue(':telefone', $telefone);
    $consulta->execute();
}


// Função para buscar um usuário pelo e-mail
function buscarUsuarioPorEmail(PDO $conexao, string $email): ?array {

    $query = "SELECT * FROM usuarios WHERE email = :email";

    $consulta = $conexao->prepare($query);
    $consulta->bindValue(':email', $email);
    $consulta->execute();

    return $consulta->fetch(PDO::FETCH_ASSOC) ?: null;
}

function buscarUsuarios(PDO $conexao): array {
    $query = "SELECT * FROM usuarios ORDER BY nomeCompleto";
    $consulta = $conexao->query($query);
    return $consulta->fetchAll();
}

function buscarUsuarioPorId(PDO $conexao, int $id) : array {
    $query = "SELECT nomeCompleto, email, dataDeNascimento, tipoUsuario, sexo, telefone FROM usuarios WHERE id = :id";
    $consulta = $conexao->prepare($query);
    $consulta->bindValue(":id", $id);
    $consulta->execute();
    return $consulta->fetch();
}


// Função para atualizar uma conta
function atualizarConta(PDO $conexao, int $id, string $nome, string $email, string $senha, string $dataDeNascimento, string $tipoUsuario, string $sexo, ?string $telefone = null): void {

    $query = "UPDATE usuarios SET nomeCompleto = :nome, email = :email, senha = :senha, dataDeNascimento = :dataDeNascimento, tipoUsuario = :tipoUsuario, sexo = :sexo, telefone = :telefone WHERE id = :id";

    $consulta = $conexao->prepare($query);
    $consulta->bindValue(':nome', $nome);
    $consulta->bindValue(':email', $email);
    $consulta->bindValue(':senha', $senha);
    $consulta->bindValue(':dataDeNascimento', $dataDeNascimento);
    $consulta->bindValue(':tipoUsuario', $tipoUsuario);
    $consulta->bindValue(':sexo', $sexo);
    $consulta->bindValue(':telefone', $telefone);
    $consulta->bindValue(':id', $id);
    $consulta->execute();
}


// Função para excluir uma conta
function excluirConta(PDO $conexao, int $id): void {

    $query = "DELETE FROM usuarios WHERE id = :id";

    $consulta = $conexao->prepare($query);
    $consulta->bindValue(':id', $id);
    $consulta->execute();
}
