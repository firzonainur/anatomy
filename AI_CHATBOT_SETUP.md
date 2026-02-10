# AI Chatbot Setup Guide

## Getting Gemini API Key

1. Go to [Google AI Studio](https://makersuite.google.com/app/apikey)
2. Sign in with your Google account
3. Click "Create API Key"
4. Copy the generated API key

## Configuring the Application

1. Open your `.env` file in the root directory
2. Add the following line with your API key:
   ```
   GEMINI_API_KEY=your_api_key_here
   ```
3. Save the file
4. Clear the config cache:
   ```bash
   php artisan config:clear
   ```

## Using the AI Chatbot

### Features:
- **Anatomy Expert**: The AI is specialized in human anatomy knowledge
- **Indonesian Language**: Responds in Bahasa Indonesia
- **Comprehensive Knowledge**: Covers all body systems, organs, terminology, and physiology

### Available for:
- All authenticated users
- Located in the Anatomy Simulation page

### What You Can Ask:
- Questions about organs and their functions
- Body systems explanations
- Anatomical terminology
- Physiological processes
- Medical terminology
- Anatomical relationships

### How to Use:
1. Navigate to the Anatomy Simulation page
2. Click the floating AI button (purple/pink gradient with bot icon) in the bottom-right corner
3. Type your question about anatomy
4. Press Enter or click Send
5. Wait for the AI response

### Example Questions:
- "Apa fungsi jantung?"
- "Jelaskan sistem pencernaan manusia"
- "Apa perbedaan arteri dan vena?"
- "Sebutkan organ dalam sistem pernapasan"
- "Apa itu homeostasis?"

## Notes:
- AI responses are for educational purposes only
- Always verify critical medical information with healthcare professionals
- The AI has safety settings to prevent harmful content
