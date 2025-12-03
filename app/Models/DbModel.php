<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Description of DbModel
 *
 * @author cseon
 */
class DbModel extends Model {

    protected $db;
    private $tableIgnore = ['information_schema', 'mysql', 'performance_schema', 'phpmyadmin', 'sys'];

    protected function initialize() {
        $this->db = \Config\Database::connect();
    }

    /**
     *
     * @return array la liste des BDD
     */
    public function getDatabases() {
        $query = $this->db->query('SHOW DATABASES');
        $rows = $query->getResultArray();
        $values = [];
        foreach ($rows as $results) {
            if (!in_array($results['Database'], $this->tableIgnore)) {
                $values[] = $results['Database'];
            }
        }
        return $values;
    }

    /**
     *
     * @param string $db le nom de la BDD
     * @return array la liste des tables d'une BDD
     */
    public function getDatatables($db) {
        $query = $this->db->query('SHOW TABLES FROM ' . $db);
        $rows = $query->getResultArray();
        $values = [];
        foreach ($rows as $row) {
            foreach ($row as $key => $val) {
                $values[] = $val;
            }
        }
        return $values;
    }

    /**
     *
     * @param string $table le nom de la table
     * @return array la liste des colonnes d'une table
     */
    public function getColumnsFromTable($table) {
        $query = $this->db->query('DESCRIBE ' . $table);
        $rows = $query->getResultArray();
        return $rows;
    }

    /**
     *
     * @param string $table le nom de la table
     * @param int $limit le nombre de lignes requêtées
     * @return array les données d'une table
     */
    public function getData($table, $limit, $filter = null) {
        $select = 'SELECT * FROM ' . $table;
        if ($limit == -1 && is_null($filter)) {
            $query = $this->db->query($select);
        } elseif ($limit == -1 && !is_null($filter)) {
            $query = $this->db->query($select . ' WHERE ' . $filter[0] . ' LIKE "%' . $filter[1] . '%"');
        } else {
            $query = $this->db->query($select . ' LIMIT ' . $limit);
        }
        $rows = $query->getResultArray();
        $values = [];
        foreach ($rows as $row) {
            $values[] = $row;
        }
        return $values;
    }
}
