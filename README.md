# NuxGame App

A simple Laravel + Docker application with a unique link game functionality.

## Setup Instructions
To run this app follow this simple steps:

1. Create .env in application root and copy all const vars from .env.example. 
   Replace in .env default values with
   APP_URL=http://127.0.0.1:8050
   DB_CONNECTION=mysql
   DB_HOST=mysql
   DB_PORT=3306
   DB_DATABASE=nuxgame_db
   DB_USERNAME=nuxgame_admin
   DB_PASSWORD=nuxgame_admin123
   DB_ROOT_PASSWORD=nuxgame_root 
   MYSQL_PORT=3311

2. Run in console: make build
3. Then: make up
4. Enter php container: make php-fpm
5. Run migration: php artisan migrate
6. Run unit tests - make unit
7. Visit the app in browser http://127.0.0.1:8050
8. Make sure ports 8050 and 3311 are free on your system
