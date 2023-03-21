<?php

// follow
// +--------------+------+------+-----+---------+----------------+
// | Field        | Type | Null | Key | Default | Extra          |
// +--------------+------+------+-----+---------+----------------+
// | id           | int  | NO   | PRI | NULL    | auto_increment |
// | id_follower  | int  | NO   | MUL | NULL    |                |
// | id_following | int  | NO   | MUL | NULL    |                |
// +--------------+------+------+-----+---------+----------------+

if (isset($_SERVER['DOCUMENT_ROOT'])) {

    require_once $_SERVER['DOCUMENT_ROOT'] . '/models/connect.models.php';
} else {
    require_once '../models/connect.models.php';
}

class followers
{
    private $tweet_connection;
    private $conn;

    public function __construct()
    {
        $this->tweet_connection = new db_tweet_conn();

        $this->conn = $this->tweet_connection->pdo_connection();
    }

    /**
     * Counts how many people follow a user
     * @param int $user_id
     * 
     * @return int the count of the followers
     */
    public function count_followers(int $user_id): int
    {
        $query = "SELECT COUNT(id_follower) FROM follow WHERE id = :user_id";
        $result = $this->conn->prepare($query);
        $result->bindParam(':user_id', $user_id, PDO::PARAM_INT);
        $result->execute();
        if ($result) {
            return $result->fetchColumn();
        } else {
            return http_response_code(404);
        };
    }

    /**
     * Counts how many people a user is following
     * @param int $user_id
     * 
     * @return int the count of the following
     */
    public function count_following(int $user_id): int
    {
        $result = $this->conn->prepare('SELECT COUNT(id_following) FROM follow WHERE id = :user_id');
        $result->bindParam(':user_id', $user_id, PDO::PARAM_INT);
        $result->execute();
        if ($result) {
            return $result->fetchColumn();
        } else {
            return http_response_code(404);
        };
    }

    /**
     * Fetches the followers of a user.
     * 
     * the offset of the query, has to be the same number as the limit
     * initially and a multiplied number the rest of the times, otherwise you'll end up with
     * multiple non distinct results, example:
     * 
     * get_followers(111, 0, 25);
     * 
     * get_followers(111, 25, 25);
     * 
     * get_followers(111, 50, 25);
     * 
     * @param int $user_id 
     * @param int $offset (optional) the offset of the query
     * @param int $limit (optional) the result limit of the query
     * 
     * @return array the fetched rows
     */
    public function get_followers(int $user_id, int $offset = 0, int $limit = 25): array
    {
        $query = "SELECT id_follower FROM follow WHERE id = :user_id LIMIT $limit,$offset";
        $result = $this->conn->prepare($query);
        $result->bindParam(':user_id', $user_id);
        $result->execute();

        if ($result) {
            return $result->fetchAll(PDO::FETCH_ASSOC);
        } else {
            return http_response_code(404);
        };
    }

    /**
     * Fetches the following of a user.
     * 
     * the offset of the query, has to be the same number as the limit
     * initially and a multiplied number the rest of the times, otherwise you'll end up with
     * multiple non distinct results, example:
     * 
     * get_following(112, 0, 25);
     * 
     * get_following(112, 25, 25);
     * 
     * get_following(112, 50, 25);
     * 
     * @param int $user_id
     * @param int $offset (optional) the offset of the query
     * @param int $limit (optional) the result limit of the query
     * 
     * @return array the fetched rows
     */
    public function get_following(int $user_id, int $offset = 0, int $limit = 25): array
    {
        $query = "SELECT id_following FROM follow WHERE id = :user_id LIMIT $limit,$offset";
        $result = $this->conn->prepare($query);
        $result->bindParam(':user_id', $user_id);
        $result->execute();

        if ($result) {
            return $result->fetchAll(PDO::FETCH_ASSOC);
        } else {
            return http_response_code(404);
        };
    }

    /**
     * Adds a follower to a user
     * @param int $user_id
     * @param int $id_follower
     * 
     * @return bool true if successful
     */
    public function add_follower(int $user_id, int $id_follower): bool
    {
        $query = "INSERT INTO (id, id_follower) VALUES (:id, :id_follower)";
        $result = $this->conn->prepare($query);
        $result->bindParam(':id', $user_id);
        $result->bindParam(':id_follower', $id_follower);
        $result->execute();

        if ($result) {
            return true;
        } else {
            return http_response_code(404);
        };
    }

    /**
     * Adds a following to a user
     * @param int $user_id
     * @param int $id_following
     * 
     * @return bool true if successful
     */
    public function add_following(int $user_id, int $id_following): bool
    {
        $query = "INSERT INTO (id, id_following) VALUES (:id, :id_following)";
        $result = $this->conn->prepare($query);
        $result->bindParam(':id', $user_id);
        $result->bindParam(':id_following', $id_following);
        $result->execute();

        if ($result) {
            return true;
        } else {
            return http_response_code(404);
        };
    }
}
