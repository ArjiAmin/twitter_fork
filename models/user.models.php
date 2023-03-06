<?php

// user
// +-------------+---------------+------+-----+-------------------+-----------------------------------------------+
// | Field       | Type          | Null | Key | Default           | Extra                                         |
// +-------------+---------------+------+-----+-------------------+-----------------------------------------------+
// | id          | int           | NO   | PRI | NULL              | auto_increment                                |
// | mail        | varchar(255)  | NO   |     | NULL              |                                               |
// | name        | varchar(255)  | NO   |     | NULL              |                                               |
// | username    | varchar(255)  | NO   |     | NULL              |                                               |
// | birthday    | date          | NO   |     | NULL              |                                               |
// | password    | varchar(255)  | NO   |     | NULL              |                                               |
// | created_at  | datetime      | YES  |     | CURRENT_TIMESTAMP | DEFAULT_GENERATED on update CURRENT_TIMESTAMP |
// | avatar      | varchar(2000) | YES  |     | NULL              |                                               |
// | banner      | varchar(2000) | YES  |     | NULL              |                                               |
// | bio         | varchar(2000) | YES  |     | NULL              |                                               |
// | location    | varchar(100)  | YES  |     | NULL              |                                               |
// | preferences | int           | YES  | MUL | NULL              |                                               |
// +-------------+---------------+------+-----+-------------------+-----------------------------------------------+
require_once '../models/connect.models.php';

/**
 * class user modifies or simply queries informations about a user or users
 */
class users
{
    private $tweet_connection;
    private $conn;

    public function __construct()
    {
        $this->tweet_connection = new db_tweet_conn();

        $this->conn = $this->tweet_connection->pdo_connection();
    }

    /**
     * Chek's if an email already exists in the database
     * @param string $mail email
     * 
     * @return bool
     */
    public function mail_exists(string $mail): bool
    {
        $result = $this->conn->prepare("SELECT COUNT(*) FROM user WHERE mail = :mail");
        $result->bindParam(':mail', $mail);

        $result->execute();

        $result = $result->fetchColumn();

        // Return true if > 0, false otherwise :p
        // Explaining for Robin.
        return $result > 0;
    }

    /**
     * Check's if a @username already exists in the database
     * @param string $username  username
     * 
     * @return bool true if the username exists, false otherwise
     */
    public function username_exists(string $username): bool
    {
        $result = $this->conn->prepare("SELECT COUNT(*) FROM user WHERE username = :username");
        $result->bindParam(':username', $username);

        $result->execute();

        $result = $result->fetchColumn();

        return $result > 0;
    }


    /**
     * Check's if a @username already exists in the database
     * @param string $user_id the user's id
     * 
     * @return bool true if the user exists, false otherwise
     */
    public function user_id_exists(string $user_id): bool
    {
        $result = $this->conn->prepare("SELECT COUNT(*) FROM user WHERE id = :id");
        $result->bindParam(':id', $user_id);

        $result->execute();

        $result = $result->fetchColumn();


        return $result > 0;
    }

    /**
     * Sets the user in the database, name is an optional @param
     * @param string $mail email
     * @param string $username the user's @username is unique
     * @param string $birthday the birthday date in this format yyyy-mm-dd
     * @param string $password will be hashed with 'ripemd160'
     * @param string|null $name will be displayed above the @username, if null, the name will become the @username (optional)
     * @param string|null $bio will be displayed in the user's profile (optional)
     * 
     * @return string http response code
     */
    public function set_user(string $mail, string $username, string $birthday, string $password, string $bio = null, string $name = null): string
    {
        // Check if the email is valid
        if (!filter_var($mail, FILTER_VALIDATE_EMAIL) || strlen($mail) > 254) {
            return http_response_code(400);
        };

        // Check's the lenght of the username
        if (strlen($username) < 3) return http_response_code(400);
        if (!$name) $name = $username;

        // Check if the user exists, we do not want multiple users
        // with the same email/@username
        if ($this->username_exists($username)) return http_response_code(409);
        if ($this->mail_exists($mail)) return http_response_code(409);

        // Check if the user is over 18 Years old.
        $age = date_diff(date_create($birthday), date_create('now'))->y; // ->y = Year.
        if ($age < 18) {
            return http_response_code(400);
        };

        // Password hash ripemd160..
        if (strlen($password) < 8) return http_response_code(400);
        $password = hash('ripemd160',  $password . 'vive le projet tweet_academy');

        $query = "INSERT INTO user (mail, name, username, birthday, password, bio, preferences)
        VALUES (:mail, :name, :username, :birthday, :password, :bio, :preferences)";
        $result = $this->conn->prepare($query);

        $result->bindParam(':mail', $mail);
        $result->bindParam(':name', $name);
        $result->bindParam(':username', $username);
        $result->bindParam(':birthday', $birthday);
        $result->bindParam(':bio', $bio);
        $result->bindParam(':password', $password);
        $result->bindValue(':preferences', null, PDO::PARAM_NULL);

        $result->execute();

        $user_id = $this->conn->lastInsertId();

        $query = "INSERT INTO preferences (id_user, darkmode, lang)
        VALUES (:id_user, :darkmode, :lang)";
        $result = $this->conn->prepare($query);

        $result->bindParam(':id_user', $user_id);
        $result->bindValue(':darkmode', 'auto');
        $result->bindValue(':lang', null, PDO::PARAM_NULL);

        $result->execute();

        $query = "INSERT INTO follow (id, id_follower, id_following) VALUES (:user_id, :id_follower, :id_following)";
        $result = $this->conn->prepare($query);

        $result->bindParam(':user_id', $user_id, PDO::PARAM_INT);
        $result->bindParam(':id_follower', $user_id, PDO::PARAM_INT);
        $result->bindParam(':id_following', $user_id, PDO::PARAM_INT);
        $result->execute();

        if ($result) {
            return http_response_code(201);
        } else {
            return http_response_code(500);
        };
    }

