<?php

header("Access-Control-Allow-Origin: *");

try {
    $con = new PDO("mysql:host=localhost;dbname=banco2;charset=utf8", "root", "");

    if (isset($_GET['contato'])) {

        $sql = "DELETE FROM contato WHERE codigo = :codigo";
        $qry = $con->prepare($sql);
        $qry->bindParam(":codigo", $_GET['contato']);
        $qry->execute();

        echo "Contato excluído!";
        exit;
    }

    if (isset($_GET['orcamento'])) {

        $sql = "DELETE FROM orcamento WHERE codigo = :codigo";
        $qry = $con->prepare($sql);
        $qry->bindParam(":codigo", $_GET['orcamento']);
        $qry->execute();

        echo "Orçamento excluído!";
        exit;
    }

    echo "Nenhum ID recebido!";

} catch (PDOException $e) {
    echo "Erro: " . $e->getMessage();
}
?>
