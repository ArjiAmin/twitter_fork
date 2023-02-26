<?php

// Follow
// +--------------+------+------+-----+---------+----------------+
// | Field        | Type | Null | Key | Default | Extra          |
// +--------------+------+------+-----+---------+----------------+
// | id           | int  | NO   | PRI | NULL    | auto_increment |
// | id_follower  | int  | NO   | MUL | NULL    |                |
// | id_following | int  | NO   | MUL | NULL    |                |
// +--------------+------+------+-----+---------+----------------+


include_once './models/connect.models.php';

class followers
{
    private $tweet_connection;
    private $conn;

    public function __construct()
    {
        $this->tweet_connection = new db_tweet_conn();

        $this->conn = $this->tweet_connection->pdo_connection();
    }
}
