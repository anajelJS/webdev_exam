-- Growum complete installation script for coursework / local XAMPP.
-- Creates socialsDB, all tables, views, triggers, indexes, platform seed data,
-- and the fictional demo community (8 users, 16 posts, 35 comments/replies, 57 likes).
--
-- WARNING: starts with DROP DATABASE IF EXISTS socialsDB.
-- Import only into a fresh environment. Do not import over a live database.
--
-- Demo accounts each use a unique random password hash. Those plaintext passwords
-- were never stored and are not published. To administer Growum, register a new
-- account and promote it with the SQL in README.md.
--
-- Matching image files for the demo profiles and posts are in uploads/ and uploads/posts/.
DROP DATABASE IF EXISTS socialsDB;
CREATE DATABASE socialsDB;
USE socialsDB;


CREATE TABLE role (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL UNIQUE
);

INSERT INTO role (id, name)
VALUES
    (1, 'user'),
    (2, 'moderator'),
    (3, 'admin');

CREATE TABLE userAccount (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fName VARCHAR(255) NOT NULL,
    lName VARCHAR(255) NOT NULL,
    username VARCHAR(255) NOT NULL UNIQUE,
    email VARCHAR(255) NOT NULL UNIQUE,
    bio VARCHAR(500) DEFAULT NULL,
    profilePicture VARCHAR(255) DEFAULT NULL,
    password VARCHAR(255) NOT NULL,
    gender ENUM('male', 'female', 'other') NOT NULL,
    role_id INT NOT NULL DEFAULT 1,
    isBanned TINYINT(1) NOT NULL DEFAULT 0,
    banReason VARCHAR(500) DEFAULT NULL,
    createdAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP, /* when the row is first created, automatically put the current date and time here*/
    updatedAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_user_role
            FOREIGN KEY (role_id)
            REFERENCES role(id)
);


CREATE TABLE post (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    content TEXT NOT NULL,
    image VARCHAR(255) DEFAULT NULL,
    isSticky TINYINT(1) NOT NULL DEFAULT 0,
    createdAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (user_id)
        REFERENCES userAccount(id)
        ON DELETE CASCADE
);


CREATE TABLE registrationAttempts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ipAddress VARCHAR(45) NOT NULL,
    attemptedAt DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_registration_ip_time (ipAddress, attemptedAt)
);

CREATE TABLE loginAttempt (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ipAddress VARCHAR(45) NOT NULL,
    username VARCHAR(255) NOT NULL,
    attemptedAt DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_login_ip_time (ipAddress, attemptedAt),
    INDEX idx_login_ip_username_time (ipAddress, username, attemptedAt)
);

CREATE TABLE postLike (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    post_id INT NOT NULL,
    createdAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id)
    REFERENCES userAccount(id)
    ON DELETE CASCADE, /* if the user's account is deleted, delete their like */
    FOREIGN KEY (post_id)
    REFERENCES post(id)
    ON DELETE CASCADE,
    UNIQUE KEY unique_user_post_like (user_id, post_id)
);

CREATE TABLE postComment (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    post_id INT NOT NULL,
    parent_comment_id INT DEFAULT NULL,
    content TEXT NOT NULL,
    createdAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (user_id)
        REFERENCES userAccount(id)
        ON DELETE CASCADE,

    FOREIGN KEY (post_id)
        REFERENCES post(id)
        ON DELETE CASCADE,

    FOREIGN KEY (parent_comment_id)
        REFERENCES postComment(id)
        ON DELETE CASCADE
);

