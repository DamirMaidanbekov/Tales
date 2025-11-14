# 🏗️ System Architecture

Visual representation of the Tales Story Generator system architecture.

## 📊 High-Level Architecture

```
┌─────────────────────────────────────────────────────────────────────┐
│                          User's Browser                              │
│                     (Chrome, Firefox, Safari, etc.)                  │
└───────────────────────────────┬─────────────────────────────────────┘
                                │
                                │ HTTPS
                                ▼
┌─────────────────────────────────────────────────────────────────────┐
│                         Nginx Web Server                             │
│                                                                       │
│  ┌──────────────────────┐         ┌──────────────────────┐          │
│  │   yourdomain.com     │         │   api.yourdomain.com │          │
│  │   (Yii2 Frontend)    │         │   (Python API Proxy) │          │
│  └──────────────────────┘         └──────────────────────┘          │
└────────────┬──────────────────────────────────┬───────────────────────
             │                                  │
             │ PHP-FPM                          │ HTTP Proxy
             ▼                                  ▼
┌───────────────────────────┐      ┌────────────────────────────┐
│   Yii2 Application        │      │   Gunicorn/Uvicorn         │
│   (PHP 7.4+)              │      │   (Python ASGI Server)     │
│                           │      │                            │
│  ┌──────────────────┐     │      │  ┌───────────────────┐    │
│  │  Story Module    │     │      │  │   FastAPI App     │    │
│  │  - Form          │     │      │  │   - Endpoints     │    │
│  │  - Validation    │─────┼──────┼─>│   - Validation    │    │
│  │  - Streaming     │<────┼──────┼──│   - Streaming     │    │
│  └──────────────────┘     │      │  └─────────┬─────────┘    │
│                           │      │            │               │
└───────────────────────────┘      └────────────┼───────────────┘
                                                 │
                                                 │ HTTPS API Call
                                                 ▼
                                    ┌────────────────────────┐
                                    │     OpenAI API         │
                                    │                        │
                                    │  - GPT-4o-mini model  │
                                    │  - Streaming response │
                                    │  - Story generation   │
                                    └────────────────────────┘
```

## 🔄 Request Flow Diagram

### Story Generation Flow

```
┌──────────┐
│  Start   │
└────┬─────┘
     │
     ▼
┌─────────────────────────────────────┐
│ 1. User fills form                  │
│    - Age: 7                          │
│    - Language: Russian               │
│    - Characters: Колобок, Лиса      │
└────┬────────────────────────────────┘
     │
     ▼
┌─────────────────────────────────────┐
│ 2. Yii2 Form Validation             │
│    - Check age (1-18)                │
│    - Check language (ru/kk)          │
│    - Check characters (min 1)        │
└────┬────────────────────────────────┘
     │
     ├─── Invalid ──> Display Error
     │
     ▼ Valid
┌─────────────────────────────────────┐
│ 3. Prepare API Request              │
│    POST /generate_story              │
│    {                                 │
│      "age": 7,                       │
│      "language": "ru",               │
│      "characters": ["Колобок", ...]  │
│    }                                 │
└────┬────────────────────────────────┘
     │
     ▼
┌─────────────────────────────────────┐
│ 4. Python API Validation            │
│    - Pydantic model validation       │
│    - Check OpenAI API key            │
└────┬────────────────────────────────┘
     │
     ├─── Invalid ──> Return 422 Error
     │
     ▼ Valid
┌─────────────────────────────────────┐
│ 5. Generate Prompt                  │
│    "Напиши сказку на русском языке   │
│     для ребёнка 7 лет..."           │
└────┬────────────────────────────────┘
     │
     ▼
┌─────────────────────────────────────┐
│ 6. Call OpenAI API                  │
│    - Model: gpt-4o-mini              │
│    - Stream: True                    │
│    - Temperature: 0.8                │
└────┬────────────────────────────────┘
     │
     ▼
┌─────────────────────────────────────┐
│ 7. Stream Response                  │
│    ┌──────────────────────┐         │
│    │ OpenAI API           │         │
│    │   ↓ chunk 1          │         │
│    │   ↓ chunk 2          │         │
│    │   ↓ chunk 3          │         │
│    │   ↓ ...              │         │
│    └──────────────────────┘         │
└────┬────────────────────────────────┘
     │
     ▼
┌─────────────────────────────────────┐
│ 8. Python API Processes             │
│    - Add header metadata             │
│    - Stream chunks                   │
│    - Add footer with timestamp       │
└────┬────────────────────────────────┘
     │
     ▼
┌─────────────────────────────────────┐
│ 9. Yii2 Receives Stream             │
│    - cURL WRITEFUNCTION              │
│    - Convert Markdown to HTML        │
│    - Output to browser immediately   │
└────┬────────────────────────────────┘
     │
     ▼
┌─────────────────────────────────────┐
│ 10. Browser Displays                │
│     - Real-time text appears         │
│     - Auto-scroll                    │
│     - Beautiful formatting           │
└────┬────────────────────────────────┘
     │
     ▼
┌──────────┐
│   End    │
└──────────┘
```

