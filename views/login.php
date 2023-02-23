<?php


include_once './models/connect.models.php';

$test = new db_tweet_conn();

// $query = "INSERT INTO user (mail, name, username, birthday, password, created_at) VALUES ('aminsx.pro@gmail.com', 'Amin', 'AminEpitech', '2002-07-30','test','2023-07-30 00:00:00')";
echo "Test: " . $test->pdo_query("SELECT * FROM user");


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
