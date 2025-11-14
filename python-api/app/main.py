from fastapi import FastAPI, HTTPException
from fastapi.responses import StreamingResponse
from pydantic import BaseModel, Field, field_validator
from typing import List
import os
from openai import OpenAI
from datetime import datetime
import logging
from dotenv import load_dotenv

# Загрузка переменных окружения из .env файла
load_dotenv()

# Настройка логирования
logging.basicConfig(level=logging.INFO)
logger = logging.getLogger(__name__)

app = FastAPI(title="API генератора сказок", version="1.0.0")

# Инициализация клиента OpenAI с настраиваемым API
# Можно использовать официальный OpenAI API или бесплатные альтернативы
client = OpenAI(
    api_key=os.getenv("OPENAI_API_KEY", "anything"),
    base_url=os.getenv("OPENAI_BASE_URL", "https://api.openai.com/v1")  # По умолчанию официальный OpenAI
)


class StoryRequest(BaseModel):
    age: int = Field(..., gt=0, description="Возраст ребенка, должен быть больше 0")
    language: str = Field(..., description="Код языка: 'ru' или 'kk'")
    characters: List[str] = Field(..., min_length=1, description="Список персонажей, минимум один")

    @field_validator('language')
    @classmethod
    def validate_language(cls, v: str) -> str:
        if v not in ['ru', 'kk']:
            raise ValueError('Язык должен быть "ru" или "kk"')
        return v

    @field_validator('characters')
    @classmethod
    def validate_characters(cls, v: List[str]) -> List[str]:
        if not v:
            raise ValueError('Требуется хотя бы один персонаж')
        # Удаление пустых строк
        v = [char.strip() for char in v if char.strip()]
        if not v:
            raise ValueError('Требуется хотя бы один непустой персонаж')
        return v


def create_prompt(age: int, language: str, characters: List[str]) -> str:
    """Создание промпта для OpenAI на основе параметров запроса."""
    language_names = {
        'ru': 'русском',
        'kk': 'казахском'
    }
    
    characters_str = ", ".join(characters)
    
    prompt = (
        f"Напиши интересную и увлекательную сказку на {language_names[language]} языке "
        f"для ребёнка возраста {age} лет, с персонажами: {characters_str}. "
        f"Сказка должна быть поучительной и подходящей для данного возраста. "
        f"Отформатируй ответ в Markdown с заголовком, списком персонажей и самим текстом сказки."
    )
    
    return prompt


async def generate_story_stream(request: StoryRequest):
    """Генерация сказки с использованием OpenAI API с потоковой передачей."""
    try:
        prompt = create_prompt(request.age, request.language, request.characters)
        logger.info(f"Генерация сказки для возраста={request.age}, язык={request.language}, персонажи={request.characters}")
        
        # Заголовок с метаданными
        language_names = {'ru': 'русский', 'kk': 'казахский'}
        characters_str = ", ".join(request.characters)
        timestamp = datetime.utcnow().strftime("%Y-%m-%dT%H:%M:%SZ")
        
        header = f"""# Сказка для {request.age}-летнего ребёнка

**Язык:** {language_names[request.language]}  
**Персонажи:** {characters_str}

---

"""
        yield header
        
        # Вызов OpenAI API с потоковой передачей
        stream = client.chat.completions.create(
            model=os.getenv("OPENAI_MODEL", "gpt-3.5-turbo"),  # Модель можно настроить в .env
            messages=[
                {
                    "role": "system",
                    "content": "Ты опытный сказочник, который пишет интересные и поучительные сказки для детей разного возраста."
                },
                {
                    "role": "user",
                    "content": prompt
                }
            ],
            stream=True,
            temperature=0.8,
            max_tokens=4000  # Увеличено для полных сказок
        )
        
        # Потоковая передача ответа
        for chunk in stream:
            if chunk.choices[0].delta.content:
                yield chunk.choices[0].delta.content
        
        # Подвал с временной меткой
        footer = f"\n\n---\n_Сказка сгенерирована: {timestamp}_\n"
        yield footer
        
    except Exception as e:
        logger.error(f"Ошибка при генерации сказки: {str(e)}")
        error_message = f"\n\n---\n**Ошибка:** {str(e)}\n"
        yield error_message


@app.get("/")
async def root():
    """Корневая точка входа с информацией об API."""
    return {
        "name": "API генератора сказок",
        "version": "1.0.0",
        "endpoints": {
            "generate_story": "/generate_story"
        }
    }


@app.post("/generate_story")
async def generate_story(request: StoryRequest):
    """
    Генерация сказки на основе предоставленных параметров.
    
    - **age**: Возраст ребенка (должен быть больше 0)
    - **language**: Код языка ('ru' для русского, 'kk' для казахского)
    - **characters**: Список имен персонажей (минимум один)
    
    Возвращает потоковый ответ в формате Markdown.
    """
    try:
        # Используем бесплатный reverse proxy, поэтому проверка API ключа не требуется
        # API ключ может быть любым (например, "anything")
        
        return StreamingResponse(
            generate_story_stream(request),
            media_type="text/markdown",
            headers={
                "Cache-Control": "no-cache",
                "X-Accel-Buffering": "no"
            }
        )
    
    except ValueError as e:
        raise HTTPException(status_code=422, detail=str(e))
    except Exception as e:
        logger.error(f"Неожиданная ошибка: {str(e)}")
        raise HTTPException(status_code=500, detail="Внутренняя ошибка сервера при генерации сказки")


@app.get("/health")
async def health_check():
    """Проверка работоспособности сервиса."""
    return {
        "status": "работает",
        "api_type": "free_reverse_proxy",
        "base_url": "https://api.pawan.krd/v1",
        "model": "PAI-001-RP"
    }


if __name__ == "__main__":
    import uvicorn
    uvicorn.run(app, host="0.0.0.0", port=8000)
