# 🧪 Testing Guide

Comprehensive testing guide for Tales Story Generator project.

## 📋 Table of Contents

1. [Testing Python API](#testing-python-api)
2. [Testing Yii2 Module](#testing-yii2-module)
3. [Integration Testing](#integration-testing)
4. [Performance Testing](#performance-testing)
5. [Security Testing](#security-testing)
6. [Automated Testing](#automated-testing)

## 🐍 Testing Python API

### Prerequisites

```bash
cd python-api
source venv/bin/activate  # Linux/Mac
venv\Scripts\activate     # Windows
```

### 1. Health Check Test

```bash
# Basic health check
curl http://localhost:8000/health

# Expected response:
# {
#   "status": "healthy",
#   "openai_api_key_configured": true
# }
```

### 2. Root Endpoint Test

```bash
curl http://localhost:8000/

# Expected response:
# {
#   "name": "Story Generator API",
#   "version": "1.0.0",
#   "endpoints": {
#     "generate_story": "/generate_story"
#   }
# }
```

### 3. Story Generation Tests

#### Test 1: Valid Russian Story

```bash
curl -X POST http://localhost:8000/generate_story \
  -H "Content-Type: application/json" \
  -d '{
    "age": 7,
    "language": "ru",
    "characters": ["Колобок", "Лиса"]
  }'
```

**Expected:** Streaming Markdown response with Russian story

#### Test 2: Valid Kazakh Story

```bash
curl -X POST http://localhost:8000/generate_story \
  -H "Content-Type: application/json" \
  -d '{
    "age": 6,
    "language": "kk",
    "characters": ["Алдар Көсе", "Әйел Арстан"]
  }'
```

**Expected:** Streaming Markdown response with Kazakh story

#### Test 3: Multiple Characters

```bash
curl -X POST http://localhost:8000/generate_story \
  -H "Content-Type: application/json" \
  -d '{
    "age": 8,
    "language": "ru",
    "characters": ["Заяц", "Волк", "Медведь", "Лиса"]
  }'
```

**Expected:** Story with all characters

### 4. Validation Tests

#### Test 4: Invalid Age (0)

```bash
curl -X POST http://localhost:8000/generate_story \
  -H "Content-Type: application/json" \
  -d '{
    "age": 0,
    "language": "ru",
    "characters": ["Колобок"]
  }'
```

**Expected:** HTTP 422 with validation error

#### Test 5: Invalid Age (Negative)

```bash
curl -X POST http://localhost:8000/generate_story \
  -H "Content-Type: application/json" \
  -d '{
    "age": -5,
    "language": "ru",
    "characters": ["Колобок"]
  }'
```

**Expected:** HTTP 422 with validation error

#### Test 6: Invalid Language

```bash
curl -X POST http://localhost:8000/generate_story \
  -H "Content-Type: application/json" \
  -d '{
    "age": 7,
    "language": "en",
    "characters": ["Character"]
  }'
```

**Expected:** HTTP 422, message: 'Language must be either "ru" or "kk"'

#### Test 7: Empty Characters

```bash
curl -X POST http://localhost:8000/generate_story \
  -H "Content-Type: application/json" \
  -d '{
    "age": 7,
    "language": "ru",
    "characters": []
  }'
```

**Expected:** HTTP 422 with validation error

#### Test 8: Missing Required Fields

```bash
curl -X POST http://localhost:8000/generate_story \
  -H "Content-Type: application/json" \
  -d '{
    "age": 7
  }'
```

**Expected:** HTTP 422 with validation error

### 5. Edge Cases

#### Test 9: Very Young Age

```bash
curl -X POST http://localhost:8000/generate_story \
  -H "Content-Type: application/json" \
  -d '{
    "age": 1,
    "language": "ru",
    "characters": ["Мишка"]
  }'
```

**Expected:** Simple story appropriate for 1-year-old

#### Test 10: Maximum Age

```bash
curl -X POST http://localhost:8000/generate_story \
  -H "Content-Type: application/json" \
  -d '{
    "age": 18,
    "language": "ru",
    "characters": ["Герой"]
  }'
```

**Expected:** More complex story for teenager

#### Test 11: Single Character

```bash
curl -X POST http://localhost:8000/generate_story \
  -H "Content-Type: application/json" \
  -d '{
    "age": 5,
    "language": "ru",
    "characters": ["Колобок"]
  }'
```

**Expected:** Story with single character

### 6. Python Script Tests

Save as `test_api.py`:

```python
import requests
import json

API_URL = "http://localhost:8000"

def test_health():
    """Test health endpoint"""
    response = requests.get(f"{API_URL}/health")
    assert response.status_code == 200
    data = response.json()
    assert data["status"] in ["healthy", "degraded"]
    print("✓ Health check passed")

def test_valid_story():
    """Test valid story generation"""
    response = requests.post(
        f"{API_URL}/generate_story",
        json={
            "age": 7,
            "language": "ru",
            "characters": ["Колобок", "Лиса"]
        },
        stream=True
    )
    assert response.status_code == 200
    assert response.headers['content-type'] == 'text/markdown; charset=utf-8'
    
    # Collect response
    content = ""
    for chunk in response.iter_content(chunk_size=None, decode_unicode=True):
        if chunk:
            content += chunk
    
    assert len(content) > 100  # Story should be substantial
    print("✓ Valid story generation passed")

def test_invalid_age():
    """Test invalid age validation"""
    response = requests.post(
        f"{API_URL}/generate_story",
        json={
            "age": 0,
            "language": "ru",
            "characters": ["Колобок"]
        }
    )
    assert response.status_code == 422
    print("✓ Invalid age validation passed")

def test_invalid_language():
    """Test invalid language validation"""
    response = requests.post(
        f"{API_URL}/generate_story",
        json={
            "age": 7,
            "language": "en",
            "characters": ["Character"]
        }
    )
    assert response.status_code == 422
    print("✓ Invalid language validation passed")

def test_empty_characters():
    """Test empty characters validation"""
    response = requests.post(
        f"{API_URL}/generate_story",
        json={
            "age": 7,
            "language": "ru",
            "characters": []
        }
    )
    assert response.status_code == 422
    print("✓ Empty characters validation passed")

if __name__ == "__main__":
    print("Running Python API tests...\n")
    
    try:
        test_health()
        test_valid_story()
        test_invalid_age()
        test_invalid_language()
        test_empty_characters()
        
        print("\n✅ All tests passed!")
    except AssertionError as e:
        print(f"\n❌ Test failed: {e}")
    except Exception as e:
        print(f"\n❌ Error: {e}")
```

Run tests:
```bash
python test_api.py
```

## 🌐 Testing Yii2 Module

### Prerequisites

1. Yii2 application running
2. Python API running at configured URL
3. Module installed and configured

### 1. Manual Browser Tests

#### Test 1: Form Display

1. Navigate to: `http://your-app/index.php?r=story`
2. Check:
   - ✓ Form displays correctly
   - ✓ Age input present
   - ✓ Language dropdown present
   - ✓ Character checkboxes present
   - ✓ Submit button present

#### Test 2: Form Validation

1. Click "Создать сказку" without filling form
2. Check:
   - ✓ Validation errors displayed
   - ✓ Required fields highlighted

#### Test 3: Language Switch

1. Select "Русский" language
2. Check: Russian characters displayed
3. Select "Казахский" language
4. Check: 
   - ✓ Kazakh characters displayed
   - ✓ Russian characters hidden
   - ✓ Previous selections cleared

#### Test 4: Story Generation

1. Fill form:
   - Age: 7
   - Language: Русский
   - Characters: Select 2-3
2. Submit form
3. Check:
   - ✓ Redirects to generation page
   - ✓ Loading animation shows
   - ✓ Story appears gradually
   - ✓ Proper formatting
   - ✓ Back button works

### 2. Edge Case Tests

#### Test 5: Minimum Age

- Age: 1
- Language: Any
- Characters: 1
- Expected: ✓ Works, generates simple story

#### Test 6: Maximum Age

- Age: 18
- Language: Any
- Characters: Multiple
- Expected: ✓ Works, generates complex story

#### Test 7: Many Characters

- Age: 10
- Language: Русский
- Characters: Select all
- Expected: ✓ Works, story includes all characters

### 3. Error Handling Tests

#### Test 8: Python API Down

1. Stop Python API
2. Try to generate story
3. Expected:
   - ✓ Error message displayed
   - ✓ Redirects back to form
   - ✓ Flash message visible

#### Test 9: Invalid API URL

1. Configure wrong `pythonApiUrl`
2. Try to generate story
3. Expected:
   - ✓ Connection error caught
   - ✓ User-friendly error message

#### Test 10: Timeout

1. Set very short timeout
2. Generate story
3. Expected:
   - ✓ Timeout handled gracefully
   - ✓ Error message shown

## 🔗 Integration Testing

### Test 1: End-to-End Flow

```bash
# 1. Start Python API
cd python-api
./start-api.sh &

# 2. Wait for startup
sleep 5

# 3. Test API directly
curl http://localhost:8000/health

# 4. Test through Yii2 (manual browser test)
# Navigate to: http://your-app/story
# Fill and submit form
# Verify story generates
```

### Test 2: Streaming Verification

Create `test_streaming.py`:

```python
import requests
import time

def test_streaming():
    """Verify streaming works properly"""
    start_time = time.time()
    first_chunk_time = None
    
    response = requests.post(
        "http://localhost:8000/generate_story",
        json={
            "age": 7,
            "language": "ru",
            "characters": ["Колобок", "Лиса"]
        },
        stream=True
    )
    
    chunks_received = 0
    for chunk in response.iter_content(chunk_size=None, decode_unicode=True):
        if chunk:
            chunks_received += 1
            if first_chunk_time is None:
                first_chunk_time = time.time()
            print(f"Chunk {chunks_received}: {len(chunk)} bytes")
    
    end_time = time.time()
    
    # Verify streaming characteristics
    total_time = end_time - start_time
    time_to_first_chunk = first_chunk_time - start_time
    
    print(f"\nStreaming Stats:")
    print(f"Total time: {total_time:.2f}s")
    print(f"Time to first chunk: {time_to_first_chunk:.2f}s")
    print(f"Chunks received: {chunks_received}")
    
    # Assertions
    assert time_to_first_chunk < 5, "First chunk should arrive within 5 seconds"
    assert chunks_received > 1, "Should receive multiple chunks"
    print("\n✓ Streaming test passed")

if __name__ == "__main__":
    test_streaming()
```

### Test 3: Load Test (Basic)

```python
import concurrent.futures
import requests
import time

def generate_story(test_id):
    """Generate a single story"""
    try:
        start = time.time()
        response = requests.post(
            "http://localhost:8000/generate_story",
            json={
                "age": 7,
                "language": "ru",
                "characters": ["Колобок"]
            },
            timeout=60
        )
        elapsed = time.time() - start
        return {
            "test_id": test_id,
            "status": response.status_code,
            "time": elapsed,
            "success": response.status_code == 200
        }
    except Exception as e:
        return {
            "test_id": test_id,
            "status": "error",
            "time": 0,
            "success": False,
            "error": str(e)
        }

def load_test(num_requests=10, concurrent=3):
    """Run load test"""
    print(f"Running load test: {num_requests} requests, {concurrent} concurrent")
    
    with concurrent.futures.ThreadPoolExecutor(max_workers=concurrent) as executor:
        futures = [executor.submit(generate_story, i) for i in range(num_requests)]
        results = [f.result() for f in concurrent.futures.as_completed(futures)]
    
    # Analyze results
    successful = sum(1 for r in results if r["success"])
    failed = num_requests - successful
    avg_time = sum(r["time"] for r in results if r["success"]) / max(successful, 1)
    
    print(f"\nLoad Test Results:")
    print(f"Total requests: {num_requests}")
    print(f"Successful: {successful}")
    print(f"Failed: {failed}")
    print(f"Average time: {avg_time:.2f}s")
    
    return successful == num_requests

if __name__ == "__main__":
    success = load_test(num_requests=5, concurrent=2)
    print("\n✓ Load test passed" if success else "\n❌ Load test failed")
```

## ⚡ Performance Testing

### 1. Response Time Test

```bash
# Using Apache Bench
ab -n 10 -c 2 -p story_request.json -T application/json \
   http://localhost:8000/generate_story

# story_request.json content:
# {"age": 7, "language": "ru", "characters": ["Колобок"]}
```

### 2. Memory Usage Test

```bash
# Monitor Python API memory
ps aux | grep python

# Or with htop
htop -p $(pgrep -f "uvicorn")
```

### 3. Streaming Performance

```python
import requests
import time

def measure_streaming_performance():
    """Measure streaming performance metrics"""
    start = time.time()
    first_byte = None
    last_byte = None
    total_bytes = 0
    
    response = requests.post(
        "http://localhost:8000/generate_story",
        json={"age": 7, "language": "ru", "characters": ["Колобок"]},
        stream=True
    )
    
    for chunk in response.iter_content(chunk_size=None, decode_unicode=True):
        if chunk:
            if first_byte is None:
                first_byte = time.time()
            last_byte = time.time()
            total_bytes += len(chunk)
    
    print(f"Time to first byte: {first_byte - start:.2f}s")
    print(f"Total time: {last_byte - start:.2f}s")
    print(f"Total bytes: {total_bytes}")
    print(f"Throughput: {total_bytes / (last_byte - start):.2f} bytes/s")

if __name__ == "__main__":
    measure_streaming_performance()
```

## 🔒 Security Testing

### 1. Input Validation

```bash
# SQL Injection attempt (should be blocked)
curl -X POST http://localhost:8000/generate_story \
  -H "Content-Type: application/json" \
  -d '{"age": "7; DROP TABLE users;", "language": "ru", "characters": ["Test"]}'

# XSS attempt (should be blocked)
curl -X POST http://localhost:8000/generate_story \
  -H "Content-Type: application/json" \
  -d '{"age": 7, "language": "ru", "characters": ["<script>alert(1)</script>"]}'
```

### 2. Rate Limiting Test

```bash
# Send many requests rapidly
for i in {1..100}; do
  curl -X POST http://localhost:8000/generate_story \
    -H "Content-Type: application/json" \
    -d '{"age": 7, "language": "ru", "characters": ["Test"]}' &
done
wait
```

### 3. API Key Protection

```bash
# Try without API key
unset OPENAI_API_KEY
# Start API and test
curl http://localhost:8000/health
# Expected: "openai_api_key_configured": false
```

## 🤖 Automated Testing

### Full Test Suite

Create `run_all_tests.sh`:

```bash
#!/bin/bash

echo "========================================="
echo "  Tales Story Generator - Test Suite"
echo "========================================="
echo

# Colors
GREEN='\033[0;32m'
RED='\033[0;31m'
NC='\033[0m' # No Color

# Test counter
PASSED=0
FAILED=0

# Function to run test
run_test() {
    echo "Running: $1"
    if $2; then
        echo -e "${GREEN}✓ PASSED${NC}"
        ((PASSED++))
    else
        echo -e "${RED}✗ FAILED${NC}"
        ((FAILED++))
    fi
    echo
}

# Check if API is running
echo "Checking if API is running..."
if curl -s http://localhost:8000/health > /dev/null; then
    echo -e "${GREEN}✓ API is running${NC}"
else
    echo -e "${RED}✗ API is not running. Please start it first.${NC}"
    exit 1
fi
echo

# Run tests
run_test "Health Check" "curl -s http://localhost:8000/health | grep -q 'healthy'"
run_test "Valid Russian Story" "curl -s -X POST http://localhost:8000/generate_story -H 'Content-Type: application/json' -d '{\"age\": 7, \"language\": \"ru\", \"characters\": [\"Колобок\"]}' | grep -q 'Сказка'"
run_test "Invalid Age Rejection" "! curl -s -X POST http://localhost:8000/generate_story -H 'Content-Type: application/json' -d '{\"age\": 0, \"language\": \"ru\", \"characters\": [\"Test\"]}' | grep -q 'Сказка'"
run_test "Invalid Language Rejection" "! curl -s -X POST http://localhost:8000/generate_story -H 'Content-Type: application/json' -d '{\"age\": 7, \"language\": \"en\", \"characters\": [\"Test\"]}' | grep -q 'Сказка'"

# Summary
echo "========================================="
echo "Test Summary"
echo "========================================="
echo -e "${GREEN}Passed: $PASSED${NC}"
echo -e "${RED}Failed: $FAILED${NC}"
echo "Total: $((PASSED + FAILED))"

if [ $FAILED -eq 0 ]; then
    echo -e "\n${GREEN}All tests passed! ✓${NC}"
    exit 0
else
    echo -e "\n${RED}Some tests failed! ✗${NC}"
    exit 1
fi
```

Make executable and run:
```bash
chmod +x run_all_tests.sh
./run_all_tests.sh
```

## 📝 Test Checklist

### Before Release

- [ ] All API endpoints respond correctly
- [ ] Input validation works for all fields
- [ ] Streaming works properly
- [ ] Error handling works
- [ ] Yii2 form displays correctly
- [ ] Story generation works end-to-end
- [ ] Both languages (ru/kk) work
- [ ] All character sets work
- [ ] Edge cases handled (age 1, 18, many characters)
- [ ] Performance acceptable (< 30s for story)
- [ ] Memory usage reasonable
- [ ] No security vulnerabilities
- [ ] Documentation accurate
- [ ] Examples in docs work

### After Deployment

- [ ] Health check responds
- [ ] SSL certificate valid
- [ ] Logs working
- [ ] Monitoring active
- [ ] Backups configured
- [ ] Rate limiting works
- [ ] Error notifications work

---

**Testing is complete when all checkboxes are checked! ✅**
