# 📁 Project Structure

Полная структура проекта Tales - Генератор сказок.

```
Tales/
│
├── 📄 README.md                        # Главная документация проекта
├── 📄 QUICKSTART.md                    # Руководство быстрого старта
├── 📄 DEPLOYMENT.md                    # Руководство по развертыванию в продакшн
├── 📄 CHANGELOG.md                     # История изменений
├── 📄 LICENSE                          # MIT лицензия
├── 📄 .gitignore                       # Git ignore правила
├── 📄 .env.example                     # Пример переменных окружения
├── 📄 docker-compose.yml               # Docker Compose конфигурация
│
├── 📜 start-api.bat                    # Скрипт запуска API (Windows)
├── 📜 start-api.sh                     # Скрипт запуска API (Linux/Mac)
├── 📜 test-api.bat                     # Скрипт тестирования API (Windows)
│
├── 📁 python-api/                      # Python FastAPI Backend
│   ├── 📄 README.md                    # Документация Python API
│   ├── 📄 requirements.txt             # Python зависимости
│   ├── 📄 Dockerfile                   # Docker конфигурация
│   ├── 📄 .env.example                 # Пример переменных окружения
│   ├── 📄 .gitignore                   # Git ignore правила
│   │
│   └── 📁 app/                         # Исходный код приложения
│       ├── 📄 __init__.py              # Инициализация пакета
│       └── 📄 main.py                  # Основное приложение FastAPI
│                                       # - FastAPI endpoints
│                                       # - OpenAI integration
│                                       # - Streaming support
│                                       # - Validation & error handling
│
└── 📁 yii2-module/                     # Yii2 PHP Frontend Module
    ├── 📄 README.md                    # Документация Yii2 модуля
    ├── 📄 config.example.php           # Пример конфигурации
    │
    ├── 📄 Module.php                   # Класс модуля Yii2
    │                                   # - Конфигурация модуля
    │                                   # - pythonApiUrl настройка
    │                                   # - timeout настройка
    │
    ├── 📁 controllers/                 # Контроллеры
    │   └── 📄 DefaultController.php    # Главный контроллер
    │                                   # - actionIndex() - форма
    │                                   # - actionGenerate() - генерация
    │                                   # - streamFromPythonApi() - проксирование
    │                                   # - convertMarkdownToHtml() - парсинг
    │
    ├── 📁 models/                      # Модели
    │   └── 📄 StoryForm.php            # Модель формы
    │                                   # - Validation rules
    │                                   # - Available characters
    │                                   # - Language options
    │                                   # - toApiFormat() метод
    │
    └── 📁 views/                       # Представления
        └── 📁 default/
            ├── 📄 index.php            # Форма создания сказки
            │                           # - Age input
            │                           # - Language selector
            │                           # - Character checkboxes
            │                           # - Dynamic JS for language switch
            │                           # - Beautiful CSS styling
            │
            ├── 📄 generate-header.php  # Заголовок страницы результата
            │                           # - Story metadata display
            │                           # - Loading animation
            │                           # - Gradient background
            │                           # - Responsive design
            │
            └── 📄 generate-footer.php  # Футер страницы результата
                                        # - Back button
                                        # - Auto-scroll script
                                        # - Smooth animations
```

## 📊 Компоненты проекта

### 🐍 Python API Backend

**Технологии:**
- FastAPI 0.115.0
- Uvicorn (ASGI server)
- OpenAI API 1.54.3
- Pydantic 2.9.2 (validation)

**Основные файлы:**
- `app/main.py` - 175+ строк кода
  - FastAPI application setup
  - Pydantic models для валидации
  - OpenAI streaming integration
  - Error handling
  - Health check endpoint
  - Logging configuration

**Endpoints:**
- `GET /` - API info
- `GET /health` - Health check
- `POST /generate_story` - Story generation with streaming

**Возможности:**
- ✅ Streaming response
- ✅ Input validation
- ✅ Error handling
- ✅ Environment configuration
- ✅ Logging
- ✅ Docker support

### 🌐 Yii2 Frontend Module

**Технологии:**
- Yii 2.0 Framework
- PHP 7.4+
- cURL (для HTTP requests)
- HTML5 + CSS3 + JavaScript

**Основные файлы:**
- `Module.php` - конфигурация модуля
- `controllers/DefaultController.php` - 150+ строк логики
- `models/StoryForm.php` - валидация и бизнес-логика
- `views/default/index.php` - форма (200+ строк с CSS/JS)
- `views/default/generate-header.php` - результат (150+ строк)
- `views/default/generate-footer.php` - завершение

**Возможности:**
- ✅ Beautiful form interface
- ✅ Real-time validation
- ✅ Dynamic character selection
- ✅ Streaming response proxy
- ✅ Markdown to HTML conversion
- ✅ Responsive design
- ✅ Smooth animations

## 📈 Статистика проекта

### Общая статистика кода

```
Python API:
- Файлов: 3
- Строк кода: ~200+
- Комментариев: ~50+

Yii2 Module:
- Файлов: 6
- Строк кода: ~800+
- Комментариев: ~100+

Документация:
- Файлов: 7
- Строк: ~2000+

Всего:
- Файлов: 20+
- Строк: ~3000+
```

### Размеры файлов

