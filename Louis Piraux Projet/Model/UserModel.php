<?php 

    function selectEmail_Utilisateur($pdo){
        try {
            
            $query = "select * from utilisateur where email_utilisateur = :email_utilisateur";
            
            $selectUser = $pdo->prepare($query);
            
            //$stmt->execute([$id, $name]);
            $selectUser->execute([
                
                "email_utilisateur" => $_POST["email"]
            ]);
            
            $user = $selectUser->fetch();
            return $user;
        } catch (PDOException $e) {
            $message = $e->getMessage();
            die($message);
        }
    }

    function selectUserByEmailAndPassword($pdo){
        try {
            $query = "select * from utilisateur where email_utilisateur = :email and mot_passe_utilisateur = :passWord";
            $selectUser = $pdo->prepare($query);
            $selectUser->execute([
                'email' => $_POST['email'],
                'passWord' => $_POST['password']
            ]);
            $user = $selectUser->fetch();
            return $user;
        } catch (PDOException $e) {
            $message = $e->getMessage();
            die($message);
        }
    }

    function InsertUser($pdo){
        try {
            $query = "INSERT INTO utilisateur (nom_utilisateur, mot_passe_Utilisateur, email_utilisateur, adresse_utilisateur, banque_utilisateur ) VALUES (:nom, :mdp, :email,:adresse,:banque);";
            $insertUser = $pdo->prepare($query);
            $insertUser->execute([
                "nom" => $_POST["nom"],
                "mdp" => $_POST["mdp"],
                "email" => $_POST["email"],
                "adresse" =>$_POST["adresse"],
                "banque" =>$_POST["banque"]

            ]);
        } catch (PDOException $e) {
            $message = $e->getMessage();
            die($message);
        }
    }
    function selectProfil($pdo){
        try {
            if(isset($_SESSION['nom'])) {
                $getid = $_SESSION['nom'];
                $requser = $bdd->prepare('SELECT * FROM utilisateur WHERE nom=?');
                $requser->execute(array($getid));
                $userinfo = $requser->fetch();
            }
        } catch (PDOException $e) {
            $message=$e-> getMessage();
            die($message);
        }
    }