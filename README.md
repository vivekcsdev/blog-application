## Migration commands

=> php artisan make:migration create_users_table

    Schema::create('users', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('email')->unique();
                $table->string('password');
                $table->timestamps();
            });

            Schema::create('sessions', function (Blueprint $table) {
                $table->string('id')->primary();
                $table->foreignId('user_id')->nullable()->index();
                $table->string('ip_address', 45)->nullable();
                $table->text('user_agent')->nullable();
                $table->longText('payload');
                $table->integer('last_activity')->index();
            });

=> php artisan make:migration create_cache_table

    Schema::create('cache', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->mediumText('value');
            $table->integer('expiration');
        });
=> php artisan make:migration create_blogs_table

    Schema::create('blogs', function (Blueprint $table) {
                $table->id();
                $table->text('title');
                $table->text('content')->nullable();
                $table->foreignId("user_id")->constrained('users');
                $table->timestamps();
            });
=> php artisan db:migrate

## Steps to run the project

    step 1: Create New Laravel Project 

        laravel new blog-application

    step 2: Create migration files

        php artisan make:migration create_users_table
        php artisan make:migration create_cache_table
        php artisan make:migration create_blogs_table

    step 3: Run Migration

        php artisan migrate

    step 4: Generate Authentication using Laravel Breeze
        
        composer require laravel/breeze
        php artisan breeze:install

    step 5: Create Blog controller,Model files

        php artisan make:controller BlogController --resource
        php artisan make:model Blog

    step 6: Create Blog Views

            create.blade.php
            edit.blade.php
            index.blade.php
            show.blade.php

    step 7: set Blog controller to routes/web.php route

    step 8: To enable API routing 

        php artisan install:api

    step 9: Create Api Controller for API endpoint

        php artisan make:controller Api/ApiController

    step 10: set Api controller to routes/api.php route

    step 11: Start Development Server and Testing the application

        php artisan serve 
        
        Access at : http://127.0.0.1:8000/

    