CREATE DATABASE IF NOT EXISTS marvel_db CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE marvel_db;

CREATE TABLE characters (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  alias VARCHAR(150),
  origin VARCHAR(150),
  power TEXT,
  image VARCHAR(255),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NULL ON UPDATE CURRENT_TIMESTAMP
);
USE marvel_db;

INSERT INTO characters (name, alias, origin, power, image) VALUES
('Tony Stark', 'Iron Man', 'New York, USA', 'Armor suit, genius-level intellect, advanced weapons', NULL),
('Steve Rogers', 'Captain America', 'Brooklyn, USA', 'Super soldier serum, enhanced strength, leadership', NULL),
('Thor Odinson', 'Thor', 'Asgard', 'God of Thunder, lightning control, wields Mjolnir hammer', NULL),
('Natasha Romanoff', 'Black Widow', 'Russia', 'Expert combatant, espionage, agility, martial arts', NULL),
('Bruce Banner', 'Hulk', 'Dayton, Ohio, USA', 'Superhuman strength, regeneration, transforms into Hulk when angry', NULL);


