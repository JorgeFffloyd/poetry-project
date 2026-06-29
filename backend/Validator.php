<?php
class Validator
{
    public function validate($data)
    {
        $errors = [];
        
        if (empty($data['name'])) {
            $errors['name'] = 'Имя обязательно для заполнения';
        } elseif (strlen($data['name']) < 2) {
            $errors['name'] = 'Имя должно содержать минимум 2 символа';
        } elseif (!preg_match('/^[а-яА-Яa-zA-Z\s\-]+$/u', $data['name'])) {
            $errors['name'] = 'Имя может содержать только буквы и пробелы';
        }
        
        if (empty($data['email'])) {
            $errors['email'] = 'Email обязателен для заполнения';
        } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Введите корректный email адрес';
        }
        
        if (empty($data['poem'])) {
            $errors['poem'] = 'Текст стихотворения обязателен';
        } elseif (strlen($data['poem']) < 10) {
            $errors['poem'] = 'Стихотворение должно содержать минимум 10 символов';
        }
        
        if (!isset($data['agree']) || $data['agree'] != 1) {
            $errors['agree'] = 'Необходимо согласиться с условиями публикации';
        }
        
        return $errors;
    }
    
    public function validateUpdate($data)
    {
        $errors = [];
        
        if (isset($data['name']) && strlen($data['name']) < 2) {
            $errors['name'] = 'Имя должно содержать минимум 2 символа';
        }
        
        if (isset($data['email']) && !empty($data['email'])) {
            if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
                $errors['email'] = 'Введите корректный email адрес';
            }
        }
        
        if (isset($data['poem']) && strlen($data['poem']) < 10) {
            $errors['poem'] = 'Стихотворение должно содержать минимум 10 символов';
        }
        
        return $errors;
    }
}