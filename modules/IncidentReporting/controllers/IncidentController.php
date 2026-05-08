<?php
/**
 * IncidentReporting Module
 * Controllers for incident management
 */

class IncidentController {
    private $model;

    public function __construct($conn) {
        require_once 'models/Incident.php';
        $this->model = new Incident($conn);
    }

    public function list() {
        return $this->model->getAll();
    }

    public function create($data) {
        return $this->model->insert($data);
    }

    public function update($id, $data) {
        return $this->model->update($id, $data);
    }

    public function delete($id) {
        return $this->model->delete($id);
    }

    public function getById($id) {
        return $this->model->getById($id);
    }
}
