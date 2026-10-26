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


    // ============================== CREATE ==============================
    /**
     * Function that allows for the creation of a task.
     * @param array $data retrieve the form data
     * @return bool returns whether the query was successful.
     */
    public function createTask(array $data): bool
    {
        // Prepare the query
        $stmt = $this->database->getPdo()->prepare("INSERT INTO tp6_task (title, description, status) VALUES (:title, :description, :status)");

        // Add the retrieved data to the query
        return $stmt->execute([
            'title'=> $data['title'],
            'description'=> $data['description'] ?: null,
            'status'=> $data['status'] ?: 'Nouveau'
        ]);
    }


    // ============================== READ ==============================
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

    /**
     * Function that retrieves all task statuses.
     * @return array returns the array of status values
     */
    public function readAllStatuses(): array
    {
        $stmt = $this->database->getPdo()->query("SHOW COLUMNS FROM tp6_task LIKE 'status'");
        $type = $stmt->fetch()['Type'];

        // Remove "enum(", ")" and the quotes
        $values = str_replace(["enum(", ")", "'"], "", $type);

        // Split on commas
        return explode(",", $values);
    }


    // ============================== DELETE ==============================
    /**
     * Function that allows for the deletion of a task.
     * @param array $ids retrieve the list of selected IDs
     * @return bool returns whether the query was successful.
     */
    public function deleteTasks(array $ids): bool
    {
        if (empty($ids)) return false;

        $in = implode(',', array_fill(0, count($ids), '?'));
        $stmt = $this->database->getPdo()->prepare("DELETE FROM tp6_task_resource WHERE id_task IN ($in)");
        $stmt->execute($ids);
        $stmt = $this->database->getPdo()->prepare("DELETE FROM tp6_task WHERE id_task IN ($in)");
        return $stmt->execute($ids);
    }
}
