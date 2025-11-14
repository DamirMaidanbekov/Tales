# Story Generator API (Python FastAPI)

REST API сервис для генерации сказок с использованием OpenAI API.

## Возможности

- Генерация сказок на русском и казахском языках
- Поддержка потоковой передачи данных (streaming response)
- Настраиваемые параметры: возраст ребенка, язык, персонажи
- Валидация входных данных
- Форматирование результата в Markdown

## Требования

- Python 3.8+
- OpenAI API ключ

## Установка

1. Клонируйте репозиторий или скопируйте файлы проекта

2. Создайте виртуальное окружение:
```bash
python -m venv venv
```

3. Активируйте виртуальное окружение:
   - Windows:
     ```bash
     venv\Scripts\activate
     ```
   - Linux/Mac:
     ```bash
     source venv/bin/activate
     ```

4. Установите зависимости:
```bash
pip install -r requirements.txt
```

5. Создайте файл `.env` на основе `.env.example`:
```bash
copy .env.example .env  # Windows
cp .env.example .env    # Linux/Mac
```

6. Отредактируйте `.env` и добавьте конфигурацию API:
```
# Для официального OpenAI API (платный)
OPENAI_API_KEY=sk-your-actual-api-key-here
OPENAI_BASE_URL=https://api.openai.com/v1
OPENAI_MODEL=gpt-3.5-turbo

# Для PawanOsman CosmosRP (бесплатный)
OPENAI_API_KEY=pk-your-pawan-api-key-here
OPENAI_BASE_URL=https://api.pawan.krd/cosmosrp/v1
OPENAI_MODEL=gpt-3.5-turbo

# Для других OpenAI-совместимых API
OPENAI_API_KEY=your-api-key
OPENAI_BASE_URL=https://your-alternative-api.com/v1
OPENAI_MODEL=model-name
```

## Запуск

### Режим разработки

```bash
uvicorn app.main:app --reload --host 0.0.0.0 --port 8000
```

### Режим продакшн

```bash
python -m app.main
```

Или с использованием Gunicorn (Linux/Mac):
```bash
pip install gunicorn
gunicorn app.main:app -w 4 -k uvicorn.workers.UvicornWorker --bind 0.0.0.0:8000
```

API будет доступен по адресу: `http://localhost:8000`

## Документация API

После запуска сервера документация доступна по адресам:
- Swagger UI: http://localhost:8000/docs
- ReDoc: http://localhost:8000/redoc

## Использование

### Endpoint: POST /generate_story

Генерирует сказку на основе предоставленных параметров.

#### Параметры запроса (JSON):

```json
{
  "age": 7,
  "language": "ru",
  "characters": ["Заяц", "Волк", "Лиса"]
}
```

- `age` (integer, обязательный): Возраст ребенка (должен быть > 0)
- `language` (string, обязательный): Язык сказки ("ru" для русского, "kk" для казахского)
- `characters` (array, обязательный): Массив имён персонажей (минимум 1)

#### Пример запроса с curl:

```bash
curl -X POST "http://localhost:8000/generate_story" \
  -H "Content-Type: application/json" \
  -d '{
    "age": 6,
    "language": "kk",
    "characters": ["Алдар Көсе", "Әйел Арстан"]
  }'
```

#### Пример запроса с PowerShell:

```powershell
$body = @{
    age = 6
    language = "kk"
    characters = @("Алдар Көсе", "Әйел Арстан")
} | ConvertTo-Json

Invoke-WebRequest -Uri "http://localhost:8000/generate_story" `
    -Method Post `
    -ContentType "application/json" `
    -Body $body
```

#### Пример запроса с Python:

```python
import requests

url = "http://localhost:8000/generate_story"
data = {
    "age": 7,
    "language": "ru",
    "characters": ["Колобок", "Лиса", "Медведь"]
}

response = requests.post(url, json=data, stream=True)

for chunk in response.iter_content(chunk_size=None, decode_unicode=True):
    if chunk:
        print(chunk, end='', flush=True)
