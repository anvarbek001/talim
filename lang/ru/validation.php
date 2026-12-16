<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Сообщения валидации (ruscha)
    |--------------------------------------------------------------------------
    |
    | Ochiq sahifalar va kirish/ro'yxatdan o'tish formalarida ishlatiladigan
    | qoidalar. Ro'yxatda yo'q qoida uchun Laravel fallback (en) xabari chiqadi.
    |
    */

    'accepted' => 'Необходимо принять поле «:attribute».',
    'alpha_dash' => 'Поле «:attribute» может содержать только буквы, цифры, дефис и подчёркивание.',
    'array' => 'Поле «:attribute» должно быть списком.',
    'boolean' => 'Поле «:attribute» должно быть «да» или «нет».',
    'confirmed' => 'Поле «:attribute» не совпадает с подтверждением.',
    'current_password' => 'Неверный пароль.',
    'date' => 'Поле «:attribute» должно быть датой.',
    'email' => 'Поле «:attribute» должно быть корректным email-адресом.',
    'exists' => 'Выбранное значение поля «:attribute» не найдено.',
    'file' => 'Поле «:attribute» должно быть файлом.',
    'image' => 'Поле «:attribute» должно быть изображением.',
    'in' => 'Выбрано недопустимое значение поля «:attribute».',
    'integer' => 'Поле «:attribute» должно быть целым числом.',
    'lowercase' => 'Поле «:attribute» должно быть в нижнем регистре.',
    'max' => [
        'array' => 'Поле «:attribute» может содержать не более :max элементов.',
        'file' => 'Размер файла «:attribute» не должен превышать :max КБ.',
        'numeric' => 'Поле «:attribute» не может быть больше :max.',
        'string' => 'Поле «:attribute» не может быть длиннее :max символов.',
    ],
    'min' => [
        'array' => 'Поле «:attribute» должно содержать не менее :min элементов.',
        'file' => 'Размер файла «:attribute» должен быть не менее :min КБ.',
        'numeric' => 'Поле «:attribute» должно быть не меньше :min.',
        'string' => 'Поле «:attribute» должно содержать не менее :min символов.',
    ],
    'numeric' => 'Поле «:attribute» должно быть числом.',
    'password' => [
        'letters' => 'Поле «:attribute» должно содержать хотя бы одну букву.',
        'mixed' => 'Поле «:attribute» должно содержать заглавные и строчные буквы.',
        'numbers' => 'Поле «:attribute» должно содержать хотя бы одну цифру.',
        'symbols' => 'Поле «:attribute» должно содержать хотя бы один символ.',
        'uncompromised' => 'Этот пароль встречался в утечках данных. Выберите другой.',
    ],
    'regex' => 'Поле «:attribute» имеет неверный формат.',
    'required' => 'Поле «:attribute» обязательно для заполнения.',
    'same' => 'Поля «:attribute» и «:other» должны совпадать.',
    'string' => 'Поле «:attribute» должно быть строкой.',
    'unique' => 'Такое значение поля «:attribute» уже занято.',
    'url' => 'Поле «:attribute» должно быть корректной ссылкой.',

    'custom' => [
        'email' => [
            'unique' => 'Этот email уже зарегистрирован. Попробуйте войти.',
        ],
    ],

    'attributes' => [
        'name' => 'Имя',
        'email' => 'Email',
        'password' => 'Пароль',
        'password_confirmation' => 'Подтверждение пароля',
        'current_password' => 'Текущий пароль',
        'role' => 'Роль',
        'university_id' => 'Вуз',
        'topic' => 'Тема',
        'message' => 'Отзыв',
        'rating' => 'Оценка',
        'terms' => 'Условия использования',
    ],

];
