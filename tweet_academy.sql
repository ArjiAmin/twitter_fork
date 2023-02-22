CREATE DATABASE tweet_academy;

USE tweet_academy;



CREATE TABLE user (
    id INT PRIMARY KEY NOT NULL,
    mail VARCHAR(255) NOT NULL,
    name VARCHAR(255) NOT NULL,
    birthday DATE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at DATE NOT NULL,
    FOREIGN KEY preference_id
);

CREATE TABLE preferences (
    id INT PRIMARY KEY NOT NULL,
    id_tweet,
    darkmode VARCHAR(255),
    lang VARCHAR(255)
);

CREATE TABLE tweets (
    id INT PRIMARY KEY NOT NULL,
    FOREIGN KEY (id_user) REFERENCES user(id) NOT NULL,
    message VARCHAR(140),
    date DATE NOT NULL,
    FOREIGN KEY (parent) REFERENCES tweets(id)
);

CREATE TABLE image (
    id INT PRIMARY KEY NOT NULL,
    FOREIGN KEY (id_user) REFERENCES tweets(id) NOT NULL,
    url NOT NULL,
);

CREATE TABLE impression (
    id INT PRIMARY KEY NOT NULL,
    FOREIGN KEY (id_tweet) REFERENCES tweets(id) NOT NULL,
    FOREIGN KEY (id_user) REFERENCES user(id) NOT NULL,
    date DATE NOT NULL,
    type VARCHAR(MAX) NOT NULL,
);

CREATE TABLE follow (
    id INT PRIMARY KEY NOT NULL,
    FOREIGN KEY (id_follower) REFERENCES user(id) NOT NULL,
    FOREIGN KEY (id_following) REFERENCES user(id) NOT NULL
);

CREATE TABLE private_message (
    id INT PRIMARY KEY NOT NULL,
    FOREIGN KEY (sender) REFERENCES user(id) NOT NULL,
);

CREATE TABLE hashtag (
    hashtag VARCHAR(140) PRIMARY KEY NOT NULL,
    created_at DATE NOT NULL,
    occurences INT NOT NULL,
    weekly_occurences INT NOT NULL
);

CREATE TABLE hashtag_relation(
    id INT PRIMARY KEY NOT NULL,
    FOREIGN KEY (tweet_id) REFERENCES tweets(id) NOT NULL,
    Foreign Key (hashtag_id) REFERENCES tweets(id) NOT NULL
);