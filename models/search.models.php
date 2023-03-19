<?php

// follow
// +--------------+------+------+-----+---------+----------------+
// | Field        | Type | Null | Key | Default | Extra          |
// +--------------+------+------+-----+---------+----------------+
// | id           | int  | NO   | PRI | NULL    | auto_increment |
// | id_follower  | int  | NO   | MUL | NULL    |                |
// | id_following | int  | NO   | MUL | NULL    |                |
// +--------------+------+------+-----+---------+----------------+


include_once '../models/connect.models.php';

class search
{
    private $tweet_connection;
    private $conn;

    public function __construct()
    {
        $this->tweet_connection = new db_tweet_conn();

        $this->conn = $this->tweet_connection->pdo_connection();
    }

    /**
     * @param string $search
     * @param int $offset the limit offset
     * @param int $limit the limit of queried results
     * 
     * @return array
     */
    function searchBar(string $search, int $offset = 0, int $limit = 25): array
    {
        if (strpos($search, '@') === 0) {
            $query = "SELECT id, name, username, avatar, bio FROM user WHERE username LIKE :search OR name LIKE :search LIMIT $offset, $limit";
            $result = $this->conn->prepare($query);
            $result->bindValue(':search',  "%" . $search . "%");
            $result->execute();

            return $result->fetchAll(PDO::FETCH_ASSOC);
        } else {
            $query = "SELECT tweets.id, tweets.id_user, tweets.message, tweets.date, users.username FROM tweets INNER JOIN users ON tweets.id_user = users.id WHERE tweets.message LIKE :search ORDER BY tweets.date DESC LIMIT $offset, $limit";
            $result = $this->conn->prepare($query);
            $result->bindValue(':search',  "%" . $search . "%");

            $result->execute();

            return $result->fetchAll(PDO::FETCH_ASSOC);
        }
    }

    /**
     * @param string $search
     * @param int $offset the limit offset
     * @param int $limit the limit of queried results
     * 
     * @return array tweets id, tweets user id, tweet message, tweet date and the user username
     */
    function searchTweets(string $search, int $offset = 0, int $limit = 25): array
    {
        $query = "SELECT tweets.id, tweets.id_user, tweets.message, tweets.date, users.username FROM tweets INNER JOIN users ON tweets.id_user = users.id WHERE tweets.message LIKE :search ORDER BY tweets.date DESC LIMIT $offset, $limit";
        $result = $this->conn->prepare($query);
        $result->bindValue(':search',  "%" . $search . "%");
        $result->execute();

        return $result->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Searches users by @username or name, if results returns only distincts users, meaning not multiple ones
     * 
     * @param string $search Search query
     * 
     * @return array id, username, name, avatar of the fetched users
     */
    function searchUsers(string $search, int $offset = 0, int $limit = 25): array
    {
        $query = "SELECT DISTINCT id, username, name, avatar FROM user WHERE username LIKE :search OR name LIKE :search ORDER BY username ASC LIMIT $offset, $limit";
        $result = $this->conn->prepare($query);
        $result->bindValue(':search', "%" . $search . "%");
        $result->execute();

        return $result->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Searches hashtags by hashtag, results are distinct and limited to 5
     * 
     * @param string $search The search query
     * @param int $offset The number of results to skip
     * @param int $limit The maximum number of results to return (default 10)
     * 
     * @return array An array of fetched hashtags
     */
    function searchHashtags(string $search, int $offset = 0, int $limit = 5): array
    {
        try {
            $query = "SELECT DISTINCT hashtag, created_at, occurences, weekly_occurences FROM hashtag WHERE hashtag LIKE :search ORDER BY occurences DESC LIMIT $offset, $limit";
            $result = $this->conn->prepare($query);
            $search = "%$search%";

            $result->bindValue(':search', $search);
            $result->execute();

            return $result->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            echo $e;
            return http_response_code(500);
        }
    }
}
