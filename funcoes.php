<?php

include_once('conexao.php');



// crud animais

// cadastra animal

function cadastrarAnimal(
    $nomeAnimal,
    $brincoAnimal,
    $categoriaAnimal,
    $racaAnimal,
    $dataNascimento,
    $dataInseminacao,
    $pesoAnimal,
    $situacaoAnimal,
    $obsAnimal,
    $fotoAnimal = null
){
    global $conexao;

    // verifica se o brinco já está cadastrado
    $sqlVerifica = "SELECT tb_id_animal FROM tb_animal WHERE tb_brinco_animal = ?";

    $stmtVerifica = mysqli_prepare($conexao, $sqlVerifica);

    mysqli_stmt_bind_param($stmtVerifica, "s", $brincoAnimal);

    mysqli_stmt_execute($stmtVerifica);

    $resultado = mysqli_stmt_get_result($stmtVerifica);

    if (mysqli_num_rows($resultado) > 0) {
        mysqli_stmt_close($stmtVerifica);
        return "brinco_duplicado";
    }

    mysqli_stmt_close($stmtVerifica);

    // se estiver vazia, grava null
    $dataInseminacao = empty($dataInseminacao) ? null : $dataInseminacao;
    $dataNascimento = empty($dataNascimento) ? null : $dataNascimento;

    $sql = "INSERT INTO tb_animal (
        tb_nome_animal,
        tb_brinco_animal,
        tb_categoria_animal,
        tb_raca_animal,
        tb_data_nasc,
        tb_data_insem_animal,
        tb_peso_animal,
        tb_situacao_animal,
        tb_obs_animal,
        tb_foto_animal
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";


    $stmt = mysqli_prepare($conexao, $sql);


    if (!$stmt) {
        return null;
    }


    mysqli_stmt_bind_param(
        $stmt,
        "ssssssdssb",
        $nomeAnimal,
        $brincoAnimal,
        $categoriaAnimal,
        $racaAnimal,
        $dataNascimento,
        $dataInseminacao,
        $pesoAnimal,
        $situacaoAnimal,
        $obsAnimal,
        $fotoAnimal
    );



    if ($fotoAnimal !== null) {
        mysqli_stmt_send_long_data(
            $stmt,
            9,
            $fotoAnimal
        );
    }


    if (mysqli_stmt_execute($stmt)) {

        $idAnimal = mysqli_insert_id($conexao);

        mysqli_stmt_close($stmt);

        return $idAnimal;
    }


    mysqli_stmt_close($stmt);

    return null;
}


// altera animal


function alterarAnimal(
    $idAnimal,
    $nomeAnimal,
    $brincoAnimal,
    $categoriaAnimal,
    $racaAnimal,
    $dataNascimento,
    $dataInseminacao,
    $pesoAnimal,
    $situacaoAnimal,
    $obsAnimal,
    $fotoAnimal = null
){
    global $conexao;


    // converte o id para inteiro
    $idAnimal = (int) $idAnimal;


    // se estiver vazia, grava null
    $dataInseminacao = empty($dataInseminacao) ? null : $dataInseminacao;


    // se uma nova foto foi enviada

    if ($fotoAnimal !== null) {

        $sql = "UPDATE tb_animal SET
            tb_nome_animal = ?,
            tb_brinco_animal = ?,
            tb_categoria_animal = ?,
            tb_raca_animal = ?,
            tb_data_nasc = ?,
            tb_data_insem_animal = ?,
            tb_peso_animal = ?,
            tb_situacao_animal = ?,
            tb_obs_animal = ?,
            tb_foto_animal = ?
        WHERE tb_id_animal = ?";


        $stmt = mysqli_prepare($conexao, $sql);


        if (!$stmt) {
            return false;
        }


        mysqli_stmt_bind_param(
            $stmt,
            "ssssssdssbi",
            $nomeAnimal,
            $brincoAnimal,
            $categoriaAnimal,
            $racaAnimal,
            $dataNascimento,
            $dataInseminacao,
            $pesoAnimal,
            $situacaoAnimal,
            $obsAnimal,
            $fotoAnimal,
            $idAnimal
        );


        // índice 9 corresponde à foto
        mysqli_stmt_send_long_data(
            $stmt,
            9,
            $fotoAnimal
        );


    } else {

      
        // se não enviou foto nova
        // mantém a foto que já está no banco
    

        $sql = "UPDATE tb_animal SET
            tb_nome_animal = ?,
            tb_brinco_animal = ?,
            tb_categoria_animal = ?,
            tb_raca_animal = ?,
            tb_data_nasc = ?,
            tb_data_insem_animal = ?,
            tb_peso_animal = ?,
            tb_situacao_animal = ?,
            tb_obs_animal = ?
        WHERE tb_id_animal = ?";


        $stmt = mysqli_prepare($conexao, $sql);


        if (!$stmt) {
            return false;
        }


        mysqli_stmt_bind_param(
            $stmt,
            "ssssssdssi",
            $nomeAnimal,
            $brincoAnimal,
            $categoriaAnimal,
            $racaAnimal,
            $dataNascimento,
            $dataInseminacao,
            $pesoAnimal,
            $situacaoAnimal,
            $obsAnimal,
            $idAnimal
        );
    }


    $resultado = mysqli_stmt_execute($stmt);


    mysqli_stmt_close($stmt);


    return $resultado;
}



