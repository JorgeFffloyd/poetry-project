<?php
class Router
{
    private $controller;
    
    public function __construct()
    {
        $this->controller = new Controller();
    }
    
    public function dispatch()
    {
        $method = $_SERVER['REQUEST_METHOD'];
        $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $path = str_replace('/backend', '', $path);
        $segments = explode('/', trim($path, '/'));
        
        $action = $segments[0] ?? ($_GET['action'] ?? '');
        $id = $segments[1] ?? null;
        
        try {
            switch ($method) {
                case 'POST':
                    if ($action === 'submit' || $action === '') {
                        $this->controller->submit();
                    } elseif ($action === 'login') {
                        $this->controller->login();
                    } else {
                        $this->sendError(404, 'Endpoint not found');
                    }
                    break;
                    
                case 'PUT':
                    if ($action === 'user' && $id) {
                        $this->controller->update($id);
                    } else {
                        $this->sendError(404, 'Endpoint not found');
                    }
                    break;
                    
                case 'GET':
                    if ($action === 'user' && $id) {
                        $this->controller->getUser($id);
                    } elseif ($action === 'profile') {
                        $this->controller->getProfile();
                    } else {
                        $this->sendError(404, 'Endpoint not found');
                    }
                    break;
                    
                default:
                    $this->sendError(405, 'Method not allowed');
            }
        } catch (Exception $e) {
            $this->sendError(500, $e->getMessage());
        }
    }
    
    private function sendError($code, $message)
    {
        http_response_code($code);
        echo json_encode(['error' => $message]);
        exit();
    }
}