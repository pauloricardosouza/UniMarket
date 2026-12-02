<?php include "header.php" ?>
<?php include "conexaoBD.php" ?>

<?php
    //Verifica se o usuário está logado
    if(!isset($_SESSION['logado']) || $_SESSION['logado'] !== true) {
        echo "<div class='alert alert-warning text-center'>Faça login para gerenciar seus anúncios.</div>";
        echo "<a class='btn btn-dark' href='formLogin.php'>Fazer login</a>";
    }
    else {
        //Busca apenas os anúncios do usuário logado
        $idUsuario = (int) $_SESSION['idUsuario'];

        mysqli_set_charset($conn, 'utf8mb4');

        $listarAnuncios = "
                        SELECT idAnuncio, fotoAnuncio, tituloAnuncio, valorAnuncio, statusAnuncio
                        FROM Anuncios
                        WHERE Usuarios_idUsuario = $idUsuario
                        ORDER BY dataAnuncio DESC, horaAnuncio DESC, idAnuncio DESC
        ";

        $resultadoAnuncios = mysqli_query($conn, $listarAnuncios);
        $totalAnuncios     = mysqli_num_rows($resultadoAnuncios);

        //Informa a quantidade de anúncios encontrados.
        if($totalAnuncios === 0) {
            echo "<div class='alert alert-info text-center'>Você ainda não possui anúncios cadastrados.</div>";
        }
        else {
            if($totalAnuncios === 1){
                echo "<div class='alert alert-info text-center'>Você possui somente 1 anúncio cadastrado.</div>";
            }
            else {
                echo "<div class='alert alert-info text-center'>Você possui $totalAnuncios anúncios cadastrados.</div>";
            }
        }

        //Abre a tabela para exibir os próprios anúncios
        echo "
            <div class='table-responsive'>
                <table class='table table-striped table-hover align-middle'>
                    <thead>
                        <tr>
                            <th>Foto</th>
                            <th>Título</th>
                            <th>Valor</th>
                            <th>Status</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
        ";

        //Usa uma estrutura de repetição para popular a tabela através de um array associativo
        while ($anuncio = mysqli_fetch_assoc($resultadoAnuncios)){
            $idAnuncio   = (int) $anuncio['idAnuncio'];
            $fotoAnuncio = htmlspecialchars($anuncio['fotoAnuncio'], ENT_QUOTES, 'UTF-8', false);
            $tituloAnuncio = htmlspecialchars($anuncio['tituloAnuncio'], ENT_QUOTES, 'UTF-8', false);
            $valorAnuncio = number_format($anuncio['valorAnuncio'], 2, ',', '.');

            //Define o texto a cor do status
            if($anuncio['statusAnuncio'] === 'finalizado'){
                $statusAnuncio = "Finalizado";
                $corStatus     = "bg-secondary";
            }
            else{
                $statusAnuncio = "Disponível";
                $corStatus     = "bg-success";
            }

            echo "
                <tr>
                    <td><img src='$fotoAnuncio' class='rounded' style='width:80px; height:60px; object-fit:cover;'>
                    <td>$tituloAnuncio</td>
                    <td class='text-nowrap'>$valorAnuncio</td>
                    <td><span class='badge $corStatus'>$statusAnuncio</td>
                    <td class='text-nowrap'>
                        <a class='btn btn-outline-dark' href='visualizarAnuncio.php?$idAnuncio'>
                            <i class='bi bi-eye'></i> Visualizar
                        </a>
            ";

            if($anuncio['statusAnuncio'] == 'disponivel') {
                echo "
                    <a class='btn btn-outline-primary' href='formEditarAnuncio.php?$idAnuncio'>
                        <i class='bi bi-pencil-square'></i> Editar
                    </a>
                ";
            }

            echo "
                    </td>
                </tr>
            ";
        }

        echo "
                    </tbody>
                </table>
            </div>
        ";
    }

    mysqli_close($conn);
?>

<?php include "footer.php" ?>