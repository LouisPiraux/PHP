<?php
    $uri =$_SERVER["REQUEST_URI"];
    require_once("Model/pokemonModel.php");
    require_once("Model/UserModel.php");
    
    if ($uri ==="/index.php" || $uri ==="/") {
        $template="views/pokemon/pageAccueil.php";
    }elseif ($uri ==="/pokemon") {
        $pokemons=selectAllPokemon($pdo);
        //var_dump($pokemons);
        
        $template="views/pokemon/carte.php";
    }elseif ($uri ==="/creerPokemon") {
        if(isset($_POST["envoyer"])){
            insertPokemon($pdo);
            header("location:/");
        }
        $template="views/pokemon/creerPokemon.php";
    }elseif ($uri ==="/modifierPokemon") {
        
        $pokemon=selectAllPokemon($pdo);
        $template="views/pokemon/modifierPokemon.php";
        $pokemon = updatePokemon($pdo);
        
    }

    require_once("views/base.php");