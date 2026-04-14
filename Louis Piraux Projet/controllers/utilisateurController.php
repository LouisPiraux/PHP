<?php
$uri =$_SERVER["REQUEST_URI"];
require_once("Model/UserModel.php");

if ($uri ==="/inscription"){
    if (isset($_POST["envoyer"])) {
        
        $User= selectEmail_Utilisateur($pdo);
        if($User){
            var_dump("email existe");
        }else {
            InsertUser($pdo);
            header("location:/connexion");

        }
        
    }
    $template="views/user/inscription.php";
}elseif ($uri == "/connexion") {
    $message = null;
    if (isset($_POST["envoyer"])) {
        $user = selectUserByEmailAndPassword($pdo);
        if ($user) {
            $_SESSION["user"] = $user;
            header("location:/");
            $message = "Connecté";
        } else {
            $message = "Mauvais email ou MDP";
        }
    }
    $template = "Views/user/connexion.php";
    $title = "Connexion";
}elseif ($uri==="/modifier") {
    $template="views/user/modifier.php";
}elseif ($uri==="/admin/User") {
    $template="views/admin/admin.utilisateur.php";
}

if ($uri === "/connexion") {
    if (isset($_POST["envoyer"])) {
        $user = selectProfil($pdo);

        if ($user) {
            $userinfo = $user; // assignation correcte
            $uri = "/profil";  // = au lieu de ==
            $template = "views/user/profil.php";
        }
    }
}
require_once ("controllers/pokemonController.php");
