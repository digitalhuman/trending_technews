Perfect ✅
Hier is de volledige `README.md`, copy-paste ready voor jouw **Laravel project (TrendingTech.AI)** met integratie van:

* Doel & features
* Configuratie (`config/services.php` + `.env`)
* Custom Artisan commands
* RSS import & cron job

---

````markdown
# TrendingTech.AI — Laravel Research Project (AI × SEO)

A **Laravel-based PHP project** designed to research how **AI-assisted content** and **SEO optimisations** influence discoverability, rankings, and user engagement.  
The project provides reproducible experiments, metrics collection, and reporting.

---

## Objectives

- Explore how AI-generated or AI-enriched content performs in search engines.  
- Compare technical SEO tactics (meta tags, schema, sitemaps, Core Web Vitals).  
- Capture **quantifiable metrics** such as rankings, CTR, and user experience.  
- Document responsible and transparent use of AI in SEO research.  

---

## Features

- **Experiment runner** to test AI vs control groups.  
- **Content pipelines**: drafting, summarising, and enrichment with AI.  
- **SEO automation**: sitemaps, robots.txt, meta tags, OpenGraph, JSON-LD.  
- **Metrics capture**: Core Web Vitals, SERP snapshots, CTR tracking.  
- **Reports**: simple dashboards and exportable data for analysis.  
- **RSS ingestion**: automated fetching from trusted news sources.  
- **Social posting**: share articles to Facebook, Twitter, LinkedIn, Mastodon, Reddit.  

---

## Installation

```bash
git clone https://github.com/your-org/trendingtech-ai-seo.git
cd trendingtech-ai-seo

composer install
npm install && npm run build

cp .env.example .env
php artisan key:generate

php artisan migrate --seed
php artisan serve
````

Visit: `http://127.0.0.1:8000`

---

## Configuration

All third-party services are configured in `config/services.php`.
Sensitive credentials are stored in `.env`.

### Example: `config/services.php`

```php
'facebook' => [
    "client_id"      => "****",
    "client_secret"  => "****",
    "client_token"   => "****",
    "redirect_uri"   => "https://staging.trendingtech.news/oauth2/facebook/callback",
    "access_token"   => env("FB_PAGE_ACCESS_TOKEN"),
],

'twitter' => [
    "oauth_access_token" => "****",
    "oauth_access_secret"=> "****",
    "api_key"            => "****",
    "api_secret"         => "****",
    "client_id"          => "****",
    "client_secret"      => "****",
    "redirect_uri"       => "https://www.trendingtech.news/oauth2/twitter/callback",
    "access_token"       => env('TWITTER_ACCESS_TOKEN'),
],

'mastodon' => [
    "base_url"      => "https://mastodon.social",
    "client_id"     => "****",
    "client_secret" => "****",
    "toegangs_code" => "****",
    "redirect_uri"  => "https://staging.trendingtech.news/oauth2/mastodon/callback",
    "access_token"  => env("MASTODON_ACCESS_TOKEN", "****"),
],

'infosec_exchange' => [
    "base_url"      => "https://infosec.exchange",
    "client_id"     => "****",
    "client_secret" => "****",
    "toegangs_code" => "****",
    "redirect_uri"  => "https://staging.trendingtech.news/oauth2/mastodon/callback",
    "access_token"  => env("MASTODON_ACCESS_TOKEN"),
],

'newsmast' => [
    "base_url"      => "https://newsmast.social",
    "client_id"     => "****",
    "client_secret" => "****",
    "toegangs_code" => "****",
    "redirect_uri"  => "https://staging.trendingtech.news/oauth2/mastodon/callback",
    "access_token"  => env("NEWSMAST_ACCESS_TOKEN", "****"),
],

'mastodon_nl' => [
    "base_url"      => "https://mastodon.nl",
    "client_id"     => "****",
    "client_secret" => "****",
    "toegangs_code" => "****",
    "redirect_uri"  => "https://staging.trendingtech.news/oauth2/mastodon/callback",
    "access_token"  => env("MASTODONNL_ACCESS_TOKEN", "****"),
],

'linkedin' => [
    "access_token" => env("LI_ACCESS_TOKEN", ""),
],

'reddit' => [
    "base_url"      => "https://www.reddit.com/api/v1",
    "client_id"     => "****",
    "client_secret" => "****",
    "redirect_uri"  => "https://staging.trendingtech.news/oauth2/reddit/callback",
    "mod_hash"      => "****",
    "access_token"  => "****",
],
```

### Required `.env` variables

