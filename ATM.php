<?php

require_once 'functions.php';

if (!file_exists('data.json')) {
    echo "[КРИТИЧЕСКАЯ ОШИБКА] База данных пользователей не найдена!\n";
    exit();
}

$jsonData = file_get_contents('data.json');

$users = json_decode($jsonData, true);

if ($users === null) {
    echo "[КРИТИЧЕСКАЯ ОШИБКА] Неудачное чтение базы данных.\n";
    exit();
}

echo "--=== Банкомат ===---\n";
echo "Добрый день!\n";
echo "Пожалуйста, введите логин и 4-значный код!\n";
echo "--=== Банкомат ===---\n";

$login = trim(readline("Введите логин: "));
$code = trim(readline("Введите пароль: "));

if (mb_strlen($code) !== 4) {
    echo "[ОШИБКА] Неверный формат кода (должно быть 4 цифры)!\n";
    exit();
}

$userKey = null; 

foreach ($users as $key => $account) {
    if ($login === $account['user'] && $code === $account['password']) {
        $userKey = $key;
        break;
    }
}

if ($userKey === null) {
    echo "[ОШИБКА] Такой пользователь не найден, или неверный код!\n";
    exit();
}

echo "Добро пожаловать в систему, {$users[$userKey]['user']}!\n\n";

while (true) {
    echo "--- Меню операций ---\n";
    echo "1. Показать баланс\n";
    echo "2. Положить деньги на счёт\n";
    echo "3. Снять деньги со счета\n";
    echo "4. Выход\n";
    echo "5. О программе\n";
    
    $operation = trim(readline("Выберите операцию (1-5): "));
    echo "\n";

    switch ($operation) {
        case '1':
            showBalance($users[$userKey]['balance']);
            break;
            
        case '2':
            deposit($users[$userKey]['balance']);
            break;
            
        case '3':
            withdraw($users[$userKey]['balance']);
            break;
            
        case '4':
            echo "Сохранение данных в базу...\n";
            $updatedJson = json_encode($users, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
            file_put_contents('data.json', $updatedJson);

            echo "Спасибо, что воспользовались услугами нашего банкомата. Всего доброго!\n";
            break 2;
        case '5':
        	showAbout();
        	break;
        default:
            echo "[ОШИБКА] Неверный ввод! Выберите пункт от 1 до 5.\n\n";
            break;
    }
}
?>