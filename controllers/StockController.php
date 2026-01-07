<?php

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../models/Stock.php';

class StockController
{
    private $stockModel;

    public function __construct()
    {
        $db = Database::getConnection();
        $this->stockModel = new Stock($db);
    }

    // État du stock
    public function index()
    {
        echo json_encode($this->stockModel->getStock());
    }

    // Alertes stock faible
    public function alert()
    {
        echo json_encode($this->stockModel->stockFaible());
    }
}