## 🔧 Component Interaction

### Data Models

```
Yii2 StoryForm Model:
┌────────────────────────┐
│ age: int               │
│ language: string       │
│ characters: array      │
├────────────────────────┤
│ validate()             │
│ toApiFormat()          │
└────────────────────────┘
         │
         │ JSON
         ▼
Python Pydantic Model:
┌────────────────────────┐
│ age: int (gt=0)        │
│ language: str (ru/kk)  │
│ characters: List[str]  │
├────────────────────────┤
│ validate_language()    │
│ validate_characters()  │
└────────────────────────┘
```

### Streaming Pipeline

```
OpenAI Stream          Python API           Yii2 Module          Browser
─────────────          ──────────           ───────────          ───────
     │                      │                     │                  │
     │  chunk: "Жил"        │                     │                  │
     ├─────────────────────>│                     │                  │
     │                      │  "Жил"              │                  │
     │                      ├────────────────────>│                  │
     │                      │                     │  <p>Жил</p>      │
     │                      │                     ├─────────────────>│
     │                      │                     │                  │
     │  chunk: "-был"       │                     │                  │
     ├─────────────────────>│                     │                  │
     │                      │  "-был"             │                  │
     │                      ├────────────────────>│                  │
     │                      │                     │  <p>-был</p>     │
     │                      │                     ├─────────────────>│
     │                      │                     │                  │
     │  chunk: "..."        │                     │                  │
     ├─────────────────────>│                     │                  │
     │                      │  "..."              │                  │
     │                      ├────────────────────>│                  │
     │                      │                     │  <p>...</p>      │
     │                      │                     ├─────────────────>│
```

## 📦 Technology Stack

```
┌────────────────────────────────────────────────────────────┐
│                    Frontend Layer                          │
├────────────────────────────────────────────────────────────┤
│  HTML5  │  CSS3  │  JavaScript  │  Bootstrap (optional)    │
└────────────────────────────────────────────────────────────┘
                              │
                              ▼
┌────────────────────────────────────────────────────────────┐
│                  Application Layer                         │
├────────────────────────────────────────────────────────────┤
│                      PHP Layer                             │
│  ┌──────────────────────────────────────────────┐          │
│  │  Yii 2 Framework                             │          │
│  │  - MVC Architecture                          │          │
│  │  - ActiveRecord                              │          │
│  │  - Form Validation                           │          │
│  │  - HTTP Client (cURL)                        │          │
│  └──────────────────────────────────────────────┘          │
└────────────────────────────────────────────────────────────┘
                              │
                              ▼ HTTP/REST
┌────────────────────────────────────────────────────────────┐
│                    API Layer                               │
├────────────────────────────────────────────────────────────┤
│                   Python Layer                             │
│  ┌──────────────────────────────────────────────┐          │
│  │  FastAPI Framework                           │          │
│  │  - ASGI Server (Uvicorn)                     │          │
│  │  - Pydantic Validation                       │          │
│  │  - Async/Await Support                       │          │
│  │  - Streaming Responses                       │          │
│  └──────────────────────────────────────────────┘          │
└────────────────────────────────────────────────────────────┘
                              │
                              ▼ HTTPS API
┌────────────────────────────────────────────────────────────┐
│                 External Services                          │
├────────────────────────────────────────────────────────────┤
│  OpenAI API                                                │
│  - GPT-4o-mini Model                                       │
│  - Streaming Completion                                    │
│  - Token-based Authentication                              │
└────────────────────────────────────────────────────────────┘
```