CREATE TABLE platformInfo (
    id INT PRIMARY KEY, /* one row only: this id is always 1 */
    description TEXT NOT NULL,
    mission TEXT NOT NULL,
    rules TEXT NOT NULL,
    contact TEXT NOT NULL,
    theme VARCHAR(5) NOT NULL DEFAULT 'light',
    updatedAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

INSERT INTO platformInfo (id, description, mission, rules, contact, theme)
VALUES (
    1,
    'Growum is a small social platform for sharing short posts, comments, and likes. It was built as a first-semester web development project.',
    'Growum is meant to reduce doomscrolling and encourage intentional social media use. The feed is a simple list of posts. You share something, read a few posts, and then leave. It is not an endless recommendation system.',
    'Be respectful. Harassment, hate, and threats are not allowed.
Post your own content. Do not share someone else''s private information.
Keep posts and comments relevant and honest.
Administrators can edit or remove posts and comments, and can ban accounts that break these rules.',
    'Growum is a coursework project. It does not have a public email address, help desk, or support channel. Questions about the project belong with the course.',
    'light'
);

CREATE OR REPLACE VIEW postEngagementView AS
SELECT
    post.id AS post_id,

    (SELECT COUNT(*)
     FROM postLike
     WHERE postLike.post_id = post.id) AS like_count,

    (SELECT COUNT(*)
     FROM postComment
     WHERE postComment.post_id = post.id) AS comment_count

FROM post;

CREATE OR REPLACE VIEW userPostStatsView AS
SELECT
    userAccount.id AS user_id,
    COUNT(DISTINCT post.id) AS total_posts,
    COUNT(postLike.id) AS total_likes_received
FROM userAccount
LEFT JOIN post
    ON post.user_id = userAccount.id
LEFT JOIN postLike
    ON postLike.post_id = post.id
GROUP BY userAccount.id;



DELIMITER $$

CREATE TRIGGER validateCommentBeforeInsert
BEFORE INSERT ON postComment
FOR EACH ROW
BEGIN
    IF NEW.content IS NULL
       OR CHAR_LENGTH(TRIM(NEW.content)) = 0
       OR CHAR_LENGTH(NEW.content) > 1000 THEN

        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Comment must contain between 1 and 1000 characters.';

    END IF;
END$$

CREATE TRIGGER validatePostBeforeInsert
BEFORE INSERT ON post
FOR EACH ROW
BEGIN
    IF
        (NEW.content IS NULL OR CHAR_LENGTH(TRIM(NEW.content)) = 0)
        AND
        (NEW.image IS NULL OR CHAR_LENGTH(TRIM(NEW.image)) = 0)
    THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'A post must contain text or an image.';
    END IF;
END$$

DELIMITER ;

-- ---------------------------------------------------------------------------
-- Fictional demo community
-- ---------------------------------------------------------------------------
-- 8 users, 16 posts, 35 comments and replies, 57 likes.
-- Fixed IDs: re-import into a non-empty database will fail on duplicate keys.
-- Timestamps are relative to import time so Hot Pictures is populated immediately.
SET NAMES utf8mb4;
START TRANSACTION;

INSERT INTO userAccount (id, fName, lName, username, email, bio, profilePicture, password, gender, role_id, createdAt) VALUES
(1, 'Lily', 'Carter', 'meadowlily', 'meadowlily@demo.growum.test', 'Plant lover, tea drinker and slow living enthusiast. Currently propagating everything I own 🌿', '1340168a84615788b54b8b88a071ac3d.jpg', '$2y$10$UxC7rrN0CbKiKJGdDe0Egu/NF1gRP2QKyopFXt.L02IUMaF7aq10.', 'female', 1, NOW() - INTERVAL 48 DAY),
(2, 'Iris', 'Holm', 'ferncloud', 'ferncloud@demo.growum.test', 'Photographing small things: moss, fog, the light at 4pm. Film camera, mostly.', 'c533df90b267e5302304d61c8bc6b8bb.jpg', '$2y$10$eJVa7zpVZEEh6Ta31mYpWODxt2MDg13awc2/PR6lbaIa3JLz2BGrC', 'female', 1, NOW() - INTERVAL 44 DAY),
(3, 'Maya', 'Lindqvist', 'crumbandchapter', 'crumbandchapter@demo.growum.test', 'Baking on Sundays, reading every other day. Will recommend you a book whether you asked or not.', '882a7de595b85f41042c85b7c6f04b88.jpg', '$2y$10$kmKjJS9zbdOW0y6G/jxCjOM/P/RgfEa606WFWuduU2MkmDTc1i2TW', 'female', 1, NOW() - INTERVAL 41 DAY),
(4, 'Elias', 'Brandt', 'mossyboots', 'mossyboots@demo.growum.test', 'Weekend trail walker. I know the names of about six mushrooms and I\'m very proud of it.', 'ef513563f4a44b98e36f85e3f0069682.jpg', '$2y$10$pCUQtA1kQihfkCn1dHGOL.Dw/ENSJ.jb6F9xWwgQJ067cWikKLrTW', 'male', 1, NOW() - INTERVAL 37 DAY),
(5, 'Freya', 'Nilsson', 'woolandwhimsy', 'woolandwhimsy@demo.growum.test', 'Knitting, crochet, mending. Slowly making a wardrobe I actually love.', '7f05638f69524449031a7c247dc71c99.jpg', '$2y$10$VD9jAxgqwVLfQnJowKMjS.ELL3/lvzlzTdhirOElYGuh4DopXkvUW', 'female', 1, NOW() - INTERVAL 33 DAY),
(6, 'Sol', 'Ramírez', 'quietpages', 'quietpages@demo.growum.test', 'Second-year literature student. Library regular, rainy-day romanticizer, chronic over-annotator.', '3f3ff8c5cf7b87874c598e8f81c7ab75.jpg', '$2y$10$HWMnI7rS1cucKBcZeVo8reVSlWrj6M6j.L9SEquaxpTd6KAVeLsRu', 'other', 1, NOW() - INTERVAL 29 DAY),
(7, 'Hana', 'Sato', 'chamomilenotes', 'chamomilenotes@demo.growum.test', 'Tea, journaling and pressed flowers. Writing a little every morning.', '88d151a7f979cdcb9431a7044ac7ec70.jpg', '$2y$10$t1sCWA2Q3HsjSImgfRByMeqGlq2ysVEpDFUkxrKqr5MFcOeZ/vnpW', 'female', 1, NOW() - INTERVAL 24 DAY),
(8, 'Theo', 'Marsh', 'pennyhearth', 'pennyhearth@demo.growum.test', 'Illustrator, home cook, and full-time staff for a ginger cat named Biscuit.', '0699ae5bca5a3a0dc3893daf57402d7f.jpg', '$2y$10$tK1m2tM.OKWywE2tOmPhhOG6rkCnjrySvxHs7iv7J57tkO4TFBpqi', 'male', 1, NOW() - INTERVAL 19 DAY);

INSERT INTO post (id, user_id, content, image, isSticky, createdAt) VALUES
(1, 1, 'Finally finished my little herb corner! 🌿 It\'s so nice to have a cozy spot for my plants to grow this season.\n\nBasil, rosemary, mint and some very dramatic thyme.', '12946f3ebb934943daa06dd0590c2860.jpg', 1, NOW() - INTERVAL 1800 MINUTE),
(2, 4, 'Went out before sunrise and had the whole trail to myself. Fog in the valley, the bridge all damp and creaky, and a little family of fly agarics right by the path. Didn\'t touch them, just said hello. 🍄', '122e46ff0b22fcfde3839b66d939aa6a.jpg', 0, NOW() - INTERVAL 3120 MINUTE),
(3, 3, 'Sunday cinnamon buns are back. Third attempt at my grandmother\'s recipe and I think I finally got the dough right — the trick was letting it rise somewhere warm and actually being patient for once.', 'dae70d09e291fe00273816991bae9e6a.jpg', 1, NOW() - INTERVAL 4500 MINUTE),
(4, 5, 'Sleeve number two. Every sweater has a point where you\'re convinced it will never be finished, and I\'m deep in it. Cocoa helps.', '2475b83b4e85bc9740eb52d6f96acfa0.jpg', 0, NOW() - INTERVAL 1200 MINUTE),
(5, 6, 'Rain all day, so the plan is: tea, three chapters of reading for seminar, and absolutely no doom-scrolling. Wish me luck.', 'aea78b86fc184bf41a4f4b5f76733d38.jpg', 0, NOW() - INTERVAL 480 MINUTE),
(6, 7, 'Morning pages + chamomile from the garden. I pressed these flowers back in June and only now found the right page for them.', '221cfad6bb8f96b84a8b12b93f2219bd.jpg', 0, NOW() - INTERVAL 2640 MINUTE),
(7, 8, 'Biscuit has claimed the new quilt. I spent two months on it and he took about two minutes to decide it was his. Fair, honestly.', '3e18c81e8a12e7cb45314f7ac7a2a886.jpg', 0, NOW() - INTERVAL 180 MINUTE),
(8, 2, 'Last roll of film from the summer finally came back. This meadow was ten minutes from the train station and nobody else was there. 🌼', '496327b0d79e1f2278d089e10c4870b7.jpg', 0, NOW() - INTERVAL 5880 MINUTE),
(9, 3, 'Window seat, lemon loaf, and a book I\'ve been saving. Some evenings just ask to be slow.', '9587a55e768142ce5bf61366fa2df462.jpg', 0, NOW() - INTERVAL 7800 MINUTE),
(10, 1, 'Small win: my pothos cutting has roots! I check it every morning like it\'s going to tell me something.', NULL, 0, NOW() - INTERVAL 360 MINUTE),
(11, 4, 'Question for the walkers here — do you bring a thermos or is that just me? Tea at the top of a hill is unbeatable.', NULL, 0, NOW() - INTERVAL 6600 MINUTE),
(12, 6, 'Finished my essay a whole day early for the first time this semester. I don\'t know who I am anymore.', NULL, 0, NOW() - INTERVAL 3600 MINUTE),
(13, 7, 'Trying something new: writing down one nice thing about each day before bed. Today\'s was the bus driver who waited for me while I ran across the square.', NULL, 0, NOW() - INTERVAL 8400 MINUTE),
(14, 5, 'Mended my favourite jumper instead of replacing it. The patch is a slightly different green and I kind of love it more now.', NULL, 0, NOW() - INTERVAL 9600 MINUTE),
(15, 8, 'Made soup from whatever was left in the fridge and it turned out to be the best thing I\'ve cooked all week. Leek, potato, a sad carrot. Delicious.', NULL, 0, NOW() - INTERVAL 1560 MINUTE),
(16, 2, 'Reminder to myself, and maybe you: you don\'t have to photograph every lovely thing. Sometimes just look at it. 📷', NULL, 0, NOW() - INTERVAL 840 MINUTE);

INSERT INTO postComment (id, user_id, post_id, parent_comment_id, content, createdAt) VALUES
(1, 2, 1, NULL, 'This is so lovely! The pots are perfect. 🌱', NOW() - INTERVAL 1740 MINUTE),
(2, 1, 1, 1, 'Thank you! They\'re thrifted — so happy with how it turned out.', NOW() - INTERVAL 1690 MINUTE),
(3, 3, 1, NULL, 'Dramatic thyme is my favourite kind of thyme.', NOW() - INTERVAL 1660 MINUTE),
(4, 1, 1, 3, 'It flops over every afternoon like it\'s fainting. Then it\'s fine again by morning 😅', NOW() - INTERVAL 1630 MINUTE),
(5, 7, 1, NULL, 'Rosemary on a sunny windowsill is the best smell.', NOW() - INTERVAL 1500 MINUTE),
(6, 2, 2, NULL, 'That fog! Which trail is this? I\'d love to bring my camera.', NOW() - INTERVAL 3030 MINUTE),
(7, 4, 2, 6, 'The one past the old mill, start from the north parking lot. Go early!', NOW() - INTERVAL 2990 MINUTE),
(8, 5, 2, NULL, 'Saying hello to mushrooms is correct behaviour.', NOW() - INTERVAL 2920 MINUTE),
(9, 1, 3, NULL, 'These look incredible. Patience is the hardest ingredient.', NOW() - INTERVAL 4455 MINUTE),
(10, 6, 3, NULL, 'Your grandmother would be proud. Also please adopt me.', NOW() - INTERVAL 4380 MINUTE),
(11, 3, 3, 10, 'Haha, there\'s a spare chair and always a spare bun.', NOW() - INTERVAL 4355 MINUTE),
(12, 8, 3, NULL, 'Okay I\'m making these this weekend. Do you use cardamom in the filling?', NOW() - INTERVAL 4100 MINUTE),
(13, 3, 3, 12, 'Just a pinch! Plus a little brown butter. Report back 🧡', NOW() - INTERVAL 4040 MINUTE),
(14, 7, 4, NULL, 'That green is so soft. You\'ll get there!', NOW() - INTERVAL 1120 MINUTE),
(15, 1, 4, NULL, 'Sleeve island is a real place and I\'ve lived there too.', NOW() - INTERVAL 1050 MINUTE),
(16, 5, 4, 15, 'Send supplies (more cocoa).', NOW() - INTERVAL 1030 MINUTE),
(17, 7, 5, NULL, 'Good luck! Rainy reading days are the best kind of productive.', NOW() - INTERVAL 445 MINUTE),
(18, 5, 6, NULL, 'Pressed flowers in a journal is such a gentle thing to keep.', NOW() - INTERVAL 2570 MINUTE),
(19, 7, 6, 18, 'It\'s like a little bookmark for a season.', NOW() - INTERVAL 2530 MINUTE),
(20, 2, 6, NULL, 'The colours on that page 😍', NOW() - INTERVAL 2460 MINUTE),
(21, 5, 7, NULL, 'Two months of work, two minutes to claim. Cats are the best critics.', NOW() - INTERVAL 155 MINUTE),
(22, 1, 7, NULL, 'Biscuit has excellent taste!', NOW() - INTERVAL 140 MINUTE),
(23, 8, 7, 22, 'He would like you to know he agrees.', NOW() - INTERVAL 125 MINUTE),
(24, 3, 7, NULL, 'The quilt is gorgeous, by the way.', NOW() - INTERVAL 110 MINUTE),
(25, 4, 8, NULL, 'Film always makes summer look like a memory already.', NOW() - INTERVAL 5760 MINUTE),
(26, 7, 9, NULL, 'Lemon loaf + window seat = perfect evening.', NOW() - INTERVAL 7740 MINUTE),
(27, 6, 9, NULL, 'What\'s the book?? I need to know.', NOW() - INTERVAL 7690 MINUTE),
(28, 3, 9, 27, 'A re-read of a very old favourite. I\'ll tell you on Sunday 📚', NOW() - INTERVAL 7645 MINUTE),
(29, 8, 10, NULL, 'Roots! That\'s the best feeling.', NOW() - INTERVAL 300 MINUTE),
(30, 2, 11, NULL, 'Thermos always. Hot chocolate though.', NOW() - INTERVAL 6550 MINUTE),
(31, 8, 11, NULL, 'Thermos and a squashed sandwich. The squashing is part of it.', NOW() - INTERVAL 6460 MINUTE),
(32, 4, 11, 31, 'Squashed sandwiches taste better on hills, it\'s science.', NOW() - INTERVAL 6430 MINUTE),
(33, 3, 12, NULL, 'Look at you! Treat yourself to something nice.', NOW() - INTERVAL 3560 MINUTE),
(34, 1, 13, NULL, 'I love this. Stealing the idea.', NOW() - INTERVAL 8310 MINUTE),
(35, 6, 15, NULL, 'Sad carrot soup is a genre and it always wins.', NOW() - INTERVAL 1485 MINUTE);

INSERT INTO postLike (user_id, post_id, createdAt) VALUES
(2, 1, NOW() - INTERVAL 1575 MINUTE),
(3, 1, NOW() - INTERVAL 1350 MINUTE),
(7, 1, NOW() - INTERVAL 1125 MINUTE),
(5, 1, NOW() - INTERVAL 900 MINUTE),
(8, 1, NOW() - INTERVAL 675 MINUTE),
(6, 1, NOW() - INTERVAL 450 MINUTE),
(4, 1, NOW() - INTERVAL 225 MINUTE),
(2, 2, NOW() - INTERVAL 2600 MINUTE),
(1, 2, NOW() - INTERVAL 2080 MINUTE),
(5, 2, NOW() - INTERVAL 1560 MINUTE),
(8, 2, NOW() - INTERVAL 1040 MINUTE),
(6, 2, NOW() - INTERVAL 520 MINUTE),
(1, 3, NOW() - INTERVAL 3857 MINUTE),
(6, 3, NOW() - INTERVAL 3214 MINUTE),
(8, 3, NOW() - INTERVAL 2571 MINUTE),
(7, 3, NOW() - INTERVAL 1929 MINUTE),
(4, 3, NOW() - INTERVAL 1286 MINUTE),
(5, 3, NOW() - INTERVAL 643 MINUTE),
(7, 4, NOW() - INTERVAL 960 MINUTE),
(1, 4, NOW() - INTERVAL 720 MINUTE),
(3, 4, NOW() - INTERVAL 480 MINUTE),
(2, 4, NOW() - INTERVAL 240 MINUTE),
(7, 5, NOW() - INTERVAL 360 MINUTE),
(4, 5, NOW() - INTERVAL 240 MINUTE),
(3, 5, NOW() - INTERVAL 120 MINUTE),
(5, 6, NOW() - INTERVAL 2112 MINUTE),
(2, 6, NOW() - INTERVAL 1584 MINUTE),
(1, 6, NOW() - INTERVAL 1056 MINUTE),
(6, 6, NOW() - INTERVAL 528 MINUTE),
(5, 7, NOW() - INTERVAL 158 MINUTE),
(1, 7, NOW() - INTERVAL 135 MINUTE),
(3, 7, NOW() - INTERVAL 113 MINUTE),
(2, 7, NOW() - INTERVAL 90 MINUTE),
(7, 7, NOW() - INTERVAL 68 MINUTE),
(6, 7, NOW() - INTERVAL 45 MINUTE),
(4, 7, NOW() - INTERVAL 23 MINUTE),
(4, 8, NOW() - INTERVAL 4410 MINUTE),
(1, 8, NOW() - INTERVAL 2940 MINUTE),
(7, 8, NOW() - INTERVAL 1470 MINUTE),
(7, 9, NOW() - INTERVAL 5850 MINUTE),
(6, 9, NOW() - INTERVAL 3900 MINUTE),
(5, 9, NOW() - INTERVAL 1950 MINUTE),
(8, 10, NOW() - INTERVAL 240 MINUTE),
(7, 10, NOW() - INTERVAL 120 MINUTE),
(2, 11, NOW() - INTERVAL 4400 MINUTE),
(8, 11, NOW() - INTERVAL 2200 MINUTE),
(3, 12, NOW() - INTERVAL 2700 MINUTE),
(1, 12, NOW() - INTERVAL 1800 MINUTE),
(7, 12, NOW() - INTERVAL 900 MINUTE),
(1, 13, NOW() - INTERVAL 4200 MINUTE),
(1, 14, NOW() - INTERVAL 6400 MINUTE),
(7, 14, NOW() - INTERVAL 3200 MINUTE),
(6, 15, NOW() - INTERVAL 1040 MINUTE),
(3, 15, NOW() - INTERVAL 520 MINUTE),
(4, 16, NOW() - INTERVAL 630 MINUTE),
(7, 16, NOW() - INTERVAL 420 MINUTE),
(1, 16, NOW() - INTERVAL 210 MINUTE);

COMMIT;
