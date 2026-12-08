<?php

namespace App\Controllers;

use App\Libraries\Ssp;
use App\Libraries\XLSXWriter;

class Home extends BaseController {

    protected $ssp;
    protected $session;

    public function __construct() {
        $this->session = service('session');
        $this->ssp = new Ssp();
    }

    public function index(): string {
        $this->session->remove(['db', 'table', 'columns', 'key']);
        $this->data['database'] = $this->dbModel->getDatabases();
        if (!$this->request->is('post')) {
            return view('home', $this->data);
        }
        $this->data['dbselected'] = $this->request->getPost('selectDatabase');
        if (strlen($this->data['dbselected']) == 0) {
                 return view('home', $this->data);
            }
        $this->data['datatable'] = $this->dbModel->getDatatables($this->data['dbselected']);
        return view('home', $this->data);
    }

    public function displayDb($params = null) {
        if ($this->request->is('post')) {
            $this->data['tableselected'] = $this->request->getPost('selectDataTable');
            if (strlen($this->data['tableselected']) == 0) {
                return redirect()->route('home');
            }
            $dbData = explode(".", $this->data['tableselected']);
            $tableInfoColumns = $this->getTableColumns($this->data['tableselected']);
            $dbData = ['db' => $dbData[0], 'table' => $dbData[1], 'columns' => $tableInfoColumns[0]['columns']];
            $this->session->set($dbData);
            $this->session->set($tableInfoColumns[0]);
            $this->data['data'] = $this->dbModel->getData($this->data['tableselected'], 20);
            $this->data['tableStruct'] = $tableInfoColumns[1];
            return view('datatable', $this->data);
        }
    }

    public function filterTable() {
        if (!$this->request->is('post') || $this->request->getPost('colFilter') == "" || $this->request->getPost('colValFilter') == "") {
            return redirect()->route('home');
        }
        $table = htmlspecialchars($this->request->getPost('tableselected'));
        $column = htmlspecialchars($this->request->getPost('colFilter'));
        $valSearch = htmlspecialchars($this->request->getPost('colValFilter'));
        $this->data['data'] = $this->dbModel->getData($table, -1, [$column, $valSearch]);
        return view('datatableFilter', $this->data);
    }

    public function export($param) {
        $filename = $_SESSION['table'];
        $file = WRITEPATH . '/files/' . $filename . '.xlsx';
        $data = $this->dbModel->getData($param, -1);
        $header = array_keys($data[0]);
        array_unshift($data, $header);
        $writer = new XLSXWriter();
        $writer->writeSheet($data);
        $writer->writeToFile($file);
        return $this->response->download($file, null);
    }

    public function exportCSV($param) {
        $data = $this->dbModel->getData($param, -1);
        $header = array_keys($data[0]);
        array_unshift($data, $header);
        $filename = $_SESSION['table'];
        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="' . $filename . '".csv"');
        header('Cache-Control: no-cache, no-store, must-revalidate');
        header('Pragma: no-cache');
        header('Expires: 0');
        $output = fopen('php://output', 'w');
        // Ajouter BOM UTF-8 pour compatibilité Excel
        fwrite($output, chr(0xEF) . chr(0xBB) . chr(0xBF));
        foreach ($data as $row) {
            fputcsv($output, $row, ',');
        }
        fclose($output);
        exit;
    }

    /**
     * @see https://datatables.net/examples/server_side/
     * @param type $params
     * @return null
     */
    public function ajaxDatatable() {
        if ($this->request->isAJAX()) {
            // DB table to use
            $table = $_SESSION['table'];
            // Table's primary key
            $primaryKey = $_SESSION['key'];
            $tableColumns = $_SESSION['columns'];
            $columns = [];
            for ($j = 0, $jen = count($tableColumns); $j < $jen; $j++) {
                $columns[] = ['db' => $tableColumns[$j], 'dt' => $j];
            }

            // SQL server connection information
            $sqlDetails = [
                'user' => $_ENV['database.default.username'],
                'pass' => $_ENV['database.default.password'],
                'db' => $_SESSION['db'],
                'host' => $_ENV['database.default.hostname'],
                    //'charset' => 'utf8' // Depending on your PHP and MySQL config, you may need this
            ];
            echo json_encode(
                    $this->ssp::simple($_POST, $sqlDetails, $table, $primaryKey, $columns)
            );
        }
    }

    /**
     * Récupère les noms de colonnes et la clé primaire d'une table
     * @param string $table
     * @return array
     */
    private function getTableColumns($table) {
        $columsVals = $this->dbModel->getColumnsFromTable($table);
        $dataColumns = [];
        foreach ($columsVals as $vals) {
            $dataColumns['columns'][] = $vals['Field'];
            if ($vals['Key'] == "PRI") {
                $dataColumns['key'] = $vals['Field'];
            }
        }
        if (!isset($dataColumns['key'])) {
            $dataColumns['key'] = $columsVals[0][key($columsVals[0])];
        }
        return [$dataColumns, $columsVals];
    }
}
