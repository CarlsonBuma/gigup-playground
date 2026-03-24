# App Features
## # Account Mangement
User Authentication via Laravel/Sanctum    
https://laravel.com/docs/12.x/sanctum

 - **Entrypoint Web:** "routes/web/auth.php"
 - **Entrypoint API:** "routes/api/user.php"
 - **Entrypoint Client:** "quasar/src/router/auth.js"

### Laravel Socialite
---
Allowing client-side login via our serviceproviders  
https://laravel.com/docs/12.x/socialite

 - **Entrypoint:** "/routes/web/services.php"
 - **Registered Providers:**
    - Google OAuth 2.0-Client-IDs

<br>

## # Access Management
**Token-Based-Access-Controll:**   
User has Access to App Features accroding its tokens

 - **Access Model:** "app/Models/UserAccess.php"
 - **Entrypoint AccessControll:** "app/Enums/AccessTokens.php"
 - **Readme-tbac.md**


### User Roles:
 - **Guest - Level 4:** Public APIs
    - **Feature Access:**
        - Read Newsfeed
 - **User - Level 3:** Laravel/Sanctum
    - User is Authenticated
    - **Feature Access:**
        - Account Management
 - **Admin - Level 1:** "/middleware/AccessAdmin"
    - User is Authenticated && has valid $accessTokenAdmin
    - **Feature Access:**
        - Manage User Access Tokens
        - Newsfeed Management

<br>

## # Backup Management
Managing scheduled tasks on your server.
 - **Entrypoint:** "/routes/console.php"

### Backup Manager 
---
**Doks:** https://spatie.be/docs/laravel-backup\
**Github Repo:** https://github.com/spatie/laravel-backup

### System Scheduler:
---
**Doks:** https://laravel.com/docs/12.x/scheduling\
**Configuration**: "/readme-server-config.md"\
**Cron Job Dependencies:**
* > cron --version
* > sudo service cron status
* > pg_dump --version
* > php -v
