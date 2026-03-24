# Template Setup Guide
Make sure you have installed local enviroment - see **readme.md**

## Install Dependencies
  - composer install / update
    - php artisan --version
    - composer clear cache
    - composer show "pgvector/pgvector" --alL
  - Setup meta-data in package.json

## DB Migrate Data & Oauth
  - php artisan migrate
  - php artisan db:seed --class=UserSeeder
  - other classes

### Using Laravel/Passport
  - php artisan key:generate
  - php artisan passport:keys
    - Add Oauth-keys to "keys/passport"
  - php artisan passport:client --personal
    - ClientUser Authentication Token

## DB Seeding
  - php artisan db:seed --class=UserSeeder
  - other classes

### Storage Setup
  - php artisan storage:link

### Setup Mail Driver
  - Choose your Mail Driver (according Serverhost)
  - Enter Attributes into .env file

## Frontend Initialization
Go "/quasar"
  - quasar info
  - npm install / update
---
<br>

# Request Handling via HTTPS
**Backend:** https://FOLDERNAME.test<br>
**Frontend:** https://DOMAIN.test

### Backend, via Laravel HERD
 - herd secure DOMAIN / FOLDER NAME

### Frontend, via Quasar Vite
0. Define Client within "quasar.config.js"
    - devServer
1. Create certificate, and store within "/keys"
    - mkcert -install
    - mkcert DOMAIN.test
2. Provide Certificate within "quasar.config.js" 
    - devServer: {}   // see Example
3. Add Domain to Localhost File
    - Edit: C:\Windows\System32\drivers\etc\hosts
    - Add: 127.0.0.1   DOMAIN

# Set Environment
 - .env (Backend & Client)
 - readme-project-services.md
