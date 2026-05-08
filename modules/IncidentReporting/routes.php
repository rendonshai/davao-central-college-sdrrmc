<?php
/**
 * IncidentReporting Module Routes
 * 
 * Register module routes here
 * Example: incident/list, incident/create, incident/edit, etc.
 */

// Check if user is logged in
if (!isLoggedIn()) {
    redirect('index.php?action=login');
}

global $conn;
require_once __DIR__ . '/controllers/IncidentController.php';

$incidentController = new IncidentController($conn);

$moduleAction = $_GET['module_action'] ?? null;

// IncidentReporting Routes
if ($action == 'incident') {
    switch ($moduleAction) {
        case 'list':
            $incidents = $incidentController->list();
            include __DIR__ . '/views/list.php';
            break;
        
        case 'create':
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                if ($incidentController->create($_POST)) {
                    setFlash('success', 'Incident reported successfully');
                    redirect('index.php?action=incident&module_action=list');
                } else {
                    setFlash('error', 'Failed to report incident');
                }
            }
            include __DIR__ . '/views/create.php';
            break;
        
        case 'edit':
            $incidentId = $_GET['id'] ?? null;
            if (!$incidentId) {
                setFlash('error', 'Invalid incident ID');
                redirect('index.php?action=incident&module_action=list');
            }
            $incident = $incidentController->getById($incidentId);
            if (!$incident) {
                setFlash('error', 'Incident not found');
                redirect('index.php?action=incident&module_action=list');
            }
            include __DIR__ . '/views/edit.php';
            break;
        
        case 'view':
            $incidentId = $_GET['id'] ?? null;
            if (!$incidentId) {
                redirect('index.php?action=incident&module_action=list');
            }
            $incident = $incidentController->getById($incidentId);
            if (!$incident) {
                setFlash('error', 'Incident not found');
                redirect('index.php?action=incident&module_action=list');
            }
            include __DIR__ . '/views/view.php';
            break;
        
        default:
            redirect('index.php?action=incident&module_action=list');
    }
}
