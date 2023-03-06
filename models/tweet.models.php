<?php

// Tweets
// +---------+--------------+------+-----+-------------------+-------------------+
// | Field   | Type         | Null | Key | Default           | Extra             |
// +---------+--------------+------+-----+-------------------+-------------------+
// | id      | int          | NO   | PRI | NULL              | auto_increment    |
// | id_user | int          | NO   |     | NULL              |                   |
// | message | varchar(140) | YES  |     | NULL              |                   |
// | date    | datetime     | YES  |     | CURRENT_TIMESTAMP | DEFAULT_GENERATED |
// | parent  | int          | YES  | MUL | NULL              |                   |
// +---------+--------------+------+-----+-------------------+-------------------+

require_once './models/connect.models.php';
require_once './models/user.models.php';

class search
{
    private $tweet_connection;
    private $conn;
    private $users;

    public function __construct()
    {
        $this->tweet_connection = new db_tweet_conn();

        $this->conn = $this->tweet_connection->pdo_connection();

        $this->users = new users();
    }

    public function tweet(int $user_id, string $message): int
    {

        if (strlen($message) > 140) return http_response_code(400);

        if ($this->users->user_id_exists($user_id)) return http_response_code(400);

        $query = "INSERT INTO tweets (id_user, message) VALUES (:user_id, :message)";
        $result = $this->conn->prepare($query);
        $result->bindParam(':user_id', $user_id, PDO::PARAM_INT);
        $result->bindParam(':message', $message, PDO::PARAM_STR);
        $result->execute();

        return 0;
    }
}
