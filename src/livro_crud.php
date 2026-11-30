
<?php

function inserirLivro(
    PDO $conexao,
    string $titulo,
    string $autoria,
    string $editora,
    string $caminhoImagem,
    int $generoId,
    ?string $descricao = null,
    ?int $anoPublicacao = null,
    ?int $quantPaginas = null,
    ?int $faixaEtaria = null,
    ?string $caminhoPdf = null
): void {
    $query = "INSERT INTO livros (
                  titulo, descricao, anoPublicacao, autoria, editora,
                  quantPaginas, faixaEtaria, caminhoPdf, caminhoImagem, genero_id
              ) VALUES (
                  :titulo, :descricao, :anoPublicacao, :autoria, :editora,
                  :quantPaginas, :faixaEtaria, :caminhoPdf, :caminhoImagem, :generoId
              )";

    $consulta = $conexao->prepare($query);
    $consulta->bindValue(':titulo', $titulo);
    $consulta->bindValue(':descricao', $descricao);
    $consulta->bindValue(':anoPublicacao', $anoPublicacao);
    $consulta->bindValue(':autoria', $autoria);
    $consulta->bindValue(':editora', $editora);
    $consulta->bindValue(':quantPaginas', $quantPaginas);
    $consulta->bindValue(':faixaEtaria', $faixaEtaria);
    $consulta->bindValue(':caminhoPdf', $caminhoPdf);
    $consulta->bindValue(':caminhoImagem', $caminhoImagem);
    $consulta->bindValue(':generoId', $generoId);
    $consulta->execute();
}

function atualizarLivro(
    PDO $conexao,
    int $id,
    string $titulo,
    string $autoria,
    string $editora,
    string $caminhoImagem,
    int $generoId,
    ?string $descricao = null,
    ?int $anoPublicacao = null,
    ?int $quantPaginas = null,
    ?int $faixaEtaria = null,
    ?string $caminhoPdf = null
): void {
    $query = "UPDATE livros SET
                  titulo = :titulo,
                  descricao = :descricao,
                  anoPublicacao = :anoPublicacao,
                  autoria = :autoria,
                  editora = :editora,
                  quantPaginas = :quantPaginas,
                  faixaEtaria = :faixaEtaria,
                  caminhoPdf = :caminhoPdf,
                  caminhoImagem = :caminhoImagem,
                  genero_id = :generoId
              WHERE id = :id";

    $consulta = $conexao->prepare($query);
    $consulta->bindValue(':titulo', $titulo);
    $consulta->bindValue(':descricao', $descricao);
    $consulta->bindValue(':anoPublicacao', $anoPublicacao);
    $consulta->bindValue(':autoria', $autoria);
    $consulta->bindValue(':editora', $editora);
    $consulta->bindValue(':quantPaginas', $quantPaginas);
    $consulta->bindValue(':faixaEtaria', $faixaEtaria);
    $consulta->bindValue(':caminhoPdf', $caminhoPdf);
    $consulta->bindValue(':caminhoImagem', $caminhoImagem);
    $consulta->bindValue(':generoId', $generoId);
    $consulta->bindValue(':id', $id);
    $consulta->execute();
}

// Função para buscar um livro pelo ID
function buscarLivros(PDO $conexao): array {

    $query = "SELECT livros.*, generos.titulo AS nome_genero
              FROM livros
              INNER JOIN generos 
              ON livros.genero_id = generos.id
              ORDER BY livros.titulo ASC";

    $consulta = $conexao->query($query);

    return $consulta->fetchAll();
}


function buscarLivroPorId(PDO $conexao, int $id) {

    $query = "SELECT * FROM livros WHERE id = :id";

    $consulta = $conexao->prepare($query);
    $consulta->bindValue(':id', $id);
    $consulta->execute();

    return $consulta->fetch(PDO::FETCH_ASSOC) ?: null;
}

// Função para buscar livros por gênero
function buscarLivrosPorGenero(PDO $conexao, int $id): array {

    $query = "SELECT livros.*, generos.titulo AS nome_genero
              FROM livros
              INNER JOIN generos
              ON livros.genero_id = generos.id
              WHERE generos.id = :id
              ORDER BY livros.titulo ASC";

    $consulta = $conexao->prepare($query);
    $consulta->bindValue(':id', $id);
    $consulta->execute();

    return $consulta->fetchAll(PDO::FETCH_ASSOC);
}

// Função para filtrar livros
function filtrarLivros(PDO $conexao, string $busca, string $categoria, string $id = ''): array {

    $query = "SELECT livros.*, generos.titulo AS nome_genero
              FROM livros
              INNER JOIN generos
              ON livros.genero_id = generos.id
              WHERE (livros.titulo LIKE :buscaTitulo
              OR livros.autoria LIKE :buscaAutoria)
              AND (:categoriaVazia = '' OR generos.titulo = :categoriaFiltro)
              AND (:idVazio = '' OR generos.id = :idFiltro)
              ORDER BY livros.titulo ASC";

    $consulta = $conexao->prepare($query);

    $consulta->bindValue(':buscaTitulo', '%' . $busca . '%');
    $consulta->bindValue(':buscaAutoria', '%' . $busca . '%');
    $consulta->bindValue(':categoriaVazia', $categoria);
    $consulta->bindValue(':categoriaFiltro', $categoria);
    $consulta->bindValue(':idVazio', $id);
    $consulta->bindValue(':idFiltro', $id);

    $consulta->execute();

    return $consulta->fetchAll(PDO::FETCH_ASSOC);
}

function deletarLivro(PDO $conexao, int $id): void {
    $query = "DELETE FROM livros WHERE id = :id";
    $consulta = $conexao->prepare($query);
    $consulta->bindValue(':id', $id);
    $consulta->execute();
}