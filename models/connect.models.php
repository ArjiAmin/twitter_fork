<?php

class db_tweet_conn
{

    private $conn;

    public function __construct()
    {
        $this->conn = $this->connect();
    }

    private function connect()
    {
        try {
            $people_json = file_get_contents("./config.json");
            $decoded_json = json_decode($people_json, false);

            $host = $decoded_json->host;
            $database = $decoded_json->database;
            $username = $decoded_json->username;
            $password = $decoded_json->password;

            $pdo_conn = new PDO("mysql:host=$host;dbname=$database", $username, $password);

            return $pdo_conn;
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage() . "<br/>";
            echo "host: " . $decoded_json->host;
            die();
        }
    }


    public function pdo_connection()
    {
        return $this->conn;
    }

    public function pdo_query($string)
    {
        try {
            if (!$string) return false;
            $result = $this->conn->query($string);
            return $result->fetchAll();
        } catch (PDOException $e) {
            echo "Error:" . $e->getMessage() . "<br/>";
            return false;
        };
    }
};
