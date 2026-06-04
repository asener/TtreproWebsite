from google.cloud import translate_v2 as translate

# Set up the Google Cloud Translate API client
client = translate.Client()

# Define the source and target languages
source_language = 'en'
target_language = 'tr'

# Translate some text
text = 'Hello, how are you?'
translation = client.translate(text, source_language=source_language, target_language=target_language)
print(f'Original text: {text}')
print(f'Translated text: {translation["translatedText"]}')

