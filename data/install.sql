CREATE TABLE mymodule_chat (
    id INT AUTO_INCREMENT NOT NULL,
    owner_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    created DATETIME NOT NULL,
    modified DATETIME DEFAULT NULL,
    PRIMARY KEY(id),
    INDEX IDX_chat_owner (owner_id),
    CONSTRAINT FK_chat_owner FOREIGN KEY (owner_id) REFERENCES user (id) ON DELETE CASCADE
) DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE = InnoDB;

CREATE TABLE mymodule_message (
    id INT AUTO_INCREMENT NOT NULL,
    chat_id INT NOT NULL,
    role VARCHAR(50) NOT NULL,
    content LONGTEXT NOT NULL,
    created DATETIME NOT NULL,
    PRIMARY KEY(id),
    INDEX IDX_message_chat (chat_id),
    CONSTRAINT FK_message_chat FOREIGN KEY (chat_id) REFERENCES mymodule_chat (id) ON DELETE CASCADE
) DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE = InnoDB;