```

#### Формат ответа:

Потоковый ответ в формате Markdown:

```markdown
# Сказка для 7-летнего ребёнка

**Язык:** русский  
**Персонажи:** Заяц, Волк

---

[Текст сказки генерируется здесь...]

---
_Сказка сгенерирована: 2025-11-14T12:34:56Z_
```

### Дополнительные endpoints

#### GET /
Информация об API

#### GET /health
Проверка работоспособности сервиса

## Обработка ошибок

API возвращает соответствующие HTTP коды:

- `200 OK` - Успешная генерация сказки
- `422 Unprocessable Entity` - Ошибка валидации входных данных
  ```json
  {
    "detail": "Language must be either 'ru' or 'kk'"
  }
  ```
- `500 Internal Server Error` - Ошибка сервера или проблема с OpenAI API

## Настройка

### Переменные окружения

- `OPENAI_API_KEY` - API ключ для выбранного сервиса (обязательный)
- `OPENAI_BASE_URL` - Базовый URL API (необязательный, по умолчанию: https://api.openai.com/v1)
- `OPENAI_MODEL` - Название модели (необязательный, по умолчанию: gpt-3.5-turbo)

### Поддерживаемые API провайдеры

#### 1. Официальный OpenAI API (платный)
```env
OPENAI_API_KEY=sk-your-openai-key
OPENAI_BASE_URL=https://api.openai.com/v1
OPENAI_MODEL=gpt-3.5-turbo  # или gpt-4, gpt-4o-mini
```
- Получить ключ: https://platform.openai.com/api-keys
- Требуется платная подписка или кредиты

#### 2. PawanOsman CosmosRP (бесплатный)
```env
OPENAI_API_KEY=pk-your-pawan-key
OPENAI_BASE_URL=https://api.pawan.krd/cosmosrp/v1
OPENAI_MODEL=gpt-3.5-turbo
```
- Получить ключ: https://discord.gg/pawan (Discord сервер)
- Бесплатный reverse proxy для ChatGPT

#### 3. Другие OpenAI-совместимые API
Любой сервис, поддерживающий OpenAI API формат:
```env
OPENAI_API_KEY=your-key
OPENAI_BASE_URL=https://your-api.com/v1
OPENAI_MODEL=model-name
```

### Параметры генерации

В файле `app/main.py` можно настроить:
- `temperature` - креативность ответа (по умолчанию: 0.8)
- `max_tokens` - максимальная длина ответа (по умолчанию: 2000)

## Структура проекта

```
python-api/
├── app/
│   └── main.py          # Основной файл приложения
├── .env                 # Переменные окружения (не включать в git)
├── .env.example         # Пример файла с переменными
├── .gitignore           # Игнорируемые файлы git
├── requirements.txt     # Зависимости Python
└── README.md           # Документация
```

## Разработка

### Логирование

Приложение использует стандартный модуль `logging` Python. Логи выводятся в консоль.

### Тестирование

Для тестирования API можно использовать:
- Встроенный Swagger UI (http://localhost:8000/docs)
- curl
- Postman
- Python requests

### Безопасность

⚠️ **Важно:**
- Никогда не коммитьте файл `.env` с реальными API ключами
- Используйте переменные окружения для чувствительных данных
- В продакшн окружении используйте HTTPS
- Рассмотрите добавление rate limiting для защиты от злоупотреблений

## Возможные улучшения

- [ ] Добавить rate limiting
- [ ] Кеширование запросов
- [ ] Метрики и мониторинг
- [ ] Добавить больше моделей OpenAI на выбор
- [ ] Сохранение истории запросов
- [ ] Выбор стиля сказки (смешная, поучительная, приключенческая и т.д.)
- [ ] Поддержка дополнительных языков
- [ ] Unit и integration тесты

## Лицензия

MIT

## Поддержка

При возникновении проблем:
1. Проверьте, что OpenAI API ключ корректен
2. Убедитесь, что все зависимости установлены
3. Проверьте логи приложения
4. Используйте `/health` endpoint для проверки конфигурации
