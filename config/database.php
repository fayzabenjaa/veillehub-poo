<?php

 class Database{
    public function connecter(): pdo
    {
         $dsn = 'mysql:host=127.0.0.1;port=3308;dbname=veillehub;charset=utf8mb4';

        try {
             return new PDO($dsn, 'root', 'fayza18', [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
            ]);
        } catch (PDOException $e) {
            die('Connexion impossible : ' . $e->getMessage());
        };
    }
 };

 $pdo = (new Database())->connecter();

