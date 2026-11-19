-- SQL template for lesson table
-- change the names with _xxx_ 
-- copy this into adminer to create the table

CREATE TABLE IF NOT EXISTS `Group240_lesson#_` (
    `QuestionID` INT AUTO_INCREMENT PRIMARY KEY,
    `Answer` TEXT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- QuestionID = used to match to a Question Element ID
---- Add a Q to the front of the ID # given for the Element ID (EX: "Q".$QuestionID)

-- Answer = used to check if the answer given is correct