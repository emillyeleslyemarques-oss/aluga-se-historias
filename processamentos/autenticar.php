
<?php
session_start();

require_once "../conexao.php";
require_once "../src/usuario_crud.php";

// Verificar se o formulário foi enviado pelo método POST
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Receber os dados do formulário
    $email = $_POST["email"];
    $senha = $_POST["senha"];
    $livro_id = $_POST["livro_id"];

    // Verificar se os campos estão vazios
    if (empty($email) || empty($senha)) {

        header("location:../login.php");
        exit;
    }

    // Verificar se o e-mail é válido
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        header("location:../index.php");
        exit;
    }

    else {

        // Buscar o usuário pelo e-mail
        $usuario = buscarUsuarioPorEmail($conexao, $email);

        // Verificar se o usuário existe e se a senha está correta
        if ($usuario && (password_verify($senha, $usuario["senha"]) ||
            $senha === $usuario["senha"]
        )) {

            // Guardar os dados do usuário na sessão
            $_SESSION["usuario"] = $usuario;

            // Verificar se o usuário escolheu algum livro
            if (!empty($livro_id) && is_numeric($livro_id)) {

                header("location:../livro.php?id=" . $livro_id);
                exit;

            } else {

                header("location:../index.php");
                exit;
            }

        } else {

            header("location:../login.php");
            exit;
        }
    }

} else {

    // Impedir acesso direto ao processamento
    header("location:../index.php");
    exit;
}

?>
