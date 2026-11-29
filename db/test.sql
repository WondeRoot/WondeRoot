CREATE DATABASE IF NOT EXISTS wonderroot;
USE wonderroot;

DROP TABLE IF EXISTS enigmes_avancement;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    login VARCHAR(100) NOT NULL UNIQUE,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'utilisateur'
);

INSERT INTO users (login, username, password, role) VALUES
('adminweb', 'Admin Web', MD5('adminweb'), 'adminweb'),
('adminsys', 'Admin Sys', MD5('adminsys'), 'adminsys');


CREATE TABLE `enigmes_avancement` (
                                      `user_id` int(11) NOT NULL,
                                      `enigme_id` int(11) NOT NULL,
                                      `status` int(11) NOT NULL,
                                      `nb_try` int(11) NOT NULL,
                                      `tempsdebut` datetime ,
                                      `tempsfin` datetime
);

ALTER TABLE `enigmes_avancement`
    ADD PRIMARY KEY (`user_id`,`enigme_id`);

ALTER TABLE `enigmes_avancement`
    ADD CONSTRAINT `enigmes_avancement_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

