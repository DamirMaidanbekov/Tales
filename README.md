# 📚 Tales - Генератор сказок / Story Generator

Полнофункциональная система для генерации персонализированных сказок с использованием OpenAI API. Состоит из двух компонентов:

1. **Python FastAPI Backend** - REST API сервис для генерации сказок
2. **Yii2 PHP Module** - Веб-интерфейс для взаимодействия с пользователем

## ✨ Основные возможности

- 🌍 Поддержка русского и казахского языков
- 👶 Генерация сказок для детей разного возраста (1-18 лет)
- 🎭 Выбор персонажей из предустановленного списка
- ⚡ Потоковая передача данных (streaming) - текст появляется в реальном времени
- 🎨 Красивый и интуитивный веб-интерфейс
- 📝 Форматирование результата в Markdown/HTML
- 🛡️ Валидация данных на всех уровнях
- 🔧 Гибкая конфигурация

## 📋 Требования

### Python API
- Python 3.8+
- FastAPI
- OpenAI API ключ
- Uvicorn

### Yii2 Module
- PHP 7.4+
- Yii 2.0+
- cURL extension
- Composer (для установки Yii2)

## 🚀 Быстрый старт

### 1. Установка Python API

```bash
# Перейдите в директорию Python API
cd python-api

# Создайте виртуальное окружение
python -m venv venv

# Активируйте виртуальное окружение
# Windows:
venv\Scripts\activate
# Linux/Mac:
source venv/bin/activate

# Установите зависимости
pip install -r requirements.txt

# Создайте .env файл
copy .env.example .env  # Windows
cp .env.example .env    # Linux/Mac

# Отредактируйте .env и добавьте конфигурацию API
# См. подробности ниже в разделе "Конфигурация API"

# Запустите сервер
uvicorn app.main:app --reload --host 0.0.0.0 --port 8000
```

API будет доступен по адресу: http://localhost:8000

### 2. Установка Yii2 Module

```bash
# Скопируйте папку yii2-module/story в директорию modules вашего Yii2 приложения
cp -r yii2-module your-yii2-app/modules/story
```

Добавьте модуль в конфигурацию Yii2 (`config/web.php`):

```php
return [
    'modules' => [
        'story' => [
            'class' => 'app\modules\story\Module',
            'pythonApiUrl' => 'http://localhost:8000',
            'timeout' => 60,
        ],
    ],
];
```

### 3. Использование

1. Убедитесь, что Python API запущен
2. Откройте в браузере: `http://your-yii2-app/index.php?r=story`
3. Заполните форму:
   - Укажите возраст ребёнка
   - Выберите язык
   - Выберите персонажей
4. Нажмите "Создать сказку"
5. Наслаждайтесь сгенерированной сказкой!

## 📖 Документация

Подробная документация доступна в каждом компоненте:

- [Python API Documentation](python-api/README.md)
- [Yii2 Module Documentation](yii2-module/README.md)

## 🏗️ Архитектура

```
┌─────────────────┐      HTTP Request        ┌──────────────────┐
│                 │ ─────────────────────>   │                  │
│  Yii2 Frontend  │                          │  Python FastAPI  │
│    (PHP)        │  <─────────────────────  │    Backend       │
│                 │   Streaming Response     │                  │
└─────────────────┘                          └──────────────────┘
                                                      │
                                                      │ API Call
                                                      ▼
                                             ┌──────────────────┐
                                             │                  │
                                             │   OpenAI API     │
                                             │                  │
                                             └──────────────────┘
```

### Поток данных

1. Пользователь заполняет форму в Yii2 интерфейсе
2. Yii2 валидирует данные
3. Yii2 отправляет HTTP POST запрос к Python API
4. Python API формирует prompt и отправляет его OpenAI
5. OpenAI возвращает потоковый ответ
6. Python API пересылает поток клиенту
7. Yii2 конвертирует Markdown в HTML и отображает пользователю

## 🔧 Конфигурация

### Конфигурация API

Система поддерживает любые OpenAI-совместимые API. Конфигурация в `.env` файле:

#### Вариант 1: Официальный OpenAI API (платный)
```env
OPENAI_API_KEY=sk-your-openai-key
OPENAI_BASE_URL=https://api.openai.com/v1
OPENAI_MODEL=gpt-3.5-turbo
```
- Получить ключ: https://platform.openai.com/api-keys
- Требуется платная подписка или кредиты
- Доступные модели: gpt-3.5-turbo, gpt-4, gpt-4o-mini

#### Вариант 2: PawanOsman CosmosRP (бесплатный)
```env
OPENAI_API_KEY=pk-your-pawan-key
OPENAI_BASE_URL=https://api.pawan.krd/cosmosrp/v1
OPENAI_MODEL=gpt-3.5-turbo
```
- Получить ключ: https://discord.gg/pawan (Discord сервер)
- Бесплатный reverse proxy для ChatGPT
- Рекомендуется для тестирования

#### Вариант 3: Другие OpenAI-совместимые API
```env
OPENAI_API_KEY=your-api-key
OPENAI_BASE_URL=https://your-api.com/v1
OPENAI_MODEL=model-name
```
Поддерживается любой сервис с OpenAI-совместимым API форматом.

### Python API

Дополнительные параметры в `app/main.py`:
- `temperature` - креативность (0.0-1.0, по умолчанию: 0.8)
- `max_tokens` - максимальная длина ответа (по умолчанию: 2000)

### Yii2 Module

