# Story Module для Yii 2

Модуль для интеграции с Python Story Generator API. Предоставляет веб-интерфейс для генерации сказок с поддержкой потоковой передачи данных.

## Возможности

- Интуитивная форма для создания сказок
- Поддержка русского и казахского языков
- Выбор персонажей из предустановленного списка
- Потоковое отображение результата (текст появляется по мере генерации)
- Красивый и адаптивный интерфейс
- Обработка ошибок с понятными сообщениями

## Требования

- Yii 2.0 или выше
- PHP 7.4 или выше
- cURL extension (обычно включён по умолчанию)
- Запущенный Python Story Generator API

## Установка

### Шаг 1: Копирование файлов модуля

Скопируйте папку `yii2-module` в директорию `modules` вашего Yii2 приложения:

```
your-yii2-app/
└── modules/
    └── story/
        ├── Module.php
        ├── controllers/
        │   └── DefaultController.php
        ├── models/
        │   └── StoryForm.php
        └── views/
            └── default/
                ├── index.php
                ├── generate-header.php
                └── generate-footer.php
```

### Шаг 2: Регистрация модуля

Добавьте модуль в конфигурацию приложения (`config/web.php`):

```php
return [
    // ...
    'modules' => [
        'story' => [
            'class' => 'app\modules\story\Module',
            // URL Python API сервиса
            'pythonApiUrl' => 'http://localhost:8000',
            // Таймаут запроса в секундах
            'timeout' => 60,
        ],
    ],
    // ...
];
```

### Шаг 3: Настройка URL

Убедитесь, что в конфигурации `urlManager` включена поддержка красивых URL (опционально):

```php
'urlManager' => [
    'enablePrettyUrl' => true,
    'showScriptName' => false,
    'rules' => [
        'story' => 'story/default/index',
        'story/<action:\w+>' => 'story/default/<action>',
    ],
],
```

## Конфигурация

### Параметры модуля

В конфигурации модуля можно задать следующие параметры:

```php
'modules' => [
    'story' => [
        'class' => 'app\modules\story\Module',
        
        // URL Python API (обязательный)
        'pythonApiUrl' => 'http://localhost:8000',
        
        // Таймаут запроса в секундах (по умолчанию: 60)
        'timeout' => 60,
    ],
],
```

### Настройка персонажей

Чтобы добавить или изменить список персонажей, отредактируйте файл `models/StoryForm.php`:

```php
public static $availableCharacters = [
    'ru' => [
        'Колобок',
        'Лиса',
        'Ваш персонаж',
        // добавьте больше персонажей
    ],
    'kk' => [
        'Алдар Көсе',
        'Әйел Арстан',
        'Ваш персонаж',
        // добавьте больше персонажей
    ],
];
```

## Использование

### Доступ к модулю

После установки модуль будет доступен по адресу:
- С красивыми URL: `http://your-app.com/story`
- Без красивых URL: `http://your-app.com/index.php?r=story`

### Создание сказки

1. Откройте форму генерации сказки
2. Заполните поля:
   - **Возраст ребёнка**: от 1 до 18 лет
   - **Язык**: выберите русский или казахский
   - **Персонажи**: выберите минимум одного персонажа (список обновляется при смене языка)
3. Нажмите "Создать сказку"
4. Наблюдайте, как сказка появляется в реальном времени

### Пример использования в приложении

Вы можете добавить ссылку на генератор сказок в навигационное меню:

```php
// views/layouts/main.php
echo Nav::widget([
    'options' => ['class' => 'navbar-nav navbar-right'],
    'items' => [
        ['label' => 'Главная', 'url' => ['/site/index']],
        ['label' => 'Генератор сказок', 'url' => ['/story']],
        // другие пункты меню
    ],
]);
```

## Архитектура

### Потоковая передача данных

Модуль использует cURL с `CURLOPT_WRITEFUNCTION` для получения потоковых данных от Python API и немедленной передачи их клиенту. Это позволяет пользователю видеть текст сказки по мере её генерации.

Процесс:
1. Форма отправляет данные контроллеру
2. Контроллер валидирует данные
3. Делается HTTP запрос к Python API
4. HTML-заголовок отправляется клиенту немедленно
5. По мере получения данных от API они конвертируются из Markdown в HTML и отправляются клиенту
6. HTML-футер отправляется после завершения

### Конвертация Markdown

