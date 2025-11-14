# 🚀 Быстрый старт / Quick Start Guide

Это краткое руководство для быстрого запуска проекта.

## ⚡ Минимальные требования

- Python 3.8+
- PHP 7.4+ с Yii 2
- OpenAI API ключ
- curl (для тестирования)

## 📦 Установка за 5 минут

### Вариант 1: С Docker (рекомендуется)

```bash
# 1. Клонируйте проект
cd Tales

# 2. Создайте .env файл
copy .env.example .env  # Windows
cp .env.example .env    # Linux/Mac

# 3. Отредактируйте .env и добавьте свой OpenAI API ключ
# OPENAI_API_KEY=sk-your-key-here

# 4. Запустите с Docker
docker-compose up -d

# 5. Проверьте что API работает
curl http://localhost:8000/health
```

### Вариант 2: Без Docker (Windows)

```bash
# 1. Запустите Python API
start-api.bat

# 2. В новом терминале проверьте API
test-api.bat

# 3. Настройте Yii2 модуль (см. ниже)
```

### Вариант 3: Без Docker (Linux/Mac)

```bash
# 1. Сделайте скрипт исполняемым
chmod +x start-api.sh

# 2. Запустите Python API
./start-api.sh

# 3. В новом терминале проверьте API
curl http://localhost:8000/health
```

## 🔧 Настройка Yii2 модуля

1. Скопируйте модуль в ваше Yii2 приложение:
```bash
cp -r yii2-module/story your-yii2-app/modules/
```

2. Добавьте в `config/web.php`:
```php
'modules' => [
    'story' => [
        'class' => 'app\modules\story\Module',
        'pythonApiUrl' => 'http://localhost:8000',
    ],
],
```

3. Откройте в браузере:
```
http://your-yii2-app/index.php?r=story
```

## ✅ Проверка работы

### Python API

```bash
# Проверка здоровья
curl http://localhost:8000/health

# Тестовая генерация сказки
curl -X POST http://localhost:8000/generate_story \
  -H "Content-Type: application/json" \
  -d '{"age": 7, "language": "ru", "characters": ["Колобок", "Лиса"]}'
```

### Yii2 Module

1. Откройте форму в браузере
2. Заполните поля:
   - Возраст: 7
   - Язык: Русский
   - Персонажи: выберите 2-3 персонажа
3. Нажмите "Создать сказку"
4. Наблюдайте генерацию в реальном времени!

## 🎯 Примеры использования

### Русская сказка для 7-летнего ребенка

```bash
curl -X POST http://localhost:8000/generate_story \
  -H "Content-Type: application/json" \
  -d '{
    "age": 7,
    "language": "ru",
    "characters": ["Колобок", "Лиса", "Медведь"]
  }'
```

### Казахская сказка для 6-летнего ребенка

```bash
curl -X POST http://localhost:8000/generate_story \
  -H "Content-Type: application/json" \
  -d '{
    "age": 6,
    "language": "kk",
    "characters": ["Алдар Көсе", "Әйел Арстан"]
  }'
```

### Python скрипт

```python
import requests

response = requests.post(
    'http://localhost:8000/generate_story',
    json={
        'age': 8,
        'language': 'ru',
        'characters': ['Заяц', 'Волк', 'Баба-Яга']
    },
    stream=True
)

for chunk in response.iter_content(chunk_size=None, decode_unicode=True):
    if chunk:
        print(chunk, end='', flush=True)
```

## 🐛 Возникли проблемы?

### Python API не запускается

```bash
# Проверьте версию Python
python --version  # Должна быть 3.8+

# Переустановите зависимости
cd python-api
pip install -r requirements.txt --force-reinstall

# Проверьте .env файл
cat .env  # Linux/Mac
type .env  # Windows
```

### OpenAI API ошибки

1. Проверьте API ключ в `.env`
2. Убедитесь что у вас есть кредиты на аккаунте OpenAI
3. Проверьте логи: запустите API и посмотрите вывод

### Yii2 модуль не работает

1. Проверьте что Python API запущен: `curl http://localhost:8000/health`
2. Проверьте `pythonApiUrl` в конфигурации
3. Посмотрите логи Yii2: `runtime/logs/app.log`

### Не работает потоковая передача

Для Nginx добавьте в конфигурацию:
```nginx
location / {
    fastcgi_buffering off;
    proxy_buffering off;
}
```

## 📚 Дальнейшие шаги

1. Прочитайте полную документацию в [README.md](README.md)
2. Изучите [Python API документацию](python-api/README.md)
3. Изучите [Yii2 Module документацию](yii2-module/README.md)
4. Настройте персонажей в `yii2-module/models/StoryForm.php`
5. Кастомизируйте стили в view файлах

## 🎨 Кастомизация

### Добавить персонажей

Редактируйте `yii2-module/models/StoryForm.php`:
```php
public static $availableCharacters = [
    'ru' => [
        'Колобок',
        'Ваш новый персонаж',
        // ...
    ],
];
```

### Изменить модель OpenAI

Редактируйте `python-api/app/main.py`:
```python
stream = client.chat.completions.create(
    model="gpt-4",  # Измените на gpt-4, gpt-3.5-turbo и т.д.
    # ...
)
```

### Изменить стили

Редактируйте CSS в:
- `yii2-module/views/default/index.php` - форма
- `yii2-module/views/default/generate-header.php` - результат

## 💡 Полезные команды

```bash
# Остановить Docker контейнер
docker-compose down

# Просмотр логов
docker-compose logs -f

# Перезапустить API
docker-compose restart python-api

# Обновить зависимости Python
cd python-api
pip install -r requirements.txt --upgrade
```

## 🎉 Готово!

Теперь вы можете генерировать персонализированные сказки!

Если что-то не работает, смотрите [полную документацию](README.md) или создайте issue.

---

**Приятного использования! 📚✨**
