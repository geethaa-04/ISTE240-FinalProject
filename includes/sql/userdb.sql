-- Copy this code into your Adminer for a new instance of the DB

-- user table yipee
CREATE TABLE IF NOT EXISTS 'Group240User' (
    'id' INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    'username' VARCHAR(24) NOT NULL,
    'p_hash' VARCHAR(255) NOT NULL, 
    UNIQUE KEY 'unique_user' ('username') -- ensure no duplicate username i hope
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- If there isn't a entry for a lesson related to an id in the table
-- assume the lesson has not been completed (if there is a partial
-- completion status this table will need to be updated)
CREATE TABLE IF NOT EXISTS 'Group240LessonsCompleted' (
    'id' INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    'user_id' INT UNSIGNED NOT NULL,
    'lesson_id' INT UNSIGNED NOT NULL,
    'completed_at' TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY 'unique_user_lesson' ('user_id', 'lesson_id'),
    CONSTRAINT 'fk_user' -- match to Group240User table for linking what lessons they have completed
        FOREIGN KEY ('user_id') REFERENCES 'Group240User' ('id')
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

