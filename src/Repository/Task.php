<?php

namespace App\Repository;

use App\Service\Database;

/**
 * This class retrieves the database connection and executes the queries for the tasks.
 */
class Task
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
     * Function that retrieves all tasks and information.
     * @return array returns the array of task values
     */
    public function readAllTasks(): array
    {
        $stmt = $this->database->getPdo()->query("SELECT tp6_task.id_task,
                                                         tp6_task.title,
                                                         tp6_task.description,
                                                         tp6_task.status,
                                                         tp6_task.id_user_story,
                                                         tp6_user_story.description AS description_user_story,
                                                         tp6_sprint.name
                                                  FROM tp6_task
                                                  LEFT JOIN tp6_user_story ON tp6_task.id_user_story = tp6_user_story.id_user_story
                                                  LEFT JOIN tp6_sprint ON tp6_task.id_sprint = tp6_sprint.id_sprint
                                                  ORDER BY id_task ASC");

        return $stmt->fetchAll();
    }
}
