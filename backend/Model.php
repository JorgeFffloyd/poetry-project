<?php
class Model
{
    private $dbFile;
    private $data;
    
    public function __construct()
    {
        $this->dbFile = __DIR__ . '/data/users.json';
        $this->loadData();
    }
    
    private function loadData()
    {
        if (!file_exists($this->dbFile)) {
            $this->data = ['users' => [], 'next_id' => 1];
            $this->saveData();
        } else {
            $content = file_get_contents($this->dbFile);
            $this->data = json_decode($content, true);
            if (!isset($this->data['users'])) {
                $this->data['users'] = [];
            }
            if (!isset($this->data['next_id'])) {
                $this->data['next_id'] = 1;
            }
        }
    }
    
    private function saveData()
    {
        file_put_contents(
            $this->dbFile, 
            json_encode($this->data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
        );
    }
    
    public function createUser($userData)
    {
        $user = [
            'id' => $this->data['next_id']++,
            'name' => $userData['name'],
            'email' => $userData['email'],
            'title' => $userData['title'] ?? '',
            'poem' => $userData['poem'],
            'period' => $userData['period'] ?? '',
            'newsletter' => isset($userData['newsletter']) ? (bool)$userData['newsletter'] : false,
            'login' => $this->generateLogin($userData['name']),
            'password' => password_hash($this->generatePassword(), PASSWORD_DEFAULT),
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ];
        
        $this->data['users'][] = $user;
        $this->saveData();
        
        return $user;
    }
    
    public function getUserById($id)
    {
        foreach ($this->data['users'] as $user) {
            if ($user['id'] == $id) {
                return $user;
            }
        }
        return null;
    }
    
    public function getUserByLogin($login)
    {
        foreach ($this->data['users'] as $user) {
            if ($user['login'] === $login) {
                return $user;
            }
        }
        return null;
    }
    
    public function updateUser($id, $data)
    {
        $index = $this->findUserIndex($id);
        if ($index === null) {
            return null;
        }
        
        $allowed = ['name', 'email', 'title', 'poem', 'period', 'newsletter'];
        foreach ($allowed as $field) {
            if (isset($data[$field])) {
                if ($field === 'newsletter') {
                    $this->data['users'][$index][$field] = (bool)$data[$field];
                } else {
                    $this->data['users'][$index][$field] = $data[$field];
                }
            }
        }
        
        $this->data['users'][$index]['updated_at'] = date('Y-m-d H:i:s');
        $this->saveData();
        
        return $this->data['users'][$index];
    }
    
    private function findUserIndex($id)
    {
        foreach ($this->data['users'] as $index => $user) {
            if ($user['id'] == $id) {
                return $index;
            }
        }
        return null;
    }
    
    private function generateLogin($name)
    {
        $base = $this->translit($name);
        $base = preg_replace('/[^a-z0-9]/', '', strtolower($base));
        $login = 'user_' . $base;
        
        $counter = 1;
        $originalLogin = $login;
        while ($this->getUserByLogin($login)) {
            $login = $originalLogin . '_' . $counter++;
        }
        
        return $login;
    }
    
    private function generatePassword($length = 10)
    {
        $chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
        return substr(str_shuffle($chars), 0, $length);
    }
    
    private function translit($text)
    {
        $map = [
            'а' => 'a', 'б' => 'b', 'в' => 'v', 'г' => 'g', 'д' => 'd',
            'е' => 'e', 'ё' => 'e', 'ж' => 'zh', 'з' => 'z', 'и' => 'i',
            'й' => 'y', 'к' => 'k', 'л' => 'l', 'м' => 'm', 'н' => 'n',
            'о' => 'o', 'п' => 'p', 'р' => 'r', 'с' => 's', 'т' => 't',
            'у' => 'u', 'ф' => 'f', 'х' => 'h', 'ц' => 'c', 'ч' => 'ch',
            'ш' => 'sh', 'щ' => 'sch', 'ь' => '', 'ы' => 'y', 'ъ' => '',
            'э' => 'e', 'ю' => 'yu', 'я' => 'ya'
        ];
        return strtr(mb_strtolower($text), $map);
    }
    
    public function getAllUsers()
    {
        return $this->data['users'];
    }
}