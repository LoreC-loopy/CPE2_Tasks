
CREATE DATABASE `school_db`;
USE `school_db`;

-- TABLE: `accounts`
CREATE TABLE `accounts`
(
`username` varchar(100) not null unique,
`password` varchar(100) not null
);

SELECT * FROM `accounts`;

-- Use only to drop the `student_record`
SET SQL_SAFE_UPDATES = 0;
DROP TABLE `accounts`;
SET SQL_SAFE_UPDATES = 1;

INSERT INTO `accounts` (`username`, `password`) VALUES
('admin','admin'),
('user','user');


-- TABLE: `student_record`
CREATE TABLE `student_record`
(
`id` int auto_increment primary key,
`name` varchar(50) not null unique,
`course` varchar(10) not null,
`email` varchar(50) null unique
) ENGINE=InnoDB;

SELECT * FROM `student_record`;

-- Use only to drop the `student_record`
SET SQL_SAFE_UPDATES = 0;
DROP TABLE `student_record`;
SET SQL_SAFE_UPDATES = 1;

INSERT INTO `student_record` (`name`,`course`,`email`) VALUES 
("Juan Dela Cruz","BSIT","juan@email.com"),
("Maria Santos","BSCS","maria@email.com"),
("Pedro Reyes","BSIS","pedro@email.com"),
("Ana Lopez","BSIT","ana@email.com"),
("Carlo Mendoza","BSCS","carlo@email.com"),
("Liza Ramos","BSIS","liza@email.com"),
("Mark Flores","BSIT","mark@email.com"),
("Joy Bautista","BSCS","joy@email.com");
