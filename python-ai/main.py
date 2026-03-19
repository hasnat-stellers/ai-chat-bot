from fastapi import FastAPI
from pydantic import BaseModel
import json
import requests
import os

app = FastAPI()
OLLAMA_BASE_URL = os.getenv("OLLAMA_BASE_URL", "http://host.docker.internal:11434")
OLLAMA_MODEL = os.getenv("OLLAMA_MODEL", "llama3:latest")
OLLAMA_TIMEOUT_SECONDS = int(os.getenv("OLLAMA_TIMEOUT_SECONDS", "120"))

def _parse_ollama_json(resp: requests.Response):
    text = (resp.text or "").strip()
    if not text:
        return {}
    try:
        return resp.json()
    except Exception:
        pass

    last_obj = None
    for line in text.split("\n"):
        line = line.strip()
        if not line:
            continue
        try:
            last_obj = json.loads(line)
        except Exception:
            continue
    return last_obj or {}

class ChatRequest(BaseModel):
    message: str

@app.post("/ask")
def ask(data: ChatRequest):
    try:
        prompt = f"Answer in 1-2 short sentences.\n\nUser: {data.message}\nAnswer:"
        llm_resp = requests.post(f"{OLLAMA_BASE_URL}/api/generate", json={
            "model": OLLAMA_MODEL,
            "prompt": prompt,
            "stream": False,
            "options": {"num_predict": 80, "temperature": 0.2}
        }, timeout=(5, OLLAMA_TIMEOUT_SECONDS))
        llm_data = _parse_ollama_json(llm_resp)
        reply = (llm_data.get("response") if isinstance(llm_data, dict) else None) or ""
        return {"response": reply}
    except Exception as e:
        return {"response": "Internal Server Error", "error": str(e)}