Модуль включает простой Markdown-парсер, который конвертирует:
- Заголовки (# ## ###)
- Жирный текст (**текст**)
- Курсив (*текст* или _текст_)
- Горизонтальные линии (---)
- Параграфы

### Обработка ошибок

Модуль обрабатывает следующие типы ошибок:
- Ошибки валидации формы
- Недоступность Python API
- HTTP ошибки от Python API
- Таймауты запросов

Все ошибки отображаются пользователю через flash-сообщения Yii2.

## Структура файлов

```
story/
├── Module.php                          # Класс модуля с конфигурацией
├── controllers/
│   └── DefaultController.php           # Контроллер с логикой
├── models/
│   └── StoryForm.php                   # Модель формы с валидацией
└── views/
    └── default/
        ├── index.php                   # Форма создания сказки
        ├── generate-header.php         # Заголовок страницы результата
        └── generate-footer.php         # Футер страницы результата
```

## Примеры кода

### Использование модели в контроллере

```php
use app\modules\story\models\StoryForm;

$model = new StoryForm();
$model->age = 7;
$model->language = 'ru';
$model->characters = ['Колобок', 'Лиса'];

if ($model->validate()) {
    $apiData = $model->toApiFormat();
    // отправка на API
}
```

### Получение списка языков

```php
$languages = StoryForm::getLanguages();
// ['ru' => 'Русский', 'kk' => 'Казахский (Қазақша)']
```

## Настройка стилей

Стили определены непосредственно в view-файлах. Для кастомизации:

1. **Форма** (`views/default/index.php`):
   - Измените CSS в блоке `<style>`
   - Настройте цвета, размеры, анимации

2. **Страница результата** (`views/default/generate-header.php`):
   - Измените градиент фона
   - Настройте цветовую схему сказки
   - Добавьте дополнительные анимации

## Расширение функциональности

### Добавление истории запросов

Создайте таблицу в БД:

```sql
CREATE TABLE story_history (
    id INT PRIMARY KEY AUTO_INCREMENT,
    age INT NOT NULL,
    language VARCHAR(2) NOT NULL,
    characters TEXT NOT NULL,
    story_text TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);
```

Создайте ActiveRecord модель и сохраняйте результаты в контроллере.

### Добавление кеширования

```php
use yii\caching\Cache;

public function actionGenerate()
{
    $cacheKey = 'story_' . md5(json_encode($requestData));
    $story = Yii::$app->cache->get($cacheKey);
    
    if ($story === false) {
        // Генерация сказки
        $story = $this->generateStory($requestData);
        Yii::$app->cache->set($cacheKey, $story, 3600); // 1 час
    }
    
    return $story;
}
```

### Добавление выбора стиля

Добавьте поле в форму:

```php
// StoryForm.php
public $style;

public static function getStyles()
{
    return [
        'funny' => 'Смешная',
        'educational' => 'Поучительная',
        'adventure' => 'Приключенческая',
    ];
}
```

Обновите prompt в Python API для учета стиля.

## Отладка

### Проверка соединения с Python API

```php
// Добавьте action в контроллер
public function actionTestApi()
{
    $module = $this->module;
    $ch = curl_init($module->pythonApiUrl . '/health');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    return $this->asJson([
        'status' => $httpCode,
        'response' => $response,
    ]);
}
```

### Логирование запросов

```php
// В контроллере
Yii::info('Story request: ' . json_encode($requestData), 'story');
```

## Производственное развёртывание

### Рекомендации

1. **Безопасность**:
   - Используйте HTTPS для обоих сервисов
   - Добавьте rate limiting
   - Валидируйте все входные данные

2. **Производительность**:
   - Настройте кеширование
   - Используйте CDN для статических ресурсов
   - Оптимизируйте таймауты

3. **Мониторинг**:
   - Логируйте все запросы
   - Отслеживайте ошибки
   - Мониторьте доступность Python API

## Устранение проблем

### Модуль не отвечает

1. Проверьте, что Python API запущен
2. Проверьте `pythonApiUrl` в конфигурации
3. Проверьте логи Yii2 и Python API

### Не работает потоковая передача

1. Убедитесь, что `ob_end_flush()` вызывается
2. Проверьте настройки веб-сервера (отключите buffering)
3. Для Nginx добавьте: `fastcgi_buffering off;`

### Ошибки валидации

1. Проверьте правила валидации в `StoryForm.php`
2. Убедитесь, что выбран хотя бы один персонаж
3. Проверьте диапазон возраста (1-18)

## Лицензия

MIT

## Поддержка

При возникновении проблем:
1. Проверьте логи приложения
2. Убедитесь, что Python API работает корректно
3. Проверьте версии PHP и Yii2
