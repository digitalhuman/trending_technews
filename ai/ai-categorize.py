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
parser.add_argument('max', type=int, help='Het maximum aantal records')
parser.add_argument('start', type=int, help='Het startpunt')
args = parser.parse_args()
max = int(args.max)
start = int(args.start)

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
LIMIT %s OFFSET %s
"""
cursor.execute(query, (max,start,))
existing_articles = cursor.fetchall()

# Sluit de verbinding
cursor.close()
connection.close()

# Concateneer of samenvat bestaande artikelen
articles_summary = "\n".join([f"ID: {article[0]}, Titel: {article[1]}, KeyWords: {article[2]}" for article in existing_articles])

# Maak een prompt met de samenvatting van bestaande artikelen en het nieuwe onderwerp
prompt = (
    f"Eerdere artiekelen: {articles_summary}\n\n"
    f"We hebben maximaal 6 categorieen. Dit zijn: Mobiel, Technologie, Games, Cybersecurity, Innovatie.\n"
    f"Categoriseer de artiekelen aan de hand van de titel. Verifieer daarna je besluit aan de hand van de keywords. 1 artiekel kan maximaal bij 1 categorie horen.\n"
    f"Geef de resultaten terug in een JSON format. Begin met de categorie en daarna de id's van de artiekelen die bij deze categorie horen.\n"
)
system = (
    f"You are a datascientist with a specialisation in categorizing articles."
    f"You only return the JSON without any additional information or comments."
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

#Remove dirt
json_output = response.choices[0].message.content
json_output = json_output.replace('```json', '').replace('```', '').strip()

# Write result to file
output_file = 'result.json'
# Open het bestand in schrijfmodus
with open(output_file, 'w', encoding='utf-8') as f:
    f.write(json_output)
    f.flush()

print(f"Output is geschreven naar {output_file}", flush=True)
#print(response.choices[0].message.content,  flush=True)