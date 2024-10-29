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

parser = argparse.ArgumentParser(description="Maximaal aantal")
parser.add_argument('max', type=str, help='Het maximum aantal records')
args = parser.parse_args()
max = int(args.max)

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
query = """
SELECT id,title,keywords
FROM trending_news 
WHERE 
YEAR(created_at) = YEAR(CURDATE()) AND
MONTH(created_at) = MONTH(CURDATE())
ORDER BY id DESC
LIMIT %s
"""
cursor.execute(query, (max,))
existing_articles = cursor.fetchall()

# Sluit de verbinding
cursor.close()
connection.close()

# Concateneer of samenvat bestaande artikelen
articles_summary = "\n".join([f"ID: {article[0]}, Titel: {article[1]}, KeyWords: {article[2]}" for article in existing_articles])

# Maak een prompt met de samenvatting van bestaande artikelen en het nieuwe onderwerp
prompt = (
    f"Eerdere artikelen: {articles_summary}\n\n"
    f"Identificeer relaties tussen de verschillende artiekelen eerste aan de hand van de titel en daarna pas aan de hand van de keywords.\n"
    f"Geef de output in JSON waarbij je het id en de titel van het hoofd-artiekel vermeld en daarna alleen de id's van de gerelateerde artiekelen.\n"
    f"Geef ook de gevonden relatie(s) terug in de JSON onder het attribuut: gevonden_relaties"
    f"Gebruik het volgende JSON format: id, title, gevonden_relatie, related_articles"
)
system = (
    f"You are a datascientist with a specialisation to identify relationships between articles."
    f"Output the result in JSON format.\n"
)

response = client.chat.completions.create(
  model="gpt-4o",
  temperature=0.6,
  messages=[
    {"role": "system", "content": system },
    {"role": "user", "content": prompt }
  ]
)
print(response.choices[0].message.content)