Параметры в `config/web.php`:
```php
'story' => [
    'class' => 'app\modules\story\Module',
    'pythonApiUrl' => 'http://localhost:8000',  // URL Python API
    'timeout' => 60,                            // Таймаут запроса
],
```

Персонажи в `models/StoryForm.php`:
```php
public static $availableCharacters = [
    'ru' => ['Колобок', 'Лиса', ...],
    'kk' => ['Алдар Көсе', 'Әйел Арстан', ...],
];
```

## 📝 Примеры запросов

### cURL

```bash
curl -X POST "http://localhost:8000/generate_story" \
  -H "Content-Type: application/json" \
  -d '{
    "age": 7,
    "language": "ru",
    "characters": ["Колобок", "Лиса", "Медведь"]
  }'
```

### Python

```python
import requests

response = requests.post(
    "http://localhost:8000/generate_story",
    json={
        "age": 6,
        "language": "kk",
        "characters": ["Алдар Көсе", "Әйел Арстан"]
    },
    stream=True
)

for chunk in response.iter_content(chunk_size=None, decode_unicode=True):
    if chunk:
        print(chunk, end='', flush=True)
```

### PowerShell

```powershell
$body = @{
    age = 7
    language = "ru"
    characters = @("Заяц", "Волк")
} | ConvertTo-Json

Invoke-WebRequest -Uri "http://localhost:8000/generate_story" `
    -Method Post `
    -ContentType "application/json" `
    -Body $body
```

## 🧪 Тестирование

### Python API

```bash
# Проверка работоспособности
curl http://localhost:8000/health

# Просмотр документации API
# Откройте в браузере: http://localhost:8000/docs
```

### Yii2 Module

1. Откройте форму в браузере
2. Заполните тестовыми данными
3. Проверьте генерацию сказки
4. Убедитесь, что текст появляется постепенно

## 🎨 Пример результата

```markdown
# Сказка для 7-летнего ребёнка

**Язык:** русский  
**Персонажи:** Колобок, Лиса

---

Жил-был Колобок, румяный и круглый. Он любил гулять по лесу и 
встречать новых друзей. Однажды он встретил хитрую Лису...

[продолжение сказки]

---
_Сказка сгенерирована: 2025-11-14T12:34:56Z_
```

## 🔒 Безопасность

### Рекомендации для продакшн

1. **API ключи**: Никогда не коммитьте `.env` файлы
2. **HTTPS**: Используйте HTTPS для обоих сервисов
3. **Rate Limiting**: Добавьте ограничение запросов
4. **Валидация**: Всегда валидируйте входные данные
5. **CORS**: Настройте правильные CORS политики
6. **Мониторинг**: Отслеживайте использование API и ошибки

## 🚧 Возможные улучшения

- [ ] **Кеширование** - сохранение сгенерированных сказок
- [ ] **История запросов** - БД для хранения истории
- [ ] **Стили сказок** - выбор жанра (смешная, поучительная, приключенческая)
- [ ] **Больше языков** - английский, турецкий и др.
- [ ] **Экспорт** - сохранение в PDF, DOCX
- [ ] **Иллюстрации** - генерация картинок с помощью DALL-E
- [ ] **Аудио** - озвучивание сказок через TTS API
- [ ] **Пользовательские персонажи** - возможность добавлять своих персонажей
- [ ] **Рейтинг** - оценка сгенерированных сказок
- [ ] **Социальный шеринг** - публикация в соц. сетях

## 📊 Структура проекта

```
Tales/
├── python-api/                 # Python FastAPI Backend
│   ├── app/
│   │   └── main.py            # Основное приложение
│   ├── requirements.txt        # Python зависимости
│   ├── .env.example           # Пример конфигурации
│   ├── .gitignore             # Git ignore правила
│   └── README.md              # Документация Python API
│
├── yii2-module/               # Yii2 PHP Module
│   ├── Module.php             # Класс модуля
│   ├── controllers/
│   │   └── DefaultController.php
│   ├── models/
│   │   └── StoryForm.php
│   ├── views/
│   │   └── default/
│   │       ├── index.php
│   │       ├── generate-header.php
│   │       └── generate-footer.php
│   └── README.md              # Документация Yii2 модуля
│
└── README.md                  # Этот файл
```

## 🤝 Вклад в проект

Если вы хотите улучшить проект:

1. Fork репозитория
2. Создайте feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit изменений (`git commit -m 'Add some AmazingFeature'`)
4. Push в branch (`git push origin feature/AmazingFeature`)
5. Откройте Pull Request

## 🐛 Известные проблемы

- Потоковая передача может не работать с некоторыми конфигурациями Nginx (требуется `fastcgi_buffering off`)
- При большом количестве одновременных запросов может потребоваться rate limiting
- Markdown конвертер в Yii2 модуле базовый, может не поддерживать сложные конструкции

## 📜 Лицензия

MIT License - см. LICENSE файл для деталей

## 👨‍💻 Автор

Создано как тестовое задание для демонстрации навыков работы с:
- Python (FastAPI)
- PHP (Yii 2)
- OpenAI API и совместимые сервисы
- Streaming HTTP responses
- REST API design
- Full-stack разработки
- Гибкая конфигурация и поддержка разных API провайдеров

## 📞 Контакты

При возникновении вопросов или проблем:
- Проверьте документацию
- Посмотрите логи приложения
- Создайте issue в репозитории

---

**Приятного использования! Пусть каждая сказка будет уникальной и волшебной! ✨📚🎭**