## 🗂️ File Structure Visualization

```
Tales Project
│
├─── 📋 Documentation Layer
│    ├── README.md (Main docs)
│    ├── QUICKSTART.md (Quick setup)
│    ├── DEPLOYMENT.md (Production guide)
│    └── CHANGELOG.md (Version history)
│
├─── 🐍 Python Backend Layer
│    └── python-api/
│         ├── app/
│         │   ├── __init__.py
│         │   └── main.py
│         │        ├── FastAPI app
│         │        ├── Pydantic models
│         │        ├── OpenAI integration
│         │        └── Streaming logic
│         └── requirements.txt
│
├─── 🌐 PHP Frontend Layer
│    └── yii2-module/
│         ├── Module.php (Configuration)
│         ├── controllers/
│         │   └── DefaultController.php
│         │        ├── Form handling
│         │        ├── API proxy
│         │        └── Streaming
│         ├── models/
│         │   └── StoryForm.php
│         │        ├── Validation
│         │        ├── Characters
│         │        └── Data formatting
│         └── views/
│             └── default/
│                  ├── index.php (Form)
│                  ├── generate-header.php
│                  └── generate-footer.php
│
└─── 🔧 Configuration Layer
     ├── docker-compose.yml
     ├── .env.example
     ├── start-api.bat/sh
     └── test-api.bat
```

## 🔐 Security Architecture

```
┌────────────────────────────────────────────────────────┐
│                 Security Layers                        │
├────────────────────────────────────────────────────────┤
│                                                        │
│  Layer 1: Network Security                            │
│  ┌──────────────────────────────────────────┐         │
│  │ - Firewall (UFW/FirewallD)               │         │
│  │ - HTTPS/SSL (Let's Encrypt)              │         │
│  │ - Rate Limiting (Nginx)                  │         │
│  └──────────────────────────────────────────┘         │
│                      │                                 │
│                      ▼                                 │
│  Layer 2: Application Security                        │
│  ┌──────────────────────────────────────────┐         │
│  │ - Input Validation (Pydantic + Yii2)     │         │
│  │ - CSRF Protection (Yii2)                 │         │
│  │ - XSS Prevention                         │         │
│  └──────────────────────────────────────────┘         │
│                      │                                 │
│                      ▼                                 │
│  Layer 3: Data Security                               │
│  ┌──────────────────────────────────────────┐         │
│  │ - Environment Variables (.env)            │         │
│  │ - Secure File Permissions (600)          │         │
│  │ - API Key Protection                     │         │
│  └──────────────────────────────────────────┘         │
│                                                        │
└────────────────────────────────────────────────────────┘
```

## 📊 Deployment Topology

### Development Environment

```
┌─────────────────────────────────────┐
│      Developer's Machine            │
│                                     │
│  ┌────────────┐  ┌────────────┐    │
│  │ Python API │  │ Yii2 App   │    │
│  │ :8000      │  │ :80        │    │
│  └────────────┘  └────────────┘    │
│                                     │
└─────────────────────────────────────┘
```

### Production Environment