    /**
     * Searches for a user by using his @username, or his  name
     * @param string $user @username or just the user's name 
     * 
     * @return mixed either an array containing the fetched request, or an http response code
     */
    public function search_user(string $user): mixed
    {
        $query = "SELECT DISTINCT * FROM user WHERE username LIKE %:username% OR name LIKE %:name% LIMIT 20";
        $result = $this->conn->prepare($query);
        $result->bindParam(':username', $user);
        $result->bindParam(':name', $user);
        $result->execute();

        if ($result) {
            return $result->fetchAll(PDO::FETCH_ASSOC);
        } else {
            return http_response_code(404);
        };
    }

    /**
     * Searches the exact @username
     * @param string $username a @username
     * 
     * @return mixed either an array containing the fetched request, or an http response code
     */
    public function get_username(string $username): mixed
    {
        $query = "SELECT * FROM user WHERE username = :username";
        $result = $this->conn->prepare($query);
        $result->bindParam(':username', $username);
        $result->execute();

        if ($result) {
            return $result->fetchAll(PDO::FETCH_ASSOC);
        } else {
            return http_response_code(404);
        };
    }

    /**
     * Searches the exact user id
     * @param int $user_id the user's id
     * 
     * @return mixed either an array containing the fetched request, or an http response code
     */
    public function get_user_from_id(int $user_id): mixed
    {
        $query = "SELECT * FROM user WHERE id = :user_id";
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
     * Check's if the password corresponds to the saved and hashed password 
     * from the database
     * @param int $user_id
     * @param string $password has to be unhashed
     * 
     * @return bool true if the password matches this user, false otherwise
     */
    public function check_password(int $user_id, string $password)
    {
        // Password hash ripemd160..
        // if (strlen($password) < 8) return http_response_code(400);
        $password = hash('ripemd160',  $password . 'vive le projet tweet_academy');

        $result = $this->conn->prepare("SELECT password FROM user WHERE id = :user_id");

        $result->bindParam(':user_id', $user_id);
        $result->execute();

        $result = $result->fetchAll(PDO::FETCH_ASSOC);

        if ($result[0]["password"] === $password) {
            return true;
        } else {
            return false;
        };
    }

    /**
     * Changes a specific user's password, the password will be hashed to ripemd160 before being changed
     * @param int $user_id the user's id
     * @param string $password the user's password, not hashed
     * 
     * @return string http response code
     */
    public function change_password(int $user_id, string $password): string
    {

        // Password hash ripemd160..
        if (strlen($password) < 8) return http_response_code(400);
        $password = hash('ripemd160',  $password . 'vive le projet tweet_academy');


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

    /**
     * Changes a specific user's name
     * @param int $user_id user id
     * @param string $name displayed above the @username
     * 
     * @return string http response code
     */
    public function change_name(int $user_id, string $name): string
    {

        if (strlen($name) < 1) return http_response_code(400);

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

    /**
     * Changes a specific user's @username
     * @param int $user_id user id
     * @param string $username 
     * 
     * @return string http response code
     */
    public function change_username(int $user_id, string $username): string
    {

        if (strlen($username) < 3) return http_response_code(400);

        $result = $this->conn->prepare("UPDATE user SET username = :username WHERE id = :user_id");

        $result->bindParam(':username', $username);
        $result->bindParam(':user_id', $user_id);
        $result->execute();

        if ($result) {
            return http_response_code(201);
        } else {
            return http_response_code(500);
        };
    }

    /**
     * Changes the user's background color theme to either white or dark
     * @param int $user_id
     * @param string $darkmode Has to be either 'white', 'dark' or 'auto'
     * 
     * @return string http response code
     */
    public function change_theme(int $user_id, string $darkmode): string
    {

        if ($darkmode == 'white' || $darkmode == 'dark' || $darkmode == 'auto') {
            return http_response_code(400);
        };

        $result = $this->conn->prepare("UPDATE preferences SET darkmode = :darkmode WHERE id_user = :user_id");

        $result->bindParam(':darkmode', $darkmode);
        $result->bindParam(':user_id', $user_id);
        $result->execute();

        if ($result) {
            return http_response_code(201);
        } else {
            return http_response_code(500);
        };
    }

    /**
     * Changes the user's language
     * @param int $user_id
     * @param string $lang
     * 
     * @return string http response code
     */
    public function change_language(int $user_id, string $lang): string
    {
        $result = $this->conn->prepare("UPDATE preferences SET lang = :lang WHERE id_user = :user_id");

        $result->bindParam(':lang', $lang);
        $result->bindParam(':user_id', $user_id);
        $result->execute();

        if ($result) {
            return http_response_code(201);
        } else {
            return http_response_code(500);
        };
    }
}
