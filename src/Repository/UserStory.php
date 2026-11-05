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

    /**
     * Function that retrieves user story and information.
     * @param int $id retrieve the selected ID to be modified
     * @return array|false returns the array of user story values or false if the user story does not exist
     */
    public function readUserStory(int $id): array|false
    {
        $stmt = $this->database->getPdo()->prepare('SELECT * FROM tp6_user_story WHERE id_user_story = :id');
        $stmt->execute(['id' => $id]);

        return $stmt->fetch();
    }

    /**
     * Function that retrieves all tasks.
     * @return array returns the array of task values
     */
    public function readAllTasks(): array
    {
        $stmt = $this->database->getPdo()->query("SELECT tp6_task.id_task,
                                                         tp6_task.title,
                                                         tp6_task.status,
                                                         tp6_user_story.description AS description_user_story
                                                  FROM tp6_task
                                                  LEFT JOIN tp6_user_story ON tp6_task.id_user_story = tp6_user_story.id_user_story
                                                  ORDER BY description_user_story, id_task ASC");

        return $stmt->fetchAll();
    }


    // ============================== UPDATE ==============================
    /**
     * Function that allows for the update of a user story.
     * @param array $data retrieve the form data
     * @return bool returns whether the query was successful.
     */
    public function updateUserStory(array $data): bool
    {
        $stmt = $this->database->getPdo()->prepare("UPDATE tp6_user_story SET description = :description WHERE id_user_story = :id_user_story");

        return $stmt->execute([
            'description'=> $data['description'],
            'id_user_story'=> $data['id']
        ]);
    }

    /**
     * Function that allows tasks to be assigned to a user story.
     * @param array $data retrieve the form data
     * @param array $ids retrieve the list of selected IDs
     * @return bool returns whether the query was successful.
     */
    public function assignTasks(array $data, array $ids): bool
    {
        if (empty($ids)) return false;

        $stmt = $this->database->getPdo()->prepare("UPDATE tp6_task SET id_user_story = :id_user_story WHERE id_task = :id_task");

        foreach ($ids as $id) {
            $stmt->execute([
                'id_user_story'=> $data['id'],
                'id_task'=> $id
            ]);
        }
        return true;
    }


    // ============================== DELETE ==============================
    /**
     * Function that allows for the deletion of a user story.
     * @param array $ids retrieve the list of selected IDs
     * @return bool returns whether the query was successful.
     */
    public function deleteUserStories(array $ids): bool
    {
        if (empty($ids)) return false;

        $in = implode(',', array_fill(0, count($ids), '?'));
        $stmt = $this->database->getPdo()->prepare("UPDATE tp6_task SET id_user_story = NULL WHERE id_user_story IN ($in)");
        $stmt->execute($ids);
        $stmt = $this->database->getPdo()->prepare("DELETE FROM tp6_user_story WHERE id_user_story IN ($in)");
        return $stmt->execute($ids);
    }
}
