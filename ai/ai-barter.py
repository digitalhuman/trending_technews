import os
import mysql.connector
import argparse
from openai import OpenAI

os.environ["OPENAI_API_KEY"] = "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"
client = OpenAI(api_key=os.getenv("OPENAI_API_KEY"))

# Haal het topic uit de command-line argumenten
deal_info = """
Store Address: Boompjes 40, 3011 XB Rotterdam, Netherlands
Store type: Online
Store Description:
Ochama is an online supermarket, likened to a blend of Albert Heijn, Amazing Oriental, and Amazon rolled into one.

We partner with over 700 Ochama Pick Up Points throughout the Netherlands, Belgium, and Germany. In the Netherlands alone, we collaborate with more than 275 Blokker locations where you can conveniently collect your Ochama orders!

Barter-deal details:
Event title: €40 Worth of Korean Skincare
Categories: Beauty, scincare, health
Tag: ochama
Follower requirement:
5000 Instagram 
5000 Tiktok

About this deal:
Are you into Korean Beauty and Korean Skincare? You can now get 40 euro worth of Korean skincare products from us sponsored!
Our goal with the collaboration actually mainly that people will download our app, register and try out our concept through the discount vouchers we give them with a personal invitation code which we wil later share with you.
Your followers will be able to purchase products from us for a cheap price with your code!
We work together with more than 500+ Ochama Pick Up Points across the Netherlands and Belgium. In the Netherlands, we are collaborating with over more than 275 Blokker shops where you can pick up your Ochama order.

Requirements for the influencer:
At least 1 TikTok Video
"""

# Maak een prompt met de samenvatting van bestaande artikelen en het nieuwe onderwerp
prompt = (
    f"Genereer een SEO-vriendelijke tekst voor onze website over de onderstaande Barter-Deal in het Nederlands.\n"
    f"De barter-deal is als volgt omschreven:\n\n"
    f"{deal_info}\n\n"
    f"Je bedenkt een SEO vriendelijke titel.\n"
    f"Je waarborgt een juiste Nederlandse spelling, grammatica, het gebruik van hoofdletters en leestekens.\n"
    f"Gebruik de volgende JSON structuur: \n"
    f"titel, inhoud, samenvatting"
)

system = (
    f"Een Barter-Deal is een overkomst tussen een Socialmedia Influencer en een bedrijf/organisatie. Een organisatie kan een webshop zijn of een fysieke winkel\n"
    f"Een Barter-Deal is altijd een deal waarbij geruild wordt tussen goederen of diensten\n"
    f"Je bent een website content specialist en schrijft de web-teksten in het Nederlands die search-engine geoptimaliseerd zijn\n"
    f"Output the result in JSON format.\n"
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