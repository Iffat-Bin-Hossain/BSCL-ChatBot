import React from 'react';
import './App.css';
import Chatbot from './components/Chatbot';

function App() {
  return (
    <div className="App">
      <header className="app-header">
        <div className="header-content">
          <img 
            src="https://bscl.gov.bd/images/logo.png" 
            alt="BSCL Logo" 
            className="logo"
          />
          <div className="header-text">
            <h1>Bangladesh Satellite Company Limited</h1>
            <p>AI Assistant</p>
          </div>
        </div>
      </header>
      <main className="main-content">
        <Chatbot />
      </main>
      <footer className="app-footer">
        <p>&copy; 2024 Bangladesh Satellite Company Limited. All rights reserved.</p>
      </footer>
    </div>
  );
}

export default App;
