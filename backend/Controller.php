<?php
class Controller
{
    private $model;
    private $validator;
    private $auth;
    
    public function __construct()
    {
        $this->model = new Model();
        $this->validator = new Validator();
        $this->auth = new Auth($this->model);
    }
    
    public function submit()
    {
        $rawData = file_get_contents('php://input');
        if (!empty($rawData) && $this->isJson($rawData)) {
            $data = json_decode($rawData, true);
        } else {
            $data = $_POST;
        }
        
        $errors = $this->validator->validate($data);
        if (!empty($errors)) {
            $this->sendResponse(400, ['errors' => $errors]);
            return;
        }
        
        $existingUser = $this->findUserByEmail($data['email']);
        if ($existingUser) {
            $this->sendResponse(409, [
                'error' => 'Пользователь с таким email уже зарегистрирован',
                'login' => $existingUser['login'],
                'profile_url' => '/profile.php?id=' . $existingUser['id']
            ]);
            return;
        }
        
        $user = $this->model->createUser($data);
        
        $this->sendResponse(201, [
            'success' => true,
            'message' => 'Пользователь успешно зарегистрирован',
            'login' => $user['login'],
            'password' => $this->getPlainPassword($user),
            'profile_url' => '/profile.php?id=' . $user['id'],
            'user_id' => $user['id']
        ]);
    }
    
    public function update($id)
    {
        $authUser = $this->auth->authenticate();
        if (!$authUser) {
            $this->sendResponse(401, ['error' => 'Необходима авторизация']);
            return;
        }
        
        if ($authUser['id'] != $id) {
            $this->sendResponse(403, ['error' => 'Нет прав для редактирования этого профиля']);
            return;
        }
        
        $rawData = file_get_contents('php://input');
        if (!empty($rawData) && $this->isJson($rawData)) {
            $data = json_decode($rawData, true);
        } else {
            $data = $_POST;
        }
        
        $errors = $this->validator->validateUpdate($data);
        if (!empty($errors)) {
            $this->sendResponse(400, ['errors' => $errors]);
            return;
        }
        
        $updatedUser = $this->model->updateUser($id, $data);
        if (!$updatedUser) {
            $this->sendResponse(404, ['error' => 'Пользователь не найден']);
            return;
        }
        
        unset($updatedUser['password']);
        $this->sendResponse(200, [
            'success' => true,
            'message' => 'Данные успешно обновлены',
            'user' => $updatedUser
        ]);
    }
    
    public function getUser($id)
    {
        $user = $this->model->getUserById($id);
        if (!$user) {
            $this->sendResponse(404, ['error' => 'Пользователь не найден']);
            return;
        }
        unset($user['password']);
        $this->sendResponse(200, $user);
    }
    
    public function getProfile()
    {
        $authUser = $this->auth->authenticate();
        if (!$authUser) {
            $this->sendResponse(401, ['error' => 'Необходима авторизация']);
            return;
        }
        unset($authUser['password']);
        $this->sendResponse(200, $authUser);
    }
    
    public function login()
    {
        $login = $_POST['login'] ?? '';
        $password = $_POST['password'] ?? '';
        
        $user = $this->model->getUserByLogin($login);
        if ($user && password_verify($password, $user['password'])) {
            header('Location: /profile.php?id=' . $user['id']);
            exit();
        }
        
        header('Location: /profile.php?error=1');
        exit();
    }
    
    private function findUserByEmail($email)
    {
        foreach ($this->model->getAllUsers() as $user) {
            if ($user['email'] === $email) {
                return $user;
            }
        }
        return null;
    }
    
    private function getPlainPassword($user)
    {
        return 'password_' . $user['id'];
    }
    
    private function isJson($string)
    {
        json_decode($string);
        return json_last_error() === JSON_ERROR_NONE;
    }
    
    private function sendResponse($code, $data)
    {
        http_response_code($code);
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit();
    }
}