// exclui animal

function excluirAnimal($idAnimal)
{
    global $conexao;


    // garante que o id seja inteiro
    $idAnimal = (int) $idAnimal;


    try {

        // inicia a transação
        mysqli_begin_transaction($conexao);


        // 1. excluir registros de saúde

        $sqlSaude = "DELETE FROM tb_saude
                     WHERE fk_tb_animal_tb_id_animal = ?";


        $stmtSaude = mysqli_prepare(
            $conexao,
            $sqlSaude
        );


        if (!$stmtSaude) {

            throw new Exception(
                "Erro ao preparar exclusão de saúde: " .
                mysqli_error($conexao)
            );
        }


        mysqli_stmt_bind_param(
            $stmtSaude,
            "i",
            $idAnimal
        );


        mysqli_stmt_execute($stmtSaude);


        mysqli_stmt_close($stmtSaude);



        // 2. excluir registros de leite

        $sqlLeite = "DELETE FROM tb_leite
                     WHERE fk_tb_animal_tb_id_animal = ?";


        $stmtLeite = mysqli_prepare(
            $conexao,
            $sqlLeite
        );


        if (!$stmtLeite) {

            throw new Exception(
                "Erro ao preparar exclusão de leite: " .
                mysqli_error($conexao)
            );
        }


        mysqli_stmt_bind_param(
            $stmtLeite,
            "i",
            $idAnimal
        );


        mysqli_stmt_execute($stmtLeite);


        mysqli_stmt_close($stmtLeite);



        // 3. excluir registros de reprodução

        $sqlReproducao = "DELETE FROM tb_reproducao
                          WHERE fk_tb_animal_tb_id_animal = ?";


        $stmtReproducao = mysqli_prepare(
            $conexao,
            $sqlReproducao
        );


        if (!$stmtReproducao) {

            throw new Exception(
                "Erro ao preparar exclusão de reprodução: " .
                mysqli_error($conexao)
            );
        }


        mysqli_stmt_bind_param(
            $stmtReproducao,
            "i",
            $idAnimal
        );


        mysqli_stmt_execute($stmtReproducao);


        mysqli_stmt_close($stmtReproducao);



        // 4. excluir atividades relacionadas ao animal

        $sqlAtividade = "DELETE FROM tb_atividade
                         WHERE fk_tb_animal_tb_id_animal = ?";


        $stmtAtividade = mysqli_prepare(
            $conexao,
            $sqlAtividade
        );


        if (!$stmtAtividade) {

            throw new Exception(
                "Erro ao preparar exclusão de atividade: " .
                mysqli_error($conexao)
            );
        }


        mysqli_stmt_bind_param(
            $stmtAtividade,
            "i",
            $idAnimal
        );


        mysqli_stmt_execute($stmtAtividade);


        mysqli_stmt_close($stmtAtividade);



        // 5. excluir o animal

        $sqlAnimal = "DELETE FROM tb_animal
                      WHERE tb_id_animal = ?";


        $stmtAnimal = mysqli_prepare(
            $conexao,
            $sqlAnimal
        );


        if (!$stmtAnimal) {

            throw new Exception(
                "Erro ao preparar exclusão do animal: " .
                mysqli_error($conexao)
            );
        }


        mysqli_stmt_bind_param(
            $stmtAnimal,
            "i",
            $idAnimal
        );


        mysqli_stmt_execute($stmtAnimal);


        $linhasAfetadas = mysqli_stmt_affected_rows(
            $stmtAnimal
        );


        mysqli_stmt_close($stmtAnimal);



        // verifica se o animal realmente existia
        if ($linhasAfetadas === 0) {

            throw new Exception(
                "Animal não encontrado."
            );
        }



        // confirma todas as exclusões
        mysqli_commit($conexao);


        return true;


    } catch (Throwable $e) {


        // se qualquer exclusão der erro,
        // desfaz todas as alterações
        mysqli_rollback($conexao);


        return false;
    }
}


// listar animais

function listarAnimais()
{
    global $conexao;


    $sql = "SELECT *
            FROM tb_animal
            ORDER BY tb_id_animal DESC";


    $resultado = mysqli_query(
        $conexao,
        $sql
    );


    return $resultado;
}


// salvar a pesagem dos animais

function salvarPesagem($conexao, $idAnimal, $peso, $dataPesagem) {

    $sql = "INSERT INTO tb_historico_peso
            (id_animal, peso, data_pesagem)
            VALUES (?, ?, ?)";

    $stmt = mysqli_prepare($conexao, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "ids",
        $idAnimal,
        $peso,
        $dataPesagem
    );

    return mysqli_stmt_execute($stmt);
}

?>