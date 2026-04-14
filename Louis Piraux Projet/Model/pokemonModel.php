<?php
    function selectAllPokemon($pdo){

        try {
            $query="select * from carte_pokemon";
            $selectCarte_pokemon=$pdo-> prepare($query);
            $selectCarte_pokemon-> execute();
            $pokemon=$selectCarte_pokemon->fetchAll();
            return $pokemon;
        } catch (PDOException $e) {
            $message=$e->getMessage();
            die($message);
        }
    }

    /*function selectPokemonById($pdo){
        try {
            $query="select id=5 from carte_pokemon";
            $selectCarte_pokemon=$pdo-> prepare($query);
            $selectCarte_pokemon-> execute();
            $pokemon=$selectCarte_pokemon->fetchAll();
            return $pokemon;
        } catch (PDOException $e) {
            $message=$e->getMessage();
            die($message);
        }


    }*/

    function InsertPokemon($pdo){
        try {
            $query = "INSERT INTO carte_pokemon (nom_carte,type_carte,capacite_carte, degat_carte, rarete_carte, prix_carte) VALUES (:nom_carte,:type_carte,:capacite_carte, :degat_carte, :rarete_carte, :prix_carte);";
            $insertPokemon = $pdo->prepare($query);
            $insertPokemon->execute([
                "nom_carte" => $_POST["nom_carte"],
                "type_carte" => $_POST["type_carte"],
                "capacite_carte" => $_POST["capacite_carte"],
                "degat_carte" =>$_POST["degat_carte"],
                "rarete_carte" =>$_POST["rarete_carte"],
                "prix_carte" =>$_POST["prix_carte"]

            ]);
        } catch (PDOException $e) {
            $message = $e->getMessage();
            die($message);
        }
    }
    
    function updatePokemon($pdo){
        try {
            $query="UPDATE carte_pokemon
            SET nom_carte = nom_carte
            WHERE id_carte =id_carte  ";
             $updatePokemon=$pdo-> prepare($query);
             $updatePokemon-> execute();           
        } catch (PDOException $e) {
            $message = $e->getMessage();
            die($message);
            
        }
    }