<?php
require_once __DIR__ . '/../models/DashboardModel.php';

class DashboardController {
    private $model;

    public function __construct() {
        $this->model = new DashboardModel();
    }

    // Retourne les statistiques du jour : ventes, dépenses, stock, bénéfice
    public function stats() {
        $ventes = $this->model->getVentesDuJour();
        $depenses = $this->model->getDepensesDuJour();
        $stock = $this->model->getStockTotal();
        $benefice = $ventes - $depenses;

        return [
            'ventes' => $ventes,
            'depenses' => $depenses,
            'stock' => $stock,
            'benefice' => $benefice
        ];
    }

    // Retourne les 10 dernières ventes
    public function latestVentes() {
        return $this->model->getDernieresVentes(10);
    }
}