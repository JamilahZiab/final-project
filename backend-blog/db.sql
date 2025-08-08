CREATE DATABASE simple_blog;
USE simple_blog;

CREATE TABLE `users`(
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(255),
  `email` VARCHAR(255)
);

CREATE TABLE `posts`(
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(255),
  `content` TEXT,
  `user_id` INT,
  FOREIGN KEY (`user_id`) REFERENCES users(`id`)
);

CREATE TABLE `comments`(
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `content` TEXT,
  `post_id` INT,
  `user_id` INT,
  FOREIGN KEY (`post_id`) REFERENCES posts(`id`),
  FOREIGN KEY (`user_id`) REFERENCES users(`id`)
);

-- sample data
INSERT INTO users (name, email) VALUES
  ('Jamilah', 'jamilah@example.com'),
  ('Ahmad', 'ahmad@example.com'),
  ('Ziab', 'ziab@example.com');

INSERT INTO posts (title, content, user_id) VALUES
  ('First post', 'First post', 1),
  ('Second post', 'Another one', 2);

INSERT INTO comments (content, post_id, user_id) VALUES
  ('Interesting', 1, 2),
  ('Thank you', 1, 3),
  ('I like your post', 2, 1);
