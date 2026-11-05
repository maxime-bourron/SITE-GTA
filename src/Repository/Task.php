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

    /**
     * Function that allows resources to be assigned to a task.
     * @param array $data retrieve the form data
     * @param array $ids retrieve the list of selected IDs
     * @return bool returns whether the query was successful.
     */
    public function assignResources(array $data, array $ids): bool
    {
        $stmt = $this->database->getPdo()->prepare("DELETE FROM tp6_task_resource WHERE id_task = :id_task");
        $stmt->execute([
            'id_task'=> $data['id']
        ]);

        if (empty($ids)) return true;

        $stmt = $this->database->getPdo()->prepare("INSERT INTO tp6_task_resource (id_task, id_resource) VALUES (:id_task, :id_resource)");
        foreach ($ids as $id) {
            $stmt->execute([
                'id_task'=> $data['id'],
                'id_resource'=> $id
            ]);
        }
        return true;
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
     * Function that retrieves task and information.
     * @param int $id retrieve the selected ID to be modified
     * @return array|false returns the array of task values or false if the task does not exist
     */
    public function readTask(int $id): array|false
    {
        $stmt = $this->database->getPdo()->prepare('SELECT * FROM tp6_task WHERE id_task = :id');
        $stmt->execute(['id' => $id]);

        return $stmt->fetch();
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

    /**
     * Function that retrieves all resources.
     * @return array returns the array of resources values
     */
    public function readAllResources(): array
    {
        $stmt = $this->database->getPdo()->query("SELECT *
                                                  FROM tp6_resource
                                                  ORDER BY id_resource ASC");

        return $stmt->fetchAll();
    }

    /**
     * Function that retrieves the IDs of the resources assigned to a task.
     * @param int $idTask retrieve the ID of the task
     * @return array returns the array of resource IDs
     */
    public function readAssignedResourcesIds(int $idTask): array
    {
        $stmt = $this->database->getPdo()->prepare("SELECT id_resource FROM tp6_task_resource WHERE id_task = :id_task");
        $stmt->execute(['id_task' => $idTask]);

        return array_column($stmt->fetchAll(), 'id_resource');
    }


    // ============================== UPDATE ==============================
    /**
     * Function that allows for the update of a task.
     * @param array $data retrieve the form data
     * @return bool returns whether the query was successful.
     */
    public function updateTask(array $data): bool
    {
        $stmt = $this->database->getPdo()->prepare("UPDATE tp6_task SET title = :title, description = :description, status = :status WHERE id_task = :id_task");

        return $stmt->execute([
            'title'=> $data['title'],
            'description'=> $data['description'] ?: null,
            'status'=> $data['status'],
            'id_task'=> $data['id']
        ]);
    }

    /**
     * Function that allows for the update of the status of a task.
     * @param int $idTask retrieve the ID of the task
     * @param string $status retrieve the new status
     * @return bool returns whether the query was successful.
     */
    public function updateStatus(int $idTask, string $status): bool
    {
        $stmt = $this->database->getPdo()->prepare("UPDATE tp6_task SET status = :status WHERE id_task = :id_task");

        return $stmt->execute([
            'status'  => $status,
            'id_task' => $idTask
        ]);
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
