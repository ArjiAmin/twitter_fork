<?php

// follow
// +--------------+------+------+-----+---------+----------------+
// | Field        | Type | Null | Key | Default | Extra          |
// +--------------+------+------+-----+---------+----------------+
// | id           | int  | NO   | PRI | NULL    | auto_increment |
// | id_follower  | int  | NO   | MUL | NULL    |                |
// | id_following | int  | NO   | MUL | NULL    |                |
// +--------------+------+------+-----+---------+----------------+


include_once './models/connect.models.php';

class search
{
    private $tweet_connection;
    private $conn;

    public function __construct()
    {
        $this->tweet_connection = new db_tweet_conn();

        $this->conn = $this->tweet_connection->pdo_connection();
    }

    // public function search_bar(int $user_id): int
    // {
    //     $query = "SELECT COUNT(id_follower) FROM follow WHERE id = :user_id";
    //     $result = $this->conn->prepare($query);
    //     $result->bindParam(':user_id', $user_id, PDO::PARAM_INT);
    //     $result->execute();
    //     if ($result) {
    //         return $result->fetchColumn();
    //     } else {
    //         return http_response_code(404);
    //     };
    // }

}