```dotenv
# Facebook
FB_PAGE_ACCESS_TOKEN=your_facebook_page_access_token

# Twitter
TWITTER_ACCESS_TOKEN=your_twitter_access_token

# Mastodon
MASTODON_ACCESS_TOKEN=your_mastodon_access_token
NEWSMAST_ACCESS_TOKEN=your_newsmast_access_token
MASTODONNL_ACCESS_TOKEN=your_mastodon_nl_access_token

# LinkedIn
LI_ACCESS_TOKEN=your_linkedin_access_token
```

---

## CLI Commands

Custom Artisan commands included in this project:

### Article

* `article:categorize` — Categorise articles into topics.
* `article:process_related` — Identify and process related articles.
* `article:remove` — Remove a news article.
* `article:remove_duplicates` — Remove duplicate news articles.
* `article:write` — Write a news article about a specific subject.

### GPT

* `gpt:ask` — Ask ChatGPT a question and return the result.

### Social Posting

* `post:facebook` — Post an article to Facebook.
* `post:linkedin` — Post an article to LinkedIn.
* `post:mastodon` — Post an article to Mastodon.

### Twitter

* `twitter:refresh_token` — Refresh the Twitter access token.
* `twitter:tweet_article` — Tweet a trending tech news article.

---

## RSS Sources

The following sources are supported via `RSSServiceProvider` and their corresponding service classes:

* Ars Technica
* BleepingComputer
* CSO Online
* Dark Reading
* GeekWire
* Google Trends
* Krebs on Security
* NCSC NL
* Security Magazin
* TechCrunch
* TechRadar
* TechWorld News
* The Hacker News
* The Record
* The Verge
* Tom’s Hardware
* TrendingTech (internal)
* WIRED
* Yahoo News

### Example usage

```php
$service  = new BleepingComputerService();
$provider = new RSSServiceProvider($service);
$provider->read();
```

This will fetch and normalise feed items, store them in the database, and log the import.

---

## Scheduled RSS Import

The Laravel command `rss:read` wraps the RSS logic and is scheduled via cron.

### Command

```bash
php artisan rss:read
```

### Cron job

Add this cron entry to run the Laravel scheduler:

```bash
* * * * * php /path/to/artisan schedule:run >> /dev/null 2>&1
```

### Kernel registration

In `app/Console/Kernel.php`:

```php
protected function schedule(Schedule $schedule): void
{
    $schedule->command('rss:read')->everyThirtyMinutes();
}
```

This ensures continuous import of new articles.

---

## Contributing

1. Fork the repository.
2. Create a feature branch.
3. Add tests and documentation.
4. Open a pull request describing your changes.

---

## Licence

MIT Licence — see `LICENCE` for details.

```

---
+----------------+        +--------------------+        +---------------------+
|  External RSS  |  XML   |  <Source>Service   |  DTO   |  RSSServiceProvider |
|  (e.g. Wired)  +------->+  (e.g. WiredService)+------>+  -> normalize()     |
+----------------+        +--------------------+        +----------+----------+
                                                                     |
                                                                     v
                                                             +-------+--------+
                                                             |  De-dup / QA  |
                                                             | (RemoveDuplicates,
                                                             |  guardrails)  |
                                                             +-------+--------+
                                                                     |
                                                                     v
                                                             +-------+--------+
                                                             |   Database     |
                                                             |  articles,...  |
                                                             +-------+--------+
                                                                     |
                                        +----------------------------+---------------------------+
                                        |                                                           
                                        v                                                           
+----------------+      +------------------------+       +---------------------+       +-----------+
|  Laravel Cmd   |      | WriteArticleTraitV2.php|  IPC  | ai/write_article.sh |  API  | ChatGPT  |
| article:write  +----->+  (build prompt, ingest)+------>+ (Python runner)     +------>+ (LLM)    |
+----------------+      +------------------------+       +---------------------+       +-----+-----+
                                                                                                |
                                                                                                v
                                                                                      +---------+--------+
                                                                                      | Draft/refine/   |
                                                                                      | metadata (JSON) |
                                                                                      +---------+--------+
                                                                                                |
                                                                                                v
                                                                                         +------+------+
                                                                                         |  Laravel   |
                                                                                         | (Trait)    |
                                                                                         | parse JSON |
                                                                                         +------+------+
                                                                                                |
                                                                                                v
                                                                                         +------+------+
                                                                                         | Database    |
                                                                                         |  articles   |
                                                                                         +------+------+
                                                                                                |
                         +--------------------------- Social posting commands -------------------+
                         |                                                                       
                         v                                                                       
      +--------------------+   +--------------------+   +------------------+   +-------------------+
      | post:facebook      |   | post:linkedin      |   | post:mastodon   |   | twitter:tweet_... |
      +--------------------+   +--------------------+   +------------------+   +-------------------+

```

Simple example:
```php

$service  = new BleepingComputerService();
$provider = new RSSServiceProvider($service);
$provider->read(); // normalise -> de-dupe -> DB

```