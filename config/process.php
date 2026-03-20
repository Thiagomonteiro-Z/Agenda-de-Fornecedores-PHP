<?php

    session_start();

    include_once("connection.php");

    $data = $_POST;

   if (!empty($data)) {

        if($data["type"] === "create") {
            $name = $data["name"];
            $phone = $data["phone"];
            $email = $data["email"];
            $observations = $data["observations"];

            $query = "INSERT INTO contacts (name, phone, email, observations) VALUES (:name, :phone, :email, :observations)";

            $stmt = $conn->prepare($query);

            $stmt->bindParam(":name", $name);
            $stmt->bindParam(":phone", $phone);
            $stmt->bindParam(":email", $email);
            $stmt->bindParam(":observations", $observations);

            try {
               $stmt->execute();
               $_SESSION["msg"] = "Contato Criado com Sucesso!";

            } catch(PDOException $e) {
                $erro = $e->getMesssage();
                echo "Erro: $error";
            }
        } else if ($data["type"] === "edit") {
            $name = $data["name"];
            $phone = $data["phone"];
            $email = $data["email"];
            $observations = $data["observations"];
            $id = $data["id"];

            $query = "UPDATE contacts SET name = :name, phone = :phone, email = :email, observations = :observations WHERE id = :id";

            $stmt = $conn->prepare($query);

            $stmt->bindParam(":name", $name);
            $stmt->bindParam(":phone", $phone);
            $stmt->bindParam(":email", $email);
            $stmt->bindParam(":observations", $observations);
            $stmt->bindParam(":id", $id);

            try {
               $stmt->execute();
               $_SESSION["msg"] = "Contato Atualizado com Sucesso!";

            } catch(PDOException $e) {
                $erro = $e->getMesssage();
                echo "Erro: $error";
            }


        } else if ($data["type"] === "delete") {

            $id = $data["id"];

            $query = "DELETE FROM contacts WHERE id = :id";

            $stmt = $conn->prepare($query);

            $stmt->bindParam(":id", $id);

            try {
               $stmt->execute();
               $_SESSION["msg"] = "Contato Exluído com Sucesso!";

            } catch(PDOException $e) {
                $erro = $e->getMesssage();
                echo "Erro: $error";
            }
        }

        header("Location:" . "../index.php");

   }else {
        $id;

        if (!empty($_GET)) {
            $id = $_GET["id"];
        }

        if (!empty($id)) {
            $query = "SELECT * FROM contacts WHERE id = :id";

            $stmt = $conn->prepare($query);

            $stmt->bindParam(":id", $id);

            $stmt->execute();

            $contact = $stmt->fetch();

        }else {
            $contacts = [];

            $query = "SELECT * FROM contacts";

            $stmt = $conn->prepare($query);

            $stmt->execute();

            $contacts = $stmt->fetchAll();
        }
   }

$conn = null;

