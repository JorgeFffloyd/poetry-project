<?php
class Auth
{
    private $model;
    
    public function __construct($model)
    {
        $this->model = $model;
    }
    
    public function authenticate()
    {
        if (isset($_SERVER['PHP_AUTH_USER']) && isset($_SERVER['PHP_AUTH_PW'])) {
            $login = $_SERVER['PHP_AUTH_USER'];
            $password = $_SERVER['PHP_AUTH_PW'];
            
            $user = $this->model->getUserByLogin($login);
            if ($user && password_verify($password, $user['password'])) {
                return $user;
            }
        }
        
        $headers = getallheaders();
        if (isset($headers['Authorization'])) {
            $auth = $headers['Authorization'];
            if (strpos($auth, 'Bearer ') === 0) {
                $token = substr($