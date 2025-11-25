import React, { useState, useRef, useEffect } from 'react';
import axios from 'axios';
import './Chatbot.css';

interface Message {
  id: string;
  text: string;
  isUser: boolean;
  timestamp: Date;
  source?: 'bscl_faq' | 'gemini_ai' | 'default';
  confidence?: number;
}

interface ChatSession {
  session_id: string;
}

const Chatbot: React.FC = () => {
  const [messages, setMessages] = useState<Message[]>([]);
  const [inputValue, setInputValue] = useState('');
  const [isLoading, setIsLoading] = useState(false);
  const [sessionId, setSessionId] = useState<string>('');
  const messagesEndRef = useRef<HTMLDivElement>(null);
  const inputRef = useRef<HTMLInputElement>(null);

  const API_BASE_URL = process.env.REACT_APP_API_URL || 'http://localhost:8000/api';

  useEffect(() => {
    // Initialize chat with welcome message
    const welcomeMessage: Message = {
      id: Date.now().toString(),
      text: "Hello! I'm the BSCL AI Assistant. I can help you with:\n\n🛰️ **BSCL Services**: Satellite services, VSAT packages, coverage areas\n🤖 **General Questions**: Basic information about technology, science, and more\n\nHow can I assist you today?",
      isUser: false,
      timestamp: new Date(),
      source: 'default'
    };
    setMessages([welcomeMessage]);
    
    // Generate a session ID
    setSessionId(Date.now().toString());
  }, []);

  useEffect(() => {
    scrollToBottom();
  }, [messages]);

  const scrollToBottom = () => {
    messagesEndRef.current?.scrollIntoView({ behavior: 'smooth' });
  };

  const sendMessage = async () => {
    if (!inputValue.trim() || isLoading) return;

    const userMessage: Message = {
      id: Date.now().toString(),
      text: inputValue,
      isUser: true,
      timestamp: new Date(),
    };

    setMessages(prev => [...prev, userMessage]);
    setInputValue('');
    setIsLoading(true);

    try {
      const response = await axios.post(`${API_BASE_URL}/chat/send`, {
        message: inputValue,
        session_id: sessionId
      });

      const botMessage: Message = {
        id: (Date.now() + 1).toString(),
        text: response.data.response,
        isUser: false,
        timestamp: new Date(),
        source: response.data.source || 'default',
        confidence: response.data.confidence
      };

      setMessages(prev => [...prev, botMessage]);
    } catch (error) {
      console.error('Error sending message:', error);
      const errorMessage: Message = {
        id: (Date.now() + 1).toString(),
        text: "I'm sorry, I'm having trouble connecting to the server right now. Please try again later.",
        isUser: false,
        timestamp: new Date(),
      };
      setMessages(prev => [...prev, errorMessage]);
    } finally {
      setIsLoading(false);
    }
  };

  const handleKeyPress = (e: React.KeyboardEvent) => {
    if (e.key === 'Enter' && !e.shiftKey) {
      e.preventDefault();
      sendMessage();
    }
  };

  const clearChat = () => {
    const welcomeMessage: Message = {
      id: Date.now().toString(),
      text: "Chat cleared! How can I help you today?",
      isUser: false,
      timestamp: new Date(),
      source: 'default'
    };
    setMessages([welcomeMessage]);
    setSessionId(Date.now().toString());
  };

  const formatTime = (timestamp: Date) => {
    return timestamp.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
  };

  const quickQuestions = [
    "What services does BSCL offer?",
    "Tell me about VSAT internet packages",
    "What is artificial intelligence?",
    "How does satellite technology work?",
    "What are the coverage areas?",
    "How can I contact BSCL?"
  ];

  const handleQuickQuestion = (question: string) => {
    setInputValue(question);
  };

  return (
    <div className="chatbot-container">
      <div className="chatbot-header">
        <div className="chatbot-title">
          <div className="bot-avatar">🛰️</div>
          <div>
            <h3>BSCL AI Assistant</h3>
            <span className="status">Online</span>
          </div>
        </div>
        <button className="clear-btn" onClick={clearChat} title="Clear Chat">
          🗑️
        </button>
      </div>

      <div className="messages-container">
        {messages.map((message) => (
          <div
            key={message.id}
            className={`message ${message.isUser ? 'user-message' : 'bot-message'}`}
          >
            <div className="message-content">
              <div className="message-text" style={{whiteSpace: 'pre-line'}}>{message.text}</div>
              <div className="message-meta">
                <div className="message-time">{formatTime(message.timestamp)}</div>
                {!message.isUser && message.source && (
                  <div className="message-source">
                    {message.source === 'bscl_faq' && '🛰️ BSCL'}
                    {message.source === 'gemini_ai' && '🤖 AI'}
                    {message.source === 'default' && '💬 Bot'}
                  </div>
                )}
              </div>
            </div>
          </div>
        ))}
        
        {isLoading && (
          <div className="message bot-message">
            <div className="message-content">
              <div className="typing-indicator">
                <div className="typing-dot"></div>
                <div className="typing-dot"></div>
                <div className="typing-dot"></div>
              </div>
            </div>
          </div>
        )}
        <div ref={messagesEndRef} />
      </div>

      {messages.length === 1 && (
        <div className="quick-questions">
          <h4>Quick Questions:</h4>
          <div className="quick-questions-grid">
            {quickQuestions.map((question, index) => (
              <button
                key={index}
                className="quick-question-btn"
                onClick={() => handleQuickQuestion(question)}
              >
                {question}
              </button>
            ))}
          </div>
        </div>
      )}

      <div className="input-container">
        <input
          ref={inputRef}
          type="text"
          value={inputValue}
          onChange={(e) => setInputValue(e.target.value)}
          onKeyPress={handleKeyPress}
          placeholder="Type your message here..."
          disabled={isLoading}
          className="message-input"
        />
        <button
          onClick={sendMessage}
          disabled={!inputValue.trim() || isLoading}
          className="send-btn"
        >
          {isLoading ? '⏳' : '📤'}
        </button>
      </div>
    </div>
  );
};

export default Chatbot;
