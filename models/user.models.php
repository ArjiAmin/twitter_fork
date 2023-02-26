<?php

// User
// +-------------+--------------+------+-----+-------------------+-----------------------------------------------+
// | Field       | Type         | Null | Key | Default           | Extra                                         |
// +-------------+--------------+------+-----+-------------------+-----------------------------------------------+
// | id          | int          | NO   | PRI | NULL              | auto_increment                                |
// | mail        | varchar(255) | NO   |     | NULL              |                                               |
// | name        | varchar(255) | NO   |     | NULL              |                                               |
// | username    | varchar(255) | NO   |     | NULL              |                                               |
// | birthday    | date         | NO   |     | NULL              |                                               |
// | password    | varchar(255) | NO   |     | NULL              |                                               |
// | created_at  | datetime     | YES  |     | CURRENT_TIMESTAMP | DEFAULT_GENERATED on update CURRENT_TIMESTAMP |
// | preferences | int          | YES  | MUL | NULL              |                                               |
// +-------------+--------------+------+-----+-------------------+-----------------------------------------------+

include_once './models/connect.models.php';

class users
{
    private $tweet_connection;
    private $conn;

    public function __construct()
    {
        $this->tweet_connection = new db_tweet_conn();

        $this->conn = $this->tweet_connection->pdo_connection();
    }

    public function exist_user($mail, $username)
    {
        $result = $this->conn->prepare("SELECT COUNT(*) FROM user WHERE mail = :mail OR username = :username");
        $result->bindParam(':mail', $mail);
        $result->bindParam(':username', $username);

        $result->execute();

        $result = $result->fetchColumn();

        // Return true if > 0, false otherwise :p
        // Explaining for Robin.
        return $result > 0;
    }

    public function set_user($mail, $name, $username, $birthday, $password)
    {
        $array = [$mail, $name, $username, $birthday, $password];

        if (empty($array) || count($array) < 5) return http_response_code(400);
        for ($i = 0; $i < count($array); $i++) {
            if (!isset($array[$i])) return http_response_code(400);
        };

        // Check if the email is valid
        if (!filter_var($mail, FILTER_VALIDATE_EMAIL) || strlen($mail) > 254) {
            return http_response_code(400);
        };

        // Check if the user exists, we do not want multiple users
        // with the same email/@username
        if ($this->exist_user($mail, $username)) return http_response_code(409);


        // Check if the user is over 18 Years old.
        $age = date_diff(date_create($birthday), date_create('now'))->y; // ->y = Year.
        if ($age < 18) {
            return http_response_code(400);
        };


        $query = "INSERT INTO user (mail, name, username, birthday, password)
        VALUES (:mail, :name, :username, :birthday, :password)";
        $result = $this->conn->prepare($query);

        $result->bindParam(':mail', $mail);
        $result->bindParam(':name', $name);
        $result->bindParam(':username', $username);
        $result->bindParam(':birthday', $birthday);
        $result->bindParam(':password', $password);

        $result->execute();

        if ($result) {
            return http_response_code(201);
        } else {
            return http_response_code(500);
        };
    }

    // For the "Trending" tab.
    public function search_username($username)
    {
        $query = "SELECT * FROM user WHERE username LIKE '%:username%' OR LIKE '%:name%' LIMIT 20";
        $result = $this->conn->prepare($query);
        $result->bindParam(':username', $username);
        $result->bindParam(':name', $username);
        $result->execute();

        if ($result) {
            return $result->fetchAll(PDO::FETCH_ASSOC);
        } else {
            return http_response_code(500);
        };
    }

    public function get_username($username)
    {
        $query = "SELECT * FROM user WHERE username = ':username'";
        $result = $this->conn->prepare($query);
        $result->bindParam(':username', $username);
        $result->execute();

        if ($result) {
            return $result->fetchAll(PDO::FETCH_ASSOC);
        } else {
            return http_response_code(500);
        };
    }

    public function get_user_id($username)
    {
        $query = "SELECT * FROM user WHERE username = ':username'";
        $result = $this->conn->prepare($query);
        $result->bindParam(':username', $username);
        $result->execute();

        if ($result) {
            return $result->fetchAll(PDO::FETCH_ASSOC);
        } else {
            return http_response_code(500);
        };
    }

    function change_password($user_id, $password)
    {
        $result = $this->conn->prepare("UPDATE user SET password = :password WHERE id = :user_id");

        $result->bindParam(':password', $password);
        $result->bindParam(':user_id', $user_id);
        $result->execute();

        if ($result) {
            return http_response_code(201);
        } else {
            return http_response_code(500);
        };
    }

    function change_name($user_id, $name)
    {
        $result = $this->conn->prepare("UPDATE user SET name = :name WHERE id = :user_id");

        $result->bindParam(':name', $name);
        $result->bindParam(':user_id', $user_id);
        $result->execute();

        if ($result) {
            return http_response_code(201);
        } else {
            return http_response_code(500);
        };
    }

    
}