```
                    Internet
                       │
                       ▼
              ┌────────────────┐
              │  Load Balancer │
              │   (Optional)   │
              └────────┬───────┘
                       │
         ┌─────────────┴─────────────┐
         ▼                           ▼
┌─────────────────┐        ┌─────────────────┐
│  Web Server 1   │        │  Web Server 2   │
│                 │        │                 │
│  ┌───────────┐  │        │  ┌───────────┐  │
│  │   Nginx   │  │        │  │   Nginx   │  │
│  └─────┬─────┘  │        │  └─────┬─────┘  │
│        │        │        │        │        │
│  ┌─────▼─────┐  │        │  ┌─────▼─────┐  │
│  │ PHP-FPM   │  │        │  │ PHP-FPM   │  │
│  │ (Yii2)    │  │        │  │ (Yii2)    │  │
│  └─────┬─────┘  │        │  └─────┬─────┘  │
│        │        │        │        │        │
│  ┌─────▼─────┐  │        │  ┌─────▼─────┐  │
│  │ Gunicorn  │  │        │  │ Gunicorn  │  │
│  │ (FastAPI) │  │        │  │ (FastAPI) │  │
│  └───────────┘  │        │  └───────────┘  │
└─────────────────┘        └─────────────────┘
         │                           │
         └────────────┬──────────────┘
                      ▼
              ┌──────────────┐
              │  OpenAI API  │
              └──────────────┘
```

## 🎯 Performance Optimization

```
Request Path with Optimizations:

User Request
    │
    ▼
┌─────────────────┐
│ Nginx           │
│ - Gzip          │ ← Compression
│ - Static cache  │ ← Cache static files
└────────┬────────┘
         │
         ▼
┌─────────────────┐
│ PHP-FPM         │
│ - OPcache       │ ← PHP bytecode cache
│ - Memory limit  │ ← Resource management
└────────┬────────┘
         │
         ▼
┌─────────────────┐
│ Yii2 Cache      │
│ - Redis/Memcached│ ← Result caching (optional)
└────────┬────────┘
         │
         ▼
┌─────────────────┐
│ Python API      │
│ - Async/Await   │ ← Non-blocking I/O
│ - Connection pool│ ← Reuse connections
└────────┬────────┘
         │
         ▼
┌─────────────────┐
│ OpenAI API      │
│ - Streaming     │ ← Immediate response
└─────────────────┘
```

## 🔄 Error Handling Flow

```
┌─────────────────────────────────────┐
│         Error Source                │
└───────┬─────────────────────────────┘
        │
        ├──> Invalid Input
        │    └──> Yii2 Validation
        │         └──> Display Form Error
        │
        ├──> Python API Error
        │    └──> Return 422/500
        │         └──> Yii2 Catch
        │              └──> Flash Message
        │
        ├──> OpenAI API Error
        │    └──> Python Exception
        │         └──> Return 500
        │              └──> Yii2 Catch
        │                   └──> User Message
        │
        └──> Network Error
             └──> Timeout/Connection
                  └──> Yii2 Exception
                       └──> Redirect + Flash
```

## 📈 Monitoring Points

```
┌────────────────────────────────────────────┐
│            Monitoring Stack                │
├────────────────────────────────────────────┤
│                                            │
│  Application Logs:                         │
│  ├── Python API: /var/log/storyapi/       │
│  ├── Nginx: /var/log/nginx/               │
│  └── PHP-FPM: /var/log/php-fpm.log        │
│                                            │
│  Metrics (Optional):                       │
│  ├── Prometheus (metrics collection)       │
│  ├── Grafana (visualization)              │
│  └── AlertManager (alerts)                │
│                                            │
│  Health Checks:                            │
│  ├── /health endpoint (Python API)        │
│  ├── Supervisor status                     │
│  └── Nginx status                          │
│                                            │
└────────────────────────────────────────────┘
```

---

This architecture is designed for:
- ✅ **Scalability** - Can handle increased load
- ✅ **Reliability** - Multiple error handling layers
- ✅ **Maintainability** - Clean separation of concerns
- ✅ **Security** - Multiple security layers
- ✅ **Performance** - Optimized at each layer
- ✅ **Monitoring** - Comprehensive logging and metrics

**Ready for production deployment! 🚀**
