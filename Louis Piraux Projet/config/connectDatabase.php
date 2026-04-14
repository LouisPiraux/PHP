<?php
    try {
        $pdo = new PDO("mysql:host=10.10.67.84;dbname=louis;port=3306", "Louis", "root", [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ
        ]);
    } catch (PDOException $e) {
        $message = $e->getMessage();
        die($message);
    }