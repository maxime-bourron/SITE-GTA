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


    // ============================== CREATE ==============================
    /**
     * Function that allows for the creation of a user story.
     * @param array $data retrieve the form data
     * @return bool returns whether the query was successful.
     */
    public function createUserStory(array $data): bool
    {
        // Prepare the query
        $stmt = $this->database->getPdo()->prepare("INSERT INTO tp6_user_story (description) VALUES (:description)");

        // Add the retrieved data to the query
        return $stmt->execute([
            'description'=> $data['description']
        ]);
    }


    // ============================== READ ==============================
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
