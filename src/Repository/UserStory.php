<?php

namespace App\Repository;

use App\Service\Database;

/**
 * This class retrieves the database connection and executes the queries for the user stories.
 */
class UserStory
{
    private $database;

    /**
     * Connection recovery function.
     * @param Database $database request the database connection class
     */
    public function __construct(Database $database)
    {
        $this->database = $database;
    }


    /**
     * Function that retrieves all user stories and information.
     * @return array returns the array of user story values
     */
    public function readAllUserStories(): array
    {
        $stmt = $this->database->getPdo()->query("SELECT *
                                                  FROM tp6_user_story
                                                  ORDER BY id_user_story ASC");

        return $stmt->fetchAll();
    }
}
