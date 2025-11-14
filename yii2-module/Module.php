<?php

namespace app\modules\story;

/**
 * Класс модуля Story (Генератор сказок)
 */
class Module extends \yii\base\Module
{
    /**
     * @inheritdoc
     */
    public $controllerNamespace = 'app\modules\story\controllers';

    /**
     * @var string Базовый URL Python API
     */
    public $pythonApiUrl = 'http://localhost:8000';

    /**
     * @var int Таймаут запроса в секундах
     */
    public $timeout = 60;

    /**
     * @inheritdoc
     */
    public function init()
    {
        parent::init();
        
        // Дополнительный код инициализации
    }
}
