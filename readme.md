# Project Stack, 21.02.2026
This repository is a Laravel (backend) + Quasar (Vue frontend) monorepo used for Full-Stack Application Development. The stack focuses on basic project initialization with User Authentication, containerized database, like PostgreSQL + pgvector for vector search, and Ollama for local LLMs and vector models. 

- **Backend:** Laravel 12 (PHP 8.4)
    - https://laravel.com/docs/12.x/installation
    - Local Runtime Environment:
        - Laravel Herd: HTTPS required
        - https://herd.laravel.com
    - Initial Backend Dependencies
        - **Client Authentication:** Laravel/Sanctum
            - https://laravel.com/docs/12.x/sanctum
            - CORS & XSRF Cookie Protection (via HTTPS)
        - **Data Collections**: "/app/Http/Collections"
        - **Routes:** "/routes"
            - **Account Management:** AUTH WEB-Routes
            - **User Features:** User API-Routes

- **Frontend:** Quasar (Vue 3) + Vite
    - https://quasar.dev/start/quasar-cli
    - Runtime Environment:
        - Development: npm run dev
        - Production: npm run build
        - Others: ref. "/quasar/package.json"
    - Inital SPA Dependencies: 
        - **Initial File:** "/quasar/src/App.vue"
        - **Bootfiles:** "/quasar/src/boot"
            - **Request Builder**: this.$axios
            - **Request Handling:** this.$toast
        - **Pages:** "/quasar/src/router"
            - **Layout:** "/quasar/src/layouts/InitialLayout.vue"
        - **Client Access:** "/quasar/src/pages/auth"
        - **Client Storage**: "/quasar/src/stores"
            - **User Storage:** this.$user
        - **CookieConsent:** "/quasar/src/components/CookieConsent.vue"

- **Containerization:** Docker Compose
    - **Database:** PostgreSQL with PGVector extension
    - **Local LLM / Vector models:** Ollama (local models & RAG)

<br>

## References
**Project Initialization:** see readme-project-init.md<br>
**Services Initialization:** see readme-project-services.md<br>
**Dockerized Environemnt:** see readme-docker.md<br>
**Package managers / tools:** Composer, NPM (Node), Vite, Quasar CLI<br>
**Testing:** PHPUnit

<br>
