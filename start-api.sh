#!/bin/bash
# Start script for Python API (Linux/Mac)

echo "Starting Story Generator Python API..."
echo

cd python-api || exit

# Check if virtual environment exists
if [ ! -d "venv" ]; then
    echo "Creating virtual environment..."
    python3 -m venv venv
fi

# Activate virtual environment
source venv/bin/activate

# Check if .env exists
if [ ! -f ".env" ]; then
    echo "Warning: .env file not found!"
    echo "Please copy .env.example to .env and configure your OpenAI API key."
    echo
    exit 1
fi

# Install dependencies if needed
echo "Checking dependencies..."
pip install -q -r requirements.txt

echo
echo "Starting server on http://localhost:8000"
echo "Press Ctrl+C to stop the server"
echo

# Start the server
python -m uvicorn app.main:app --reload --host 0.0.0.0 --port 8000
