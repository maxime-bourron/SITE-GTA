<?php

namespace App\Repository;

use App\Service\Database;

/**
 * This class retrieves the database connection and executes the queries for the sprints.
 */
class Sprint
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
     * Function that allows for the creation of a sprint.
     * @param array $data retrieve the form data
     * @return bool returns whether the query was successful.
     */
    public function createSprint(array $data): bool
    {
        // Prepare the query
        $stmt = $this->database->getPdo()->prepare("INSERT INTO tp6_sprint (name, start_date, end_date) VALUES (:name, :start_date, :end_date)");

        // Add the retrieved data to the query
        return $stmt->execute([
            'name'=> $data['name'],
            'start_date'=> $data['start_date'],
            'end_date'=> $data['end_date']
        ]);
    }


    // ============================== READ ==============================
    /**
     * Function that retrieves all sprints and information.
     * @return array returns the array of sprint values
     */
    public function readAllSprints(): array
    {
        $stmt = $this->database->getPdo()->query("SELECT *
                                                  FROM tp6_sprint
                                                  ORDER BY is_archived, start_date");

        return $stmt->fetchAll();
    }

    /**
     * Function that retrieves sprint and information.
     * @param int $id retrieve the selected ID to be modified
     * @return array returns the array of sprint values
     */
    public function readSprint(int $id): array
    {
        $stmt = $this->database->getPdo()->prepare('SELECT * FROM tp6_sprint WHERE id_sprint = :id');
        $stmt->execute(['id' => $id]);

        return $stmt->fetch();
    }


    // ============================== UPDATE ==============================
    /**
     * Function that allows for the update of a sprint.
     * @param array $data retrieve the form data
     * @return bool returns whether the query was successful.
     */
    public function updateSprint(array $data): bool
    {
        $stmt = $this->database->getPdo()->prepare("UPDATE tp6_sprint SET name = :name, start_date = :start_date, end_date = :end_date WHERE id_sprint = :id_sprint");

        return $stmt->execute([
            'name'=> $data['name'],
            'start_date'=> $data['start_date'],
            'end_date'=> $data['end_date'],
            'id_sprint'=> $data['id']
        ]);
    }


    // ============================== ARCHIVE ==============================
    /**
     * Function that allows a sprint to be archived.
     * @param array $ids retrieve the list of selected IDs
     * @return bool returns whether the query was successful.
     */
    public function archiveSprints(array $ids): bool
    {
        if (empty($ids)) return false;

        $in = implode(',', array_fill(0, count($ids), '?'));
        $stmt = $this->database->getPdo()->prepare("UPDATE tp6_sprint SET is_archived = 1 WHERE id_sprint IN ($in)");
        return $stmt->execute($ids);
    }
}
