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

// Image
// +----------+---------------+------+-----+---------+----------------+
// | Field    | Type          | Null | Key | Default | Extra          |
// +----------+---------------+------+-----+---------+----------------+
// | id       | int           | NO   | PRI | NULL    | auto_increment |
// | id_tweet | int           | NO   | MUL | NULL    |                |
// | url      | varchar(2000) | NO   |     | NULL    |                |
// +----------+---------------+------+-----+---------+----------------+

require_once '../models/connect.models.php';
require_once '../models/user.models.php';

class tweet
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


    /**
     * @param int $tweet_id tweet's id
     * 
     * @return array fetched results
     */
    public function tweet_fetch(int $tweet_id): array
    {
        $query = "SELECT tweets.id, tweets.id_user, tweets.message, tweets.date, GROUP_CONCAT(image.url SEPARATOR ',') AS url, user.name, user.username, user.avatar
        FROM tweets
        LEFT JOIN image ON tweets.id = image.id_tweet 
        LEFT JOIN user ON tweets.id_user = user.id
        GROUP BY tweets.id
        WHERE tweets.id = :tweet_id";

        $result = $this->conn->prepare($query);
        $result->bindParam(':tweet_id', $tweet_id, PDO::PARAM_INT);
        $result->execute();

        if ($result) {
            return $result->fetchAll(PDO::FETCH_ASSOC);
        } else {
            return http_response_code(404);
        };
    }

    public function tweet(int $user_id, string $message, array $url = null): array
    {
        try {
            if (strlen($message) > 140 || strlen($message) < 1) return http_response_code(400);
            if ($url && count($url) > 4) return http_response_code(400);
            if (!$this->users->user_id_exists($user_id)) return http_response_code(404);

            $query = "INSERT INTO tweets (id_user, message) VALUES (:id_user, :message)";
            $result = $this->conn->prepare($query);
            $result->bindParam(':id_user', $user_id, PDO::PARAM_INT);
            $result->bindParam(':message', $message, PDO::PARAM_STR);
            $result->execute();

            $tweet_id = $this->conn->lastInsertId();

            if ($url) {
                for ($i = 0; $i < count($url); $i++) {
                    $query = "INSERT INTO image (id_tweet, url) VALUES (:id_tweet, :url)";
                    $result = $this->conn->prepare($query);
                    $result->bindParam(':id_tweet', $tweet_id, PDO::PARAM_INT);
                    $result->bindParam(':url', $url[$i], PDO::PARAM_STR);
                    $result->execute();

                    if ($result->rowCount() === 0) {
                        return false;
                    }
                }
            }

            return $this->tweet_fetch($tweet_id);
        } catch (Exception $e) {
            echo $e;
        };
    }




    public function timeline_fetch($offset = 0, int|null $limit = 25): array
    {

        if ($offset) {
            $offset = $offset . ",";
        } else {
            $offset = "";
        };


        $query = "SELECT tweets.id, tweets.id_user, tweets.message, tweets.date, 
        GROUP_CONCAT(image.url SEPARATOR ',') AS url,
        user.name, user.username, user.avatar
        FROM tweets
        LEFT JOIN image ON tweets.id = image.id_tweet 
        LEFT JOIN user ON tweets.id_user = user.id
        GROUP BY tweets.id
        ORDER BY tweets.date DESC 
        LIMIT $offset $limit";

        $result = $this->conn->prepare($query);
        $result->execute();

        if ($result) {
            return $result->fetchAll(PDO::FETCH_ASSOC);
        } else {
            return http_response_code(500);
        };
    }
}
