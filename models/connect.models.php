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
            echo "host: " . var_dump($decoded_json);
            die();
        }
    }

    public function pdo_query($string)
    {
        try {
            $result = $this->conn->query($string);
        } catch (PDOException $e) {
            echo "Error:" . $e->getMessage() . "<br/>";
            die();
        };

        return $result;
    }
};
