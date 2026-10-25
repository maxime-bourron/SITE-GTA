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
}
