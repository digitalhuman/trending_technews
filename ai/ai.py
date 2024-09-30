import os
import mysql.connector
import argparse
from openai import OpenAI
from dotenv import load_dotenv

# Laad de variabelen uit het .env-bestand
load_dotenv()

# Verkrijg de database-informatie uit de omgevingsvariabelen
dbuser = os.getenv('DB_USERNAME')
dbpassword = os.getenv('DB_PASSWORD')
dbdatabase = os.getenv('DB_DATABASE')

os.environ["OPENAI_API_KEY"] = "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"
client = OpenAI(api_key=os.getenv("OPENAI_API_KEY"))

# Definieer en parse command-line argumenten
parser = argparse.ArgumentParser(description="Controleer en genereer artikelen over een specifiek onderwerp.")
parser.add_argument('topic', type=str, help='Het onderwerp van het artikel')
args = parser.parse_args()

# Haal het topic uit de command-line argumenten
topic = args.topic

# Verbind met de MySQL-database
connection = mysql.connector.connect(
    host="127.0.0.1",
    user=dbuser,
    password=dbpassword,
    database=dbdatabase,
    charset='utf8mb4',
    collation='utf8mb4_unicode_ci'
)
# Haal alle artiekelen op
cursor = connection.cursor()
query = "SELECT title FROM trending_news WHERE YEAR(created_at) = YEAR(CURDATE()) AND MONTH(created_at) = MONTH(CURDATE())"
cursor.execute(query)
existing_articles = [row[0] for row in cursor.fetchall()]

# Sluit de verbinding
cursor.close()
connection.close()

# Concateneer of samenvat bestaande artikelen
articles_summary = " ".join([article[0] for article in existing_articles])

# Maak een prompt met de samenvatting van bestaande artikelen en het nieuwe onderwerp
prompt = (
    f"Eerdere artikelen: {articles_summary}\n\n"
    f"Je leest de volgende tekst {topic}. Schrijf nu een uitgebreid nieuwsartikel, in het Nederlands.\n"
    f"Je let goed op de Nederlandse spelling, grammatica en het gebruik van hoofdletters en leestekens.\n"
    f"Je zorgt dat het onderwerp niet al is behandeld door te kijken naar de eerdere artiekelen. Anders stop je het process en retourneer je 'bestaat al'\n"
    f"Je bedenkt zelf, een eigen SEO vriendelijke titel.\n"
    f"Voeg ook exact 5 keywords toe. Geef de naam van de bronnen waarop jouw artiekel is geschreven inclusief url.\n"
    f"Gebruik altijd de volgende JSON structuur: \n"
    f"titel, inleiding, inhoud, achtergrond, conclusie, bronnen en keywords"
)
system = (
    f"You are a journalist writing high quality news articles in Dutch. Ensure that your articles are based solely on information from primary sources. Avoid using secondary or tertiary sources. "
    f"Output the result in JSON format without any additional info or comments.\n"
)

response = client.chat.completions.create(
  model="gpt-4o",
  response_format={ "type": "json_object" },
  temperature=0.6,
  messages=[
    {"role": "system", "content": system },
    {"role": "user", "content": prompt }
  ]
)
print(response.choices[0].message.content)