# BSCL Chatbot with Google Gemini AI Integration

## 🚀 Features Enhanced

Your BSCL Chatbot now has **dual intelligence**:

1. **🛰️ BSCL Expert**: Specialized knowledge about Bangladesh Satellite Company Limited
2. **🤖 General AI**: Powered by Google Gemini for general questions

## 🔧 Setup Gemini AI Integration

### Step 1: Get Google Gemini API Key

1. Go to [Google AI Studio](https://makersuite.google.com/app/apikey)
2. Sign in with your Google account
3. Click "Create API Key"
4. Copy the generated API key

### Step 2: Configure Backend

1. Edit the `.env` file in `bscl-chatbot-backend/`:
```bash
cd "BSCL Chatbot/bscl-chatbot-backend"
nano .env
```

2. Replace `your_gemini_api_key_here` with your actual API key:
```env
GEMINI_API_KEY=AIzaSyC_your_actual_api_key_here
GEMINI_API_URL=https://generativelanguage.googleapis.com/v1/models/gemini-pro:generateContent
```

3. Restart the Laravel server:
```bash
php artisan serve --host=127.0.0.1 --port=8001
```

## 🧠 How It Works

### Question Routing Logic:

1. **BSCL Questions** → FAQ Database
   - Questions about BSCL services, pricing, coverage
   - High confidence matches return BSCL-specific answers

2. **General Questions** → Gemini AI
   - Science, technology, general knowledge
   - AI provides informative responses

3. **Fallback** → Default Response
   - Encourages BSCL-related questions

### Example Interactions:

**BSCL Questions:**
- "What services does BSCL offer?" → 🛰️ BSCL FAQ
- "VSAT internet packages?" → 🛰️ BSCL FAQ
- "How to contact BSCL?" → 🛰️ BSCL FAQ

**General Questions:**
- "What is artificial intelligence?" → 🤖 Gemini AI
- "How does photosynthesis work?" → 🤖 Gemini AI
- "Explain quantum computing" → 🤖 Gemini AI

## 💡 Response Sources

Each response shows its source:
- 🛰️ **BSCL**: From BSCL FAQ database
- 🤖 **AI**: From Google Gemini AI
- 💬 **Bot**: Default chatbot response

## ⚙️ Configuration Options

### Environment Variables:

```env
# Required for AI features
GEMINI_API_KEY=your_api_key_here
GEMINI_API_URL=https://generativelanguage.googleapis.com/v1/models/gemini-pro:generateContent

# Optional: Adjust AI parameters
GEMINI_MAX_TOKENS=300
GEMINI_TEMPERATURE=0.7
```

### Customization Options:

1. **Confidence Threshold**: Adjust FAQ matching sensitivity
2. **General Topics**: Add/remove topics that trigger AI
3. **Response Length**: Control AI response length
4. **BSCL Keywords**: Add more BSCL-specific terms

## 🔄 Testing the Integration

### Test BSCL Questions:
```bash
curl -X POST http://localhost:8001/api/chat/send \
  -H "Content-Type: application/json" \
  -d '{"message":"What services does BSCL offer?","session_id":"test"}'
```

### Test General Questions:
```bash
curl -X POST http://localhost:8001/api/chat/send \
  -H "Content-Type: application/json" \
  -d '{"message":"What is artificial intelligence?","session_id":"test"}'
```

## 🎯 Benefits

1. **Specialized Knowledge**: Accurate BSCL information
2. **General Intelligence**: Helpful for any topic
3. **Smart Routing**: Automatic question categorization
4. **Source Transparency**: Users know information source
5. **Fallback Safety**: Always provides helpful responses

## 🛡️ Safety Features

- API key validation before AI calls
- Timeout protection (30 seconds)
- Error handling with graceful fallbacks
- Response length limits
- Content filtering through Gemini safety settings

## 🔍 Monitoring & Debugging

Check logs for AI integration status:
```bash
# Laravel logs
tail -f storage/logs/laravel.log

# Check API responses
curl http://localhost:8001/api/chat/send -v
```

## 📈 Future Enhancements

Potential improvements:
1. **Context Memory**: Multi-turn conversations
2. **Custom Training**: Fine-tune for BSCL terminology  
3. **Multi-Language**: Bengali language support
4. **Advanced Analytics**: Usage tracking and insights
5. **Voice Integration**: Speech-to-text capabilities

---

**Note**: Without API key, the system gracefully falls back to BSCL FAQ and default responses. The integration is designed to enhance, not replace, your existing BSCL expertise.