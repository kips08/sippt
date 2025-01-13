<p align="center"><img src="https://laravel.com/assets/img/components/logo-laravel.svg"></p>

<p align="center">
<a href="https://travis-ci.org/laravel/framework"><img src="https://travis-ci.org/laravel/framework.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://poser.pugx.org/laravel/framework/d/total.svg" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://poser.pugx.org/laravel/framework/v/stable.svg" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://poser.pugx.org/laravel/framework/license.svg" alt="License"></a>
</p>

# Local Development Setup #
## Cloning source code ##
1. Clone this repository
2. Edit file `.env` and adjust configuration laravel and database

## Running services using docker ## 
1. Build backend services
   ```bash
   docker compose build
   ```
2. copy database dump to `mysql/dmp` directory
3. Run backend services
   ```bash
   docker compose up
   ```
4. Restore database backup to mysql
   ```bash
   // use shell inside container
   docker exec -it sippt_db /bin/bash
  
   // before restore give permission 644 for mysql config 
   chmod 644 /etc/mysql/conf.d/mysql.cnf
   
   // login to mysql server
   mysql -u root -p
   
   // enter password
   kdasopok
   
   // select database.
   use sippt_2024;
   
   //restore database
   \. /dump/sippt_2023.sql
   ```

5. Browse application on chrome ot mozila
   ```bash
   http://localhost:8070
   ```
