import datetime
import re

# ---------------------
# Intent Patterns
# ---------------------
INTENTS = {
    "greeting": {
        "patterns": ["hello", "hi", "hey", "yo"],
        "responses": ["Hello! 😊", "Hi there!", "Hey! What's up?"]
    },
    "how_are_you": {
        "patterns": ["how are you", "how r u", "how are u"],
        "responses": ["I'm doing great! Thanks for asking 😊", "Feeling awesome today!"]
    },
    "name": {
        "patterns": ["your name", "who are you"],
        "responses": ["I'm an advanced chatbot built without ML!", "I’m PythonBot 🤖"]
    },
    "time": {
        "patterns": ["time", "current time"],
        "function": lambda: f"The time is {datetime.datetime.now().strftime('%I:%M %p')}"
    },
    "date": {
        "patterns": ["date", "today"],
        "function": lambda: f"Today's date is {datetime.date.today()}"
    },
    "joke": {
        "patterns": ["joke", "funny"],
        "responses": [
            "Why don’t programmers like nature? Too many bugs! 😂",
            "I told my computer I needed a break… and it said 'No problem, I'll go to sleep.' 😴"
        ]
    },
    "goodbye": {
        "patterns": ["bye", "goodbye", "exit"],
        "responses": ["Goodbye! 👋", "See you later!", "Take care!"]
    }
}

# ---------------------
# Memory / Context
# ---------------------
context = {
    "last_intent": None
}

# ---------------------
# Intent Matching System
# ---------------------
def detect_intent(message):
    message = message.lower()

    for intent, data in INTENTS.items():
        for pattern in data.get("patterns", []):
            # More advanced matching using regex
            if re.search(pattern, message):
                return intent

    return None


# ---------------------
# Response Generator
# ---------------------
import random

def generate_response(intent):
    context["last_intent"] = intent

    data = INTENTS[intent]

    # If intent has a function (dynamic response)
    if "function" in data:
        return data["function"]()

    # Otherwise choose a random static response
    return random.choice(data["responses"])


# ---------------------
# Main Chat Loop
# ---------------------
print("🤖 Smart Chatbot Activated! Type 'bye' to exit.\n")

while True:
    user_input = input("You: ")

    intent = detect_intent(user_input)

    if intent:
        response = generate_response(intent)
    else:
        # fallback with context suggestion
        if context["last_intent"] == "greeting":
            response = "I can tell you jokes, time, date, or talk! Try asking 😊"
        else:
            response = "I didn't understand that. Can you rephrase?"

    print("Bot:", response)

    if intent == "goodbye":
        break
