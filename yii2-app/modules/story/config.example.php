<?php
/**
 * Пример конфигурации для интеграции модуля Story в Yii 2 приложение
 * 
 * Скопируйте эти настройки в ваш config/web.php
 */

return [
    // ...
    
    'modules' => [
        'story' => [
            'class' => 'app\modules\story\Module',
            
            // URL Python API сервиса (обязательный параметр)
            'pythonApiUrl' => 'http://localhost:8000',
            
            // Таймаут запроса в секундах (по умолчанию: 60)
            'timeout' => 60,
        ],
    ],
    
    // Опционально: настройка URL для модуля
    'components' => [
        'urlManager' => [
            'enablePrettyUrl' => true,
            'showScriptName' => false,
            'rules' => [
                // Маршруты для модуля Story
                'story' => 'story/default/index',
                'story/<action:\w+>' => 'story/default/<action>',
                
                // Другие правила...
            ],
        ],
    ],
    
    // ...
];
