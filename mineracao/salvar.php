<?php
    include 'conexao.php';

    if(isset($_POST['cadastrar'])){
        $nome = $_POST['nome'];
        $tipo = $_POST['tipo'];
        $cor = $_POST['cor'];
        $dureza = $_POST['dureza'];
        $local_encontrado = $_POST['local_encontrado'];
        $descricao = $_POST['descricao'];
        $foto_nome = null;
        if(isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
            $arquivo = $_FILES['foto'];
            $ext = strtolower(pathinfo($arquivo['name'], PATHINFO_EXTENSION));
            if(in_array($ext, ['jpg', 'jpeg', 'png'])) {
                $foto_nome = time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
                if(!is_dir('uploads')) mkdir('uploads', 0755, true);
                move_uploaded_file($arquivo['tmp_name'], 'uploads/' . $foto_nome);
            }
        }
    $sql = "INSERT INTO minerios(nome, tipo, cor, dureza, local_encontrado, descricao, foto) 
    VALUES('$nome', '$tipo', '$cor', '$dureza', '$local_encontrado', '$descricao', '$foto')";

    if(mysqli_query($conn, $sql)){
        echo "Minério cadastrado com sucesso!";
    } else {
        echo "Erro ao cadastrar";
    }
    }
?>