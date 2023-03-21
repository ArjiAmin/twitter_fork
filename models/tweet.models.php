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
        WHERE tweets.id = :tweet_id
        GROUP BY tweets.id";

        $result = $this->conn->prepare($query);
        $result->bindParam(':tweet_id', $tweet_id, PDO::PARAM_INT);
        $result->execute();

        if ($result) {
            return $result->fetchAll(PDO::FETCH_ASSOC);
        } else {
            return http_response_code(404);
        };
    }


    private function extractHashtags($text)
    {
        $regexText = '/#(\w+)/';
        preg_match_all($regexText, $text, $hashtags);
        if (empty($hashtags[0])) {
            return [];
        } else {
            return array_map(function ($hashtag) {
                return substr($hashtag, 1);
            }, $hashtags[0]);
        }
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

            $hashtags = $this->extractHashtags($message);

            foreach ($hashtags as $hashtag) {
                $query = "INSERT INTO hashtag (hashtag, occurences, weekly_occurences) VALUES (:hashtag, 1, 1)
                          ON DUPLICATE KEY UPDATE occurences = occurences + 1, weekly_occurences = weekly_occurences + 1";
                $result = $this->conn->prepare($query);
                $result->bindParam(':hashtag', $hashtag, PDO::PARAM_STR);
                $result->execute();

                $query = "INSERT INTO hashtag_relation (tweet_id, hashtag_id) VALUES (:tweet_id, :hashtag_id)";
                $result = $this->conn->prepare($query);
                $result->bindParam(':tweet_id', $tweet_id, PDO::PARAM_INT);
                $result->bindParam(':hashtag_id', $hashtag, PDO::PARAM_STR);
                $result->execute();
            }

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

    public function delete_tweet(int $tweet_id, int $user_id): bool
    {

        $query = $this->conn->prepare("SELECT id_user FROM tweets WHERE id = :tweet_id");
        $query->bindParam(':tweet_id', $tweet_id, PDO::PARAM_INT);
        $query->execute();
        $result = $query->fetch(PDO::FETCH_ASSOC);

        if (!$result) return http_response_code(404);
        if ($result['id_user'] !== $user_id) return http_response_code(400);

        $this->conn->beginTransaction();

        try {
            $remove_hashtag = $this->conn->prepare("DELETE FROM hashtag_relation WHERE tweet_id = :tweet_id");
            $remove_hashtag->bindParam(':tweet_id', $tweet_id, PDO::PARAM_INT);
            $remove_hashtag->execute();

            $remove_images = $this->conn->prepare("DELETE FROM image WHERE id_tweet = :tweet_id");
            $remove_images->bindParam(':tweet_id', $tweet_id, PDO::PARAM_INT);
            $remove_images->execute();

            $remove_tweet = $this->conn->prepare("DELETE FROM tweets WHERE id = :tweet_id");
            $remove_tweet->bindParam(':tweet_id', $tweet_id, PDO::PARAM_INT);
            $remove_tweet->execute();

            // Hole in one, transactions > multiple queries
            $this->conn->commit();

            return true;
        } catch (PDOException $e) {
            $this->conn->rollBack();
            return false;
        }
    }




    public function user_timeline_fetch(int $user_id, $offset = 0, int|null $limit = 25): array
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
        WHERE user.id = :user_id
        GROUP BY tweets.id
        ORDER BY tweets.date DESC 
        LIMIT $offset $limit";

        $result = $this->conn->prepare($query);
        $result->bindParam(':user_id', $user_id, PDO::PARAM_INT);
        $result->execute();

        if ($result) {
            $tweets = $result->fetchAll(PDO::FETCH_ASSOC);

            foreach ($tweets as &$tweet) {
                if ($tweet['id_user'] == $user_id) {
                    $tweet['is_owner'] = true;
                } else {
                    $tweet['is_owner'] = false;
                }
            }

            return $tweets;
        } else {
            return http_response_code(500);
        };
    }


    public function timeline_fetch(int $user_id, $offset = 0, int|null $limit = 25): array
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
            $tweets = $result->fetchAll(PDO::FETCH_ASSOC);

            foreach ($tweets as &$tweet) {
                if ($tweet['id_user'] == $user_id) {
                    $tweet['is_owner'] = true;
                } else {
                    $tweet['is_owner'] = false;
                }
            }

            return $tweets;
        } else {
            return http_response_code(500);
        };
    }
}
