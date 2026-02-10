# AI Chatbot Troubleshooting Guide

## Error: "Failed to get response from AI service"

This error can occur for several reasons. Here's how to fix it:

### Step 1: Check API Key Configuration

1. Open your `.env` file (in the root directory of your project)
2. Look for the line: `GEMINI_API_KEY=`
3. Make sure you have added your actual API key after the equals sign:
   ```
   GEMINI_API_KEY=AIzaSyD_your_actual_api_key_here
   ```
4. **Important**: Make sure there are NO spaces before or after the API key
5. **Important**: Make sure there are NO quotes around the API key

### Step 2: Get a Valid API Key

If you don't have an API key yet:

1. Visit: https://makersuite.google.com/app/apikey
2. Sign in with your Google account
3. Click "Create API Key" or "Get API Key"
4. Copy the generated key (starts with "AIza...")
5. Paste it in your `.env` file

### Step 3: Clear Configuration Cache

After updating the `.env` file:

```bash
php artisan config:clear
```

### Step 4: Restart Servers

Restart both servers:
1. Stop `php artisan serve` (Ctrl+C)
2. Stop `npm run dev` (Ctrl+C)
3. Start them again:
   ```bash
   php artisan serve
   npm run dev
   ```

### Step 5: Test Again

Now try the chatbot again. The new version will show more detailed error messages that will help identify the exact issue.

## Common API Error Codes:

- **400 (Bad Request)**: Invalid API key or malformed request
  - Solution: Double-check your API key is correct
  
- **401 (Unauthorized)**: Invalid or expired API key
  - Solution: Generate a new API key
  
- **403 (Forbidden)**: API key doesn't have permission or billing not enabled
  - Solution: Enable Gemini API in Google Cloud Console
  
- **429 (Too Many Requests)**: Rate limit exceeded
  - Solution: Wait a few minutes before trying again
  
- **500 (Internal Server Error)**: Google server issue
  - Solution: Try again later

## Example of Correct .env Configuration:

```env
# Other configurations...
DB_CONNECTION=mysql
DB_HOST=127.0.0.1

# Gemini AI API (NO quotes, NO spaces)
GEMINI_API_KEY=AIzaSyDXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXX

# Other configurations...
VITE_APP_NAME="${APP_NAME}"
```

## Verifying the Setup:

The error message will now show:
- "API key belum dikonfigurasi..." - if no API key is found
- "API Error (XXX): [message]" - if API returns an error with code
- "Terjadi kesalahan: [details]" - if there's a connection or other error

## Still Not Working?

Check Laravel logs:
```bash
tail -f storage/logs/laravel.log
```

This will show detailed error information to help troubleshoot.