```
Python API:          ~15 KB
Yii2 Module:         ~40 KB
Documentation:       ~150 KB
Configuration:       ~10 KB
Scripts:             ~5 KB
Total:              ~220 KB
```

## 🎯 Ключевые функции

### 1. Story Generation Pipeline

```
User Input (Form)
    ↓
Yii2 Validation
    ↓
HTTP POST to Python API
    ↓
Python API Validation
    ↓
OpenAI API Call (Streaming)
    ↓
Stream Response to Client
    ↓
Markdown to HTML Conversion
    ↓
Display to User (Real-time)
```

### 2. Data Flow

```json
{
  "age": 7,
  "language": "ru",
  "characters": ["Колобок", "Лиса"]
}
```

↓ Python API processes ↓

```markdown
# Сказка для 7-летнего ребёнка
**Язык:** русский
**Персонажи:** Колобок, Лиса

Жил-был Колобок...
```

↓ Yii2 converts ↓

```html
<h1>Сказка для 7-летнего ребёнка</h1>
<p><strong>Язык:</strong> русский</p>
<p><strong>Персонажи:</strong> Колобок, Лиса</p>
<p>Жил-был Колобок...</p>
```

## 🔧 Конфигурация

### Environment Variables

```env
# Python API
OPENAI_API_KEY=sk-...

# Yii2 Module (config/web.php)
'pythonApiUrl' => 'http://localhost:8000'
'timeout' => 60
```

### Customization Points

1. **Characters** - `yii2-module/models/StoryForm.php`
2. **OpenAI Model** - `python-api/app/main.py`
3. **Styles** - `yii2-module/views/default/*.php`
4. **Validation** - Both model files
5. **Timeouts** - Module configuration

## 🚀 Deployment Options

### Option 1: Docker (Recommended)
```bash
docker-compose up -d
```

### Option 2: Manual
```bash
# Python API
./start-api.sh

# Yii2 Module
# Copy to Yii2 app + configure
```

### Option 3: Production
See `DEPLOYMENT.md` for full guide:
- Nginx configuration
- SSL setup
- Supervisor for process management
- Monitoring
- Backups

## 📚 Documentation Files

1. **README.md** - Main documentation
   - Project overview
   - Features
   - Quick start
   - Architecture
   - Examples

2. **QUICKSTART.md** - Fast deployment
   - 5-minute setup
   - Docker & manual options
   - Testing commands
   - Troubleshooting

3. **DEPLOYMENT.md** - Production guide
   - Server setup
   - Security
   - Monitoring
   - Backups
   - Performance optimization

4. **python-api/README.md** - API docs
   - Installation
   - Configuration
   - API endpoints
   - Usage examples
   - Error handling

5. **yii2-module/README.md** - Module docs
   - Integration guide
   - Configuration
   - Usage
   - Customization
   - Troubleshooting

6. **CHANGELOG.md** - Version history
   - Release notes
   - Features
   - Known issues

## 🎨 UI/UX Features

### Form Page
- Gradient background
- Animated checkboxes
- Dynamic language switching
- Responsive layout
- Input validation feedback

### Result Page
- Real-time text streaming
- Loading animation
- Auto-scroll
- Smooth transitions
- Beautiful typography
- Back button

## 🔒 Security Features

- ✅ Input validation on all levels
- ✅ Environment variable for API key
- ✅ CORS configuration ready
- ✅ Rate limiting support
- ✅ Error message sanitization
- ✅ HTTPS ready

## 🎯 Testing

### API Testing
```bash
# Health check
curl http://localhost:8000/health

# Story generation
curl -X POST http://localhost:8000/generate_story \
  -H "Content-Type: application/json" \
  -d '{"age": 7, "language": "ru", "characters": ["Колобок"]}'
```

### Module Testing
1. Open form in browser
2. Fill in fields
3. Submit
4. Check streaming response

## 📦 Dependencies

### Python
- fastapi==0.115.0
- uvicorn[standard]==0.32.0
- pydantic==2.9.2
- openai==1.54.3
- python-dotenv==1.0.1

### PHP
- yiisoft/yii2 >= 2.0
- PHP >= 7.4
- ext-curl
- ext-json
- ext-mbstring

## 🌟 Highlights

✨ **Complete Solution** - Both backend and frontend
🚀 **Production Ready** - Full deployment guide
📚 **Well Documented** - Multiple documentation files
🎨 **Beautiful UI** - Modern, responsive design
⚡ **Real-time Streaming** - Live story generation
🔒 **Secure** - Best practices implemented
🐳 **Docker Support** - Easy deployment
🌍 **Multi-language** - Russian & Kazakh support
✅ **Validated** - Input validation everywhere
🛠️ **Configurable** - Easy customization

## 🎓 Learning Resources

This project demonstrates:
- REST API design
- Streaming HTTP responses
- FastAPI framework
- Yii2 framework
- OpenAI API integration
- Docker containerization
- Nginx configuration
- Production deployment
- Security best practices
- Error handling
- Input validation
- Markdown parsing
- Real-time data streaming
- Responsive UI design

## 📞 Support

For issues or questions:
1. Check documentation files
2. Review logs
3. Test API endpoints
4. Check configuration
5. Review TROUBLESHOOTING sections

---

**Project Complete! Ready for deployment! 🎉**
