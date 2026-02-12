# RECIPE SHARING APP

## I. Development Process

* Set up the project using Vue 3

### ENCOUNTERED CHALLENGES

* **Error in API**

  * Searched online for similar issues; resolved by adding `routes/api.php` in `bootstrap/app.php`.

* **Problem in Filtering**

  * Issue in conditional logic since the data was sent as a string. Converted it to an array and tested until the expected data displayed.

* **Problem in UI Design**

  * Could not position the data in the UI as desired. Used background coloring to adjust positioning.

* **Problem in adding and editing ingredients and instructions**

  * Could not display data for editing. Used a separate variable to restore new data, then pushed and stringified it before passing it to the backend.

## II. Tools and Libraries

* Laravel 12
* Vue 3
* Axios

## III. External Resources

* MDN Library
* W3Schools
* ChatGPT
* Visual Studio Code
* YouTube

## IV. Setup Instructions

**STEP 1**

composer create-project --prefer-dist Laravel/Laravel Title

**STEP 2**

cd Title

**STEP 3**

npm install

**STEP 4**

npm install vue@next vue-loader@next

or

npm install vue@3 vue-loader@^17

If error:

npm install vue@3 vue-loader@^17

**STEP 5**

npm i @vitejs/plugin-vue

**STEP 6**

Go to `vite.config.js` and add:

import vue from '@vitejs/plugin-vue';
vue()

**STEP 7**

Go to `resources/js/app.js` and add:

require('./bootstrap');

import { createApp } from 'vue'
import App from './App.vue'

createApp(App).mount("#app")

**STEP 8**

Go to `resources/js` and create a new file: `App.vue`

**STEP 9**

Go to `resources/views`, create folder `layouts` and file `app.blade.php`

add:

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Laravel</title>
        <link rel="stylesheet" href="{{ mix('css/app.css') }}">
        @vite('resources/css/app.css')
    </head>
    <body>
        <div id="app"></div>
        @vite('resources/js/app.js')
    </body>
</html>

**STEP 10**

php artisan serve
npm run dev

**STEP 11**

npm install vue-router@4
npm install vuetify@^3.0.0 vite-plugin-vuetify sass

If error:

npm install vuetify@^3.0.0 vite-plugin-vuetify sass --legacy-peer-deps

npm install @mdi/font --legacy-peer-deps

**STEP 12**

Make 'router.js':

import { createRouter, createWebHistory } from 'vue-router';
import Home from './components/Home.vue';

const routes = [
  { path: '/', component: Home },
];

const router = createRouter({
  history: createWebHistory(),
  routes,
});

export default router;

**STEP 13**

Update 'routes/web.php':

<?php

use Illuminate\Support\Facades\Route;

Route::get('/{any}', function () {
    return view('layouts/app'); // or wherever your Vue app is mounted
})->where('any', '.*');

**STEP 14**

'App.vue':

<template>
  <div id="app">
    <Home />
  </div>
</template>

<script>
import Home from '../components/Home.vue';

export default {
  components: {
    Home,
  },
};
</script>

**STEP 15**

Create 'components' folder in 'resources/js', then create 'Home.vue' inside it.

**STEP 16**

Create 'api.php' inside 'routes'.

**STEP 17**

Set up '.env':

# DB_CONNECTION=mysql
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE="databasename"
# DB_USERNAME=root
# DB_PASSWORD=admin_06132001

**STEP 18**

Migrate Table:

php artisan make:migration create_recipes_table

Inside migration file:

$table->id();
$table->string('title');
$table->json('ingredients');
$table->text('instructions');
$table->timestamps();

php artisan migrate

**STEP 19**

Create controller:

php artisan make:controller TitleController

Update `web.php`:

<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MyRecipeSharingApp;

Route::any('/{any}', [MyRecipeSharingApp::class, 'index'])
    ->where('any', '^(?!api|sanctum).*$');


Controller method:

public function index() {
    return view('layouts.app');
}


**STEP 20**

Create Controller and Model for CRUD:

php artisan make:controller RecipeController --resource
php artisan make:model RecipeModel
php artisan make:model Recipe

Inside Recipe model:

use HasFactory;

protected $table = 'recipes';
public $timestamps = false;

**STEP 21**

Create middleware in `app/Http/Middleware/VerifyCsrfToken.php`:

<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as Middleware;

class VerifyCsrfToken extends Middleware
{
    protected $except = [
        'api/*',  // Exclude all API routes from CSRF protection
    ];
}

**STEP 22**

Create 'cors.php' inside 'config':

<?php

return [
    'paths' => ['api/*', 'sanctum/csrf-cookie'],
    'allowed_methods' => ['*'],
    'allowed_origins' => ['http://localhost:5173', 'http://127.0.0.1:8000'],
    'allowed_origins_patterns' => [],
    'allowed_headers' => ['*'],
    'exposed_headers' => [],
    'max_age' => 0,
    'supports_credentials' => false,
]

**STEP 23**

Update 'app.js':

import { createApp } from 'vue';
import App from './template/App.vue';

import 'vuetify/styles';
import { createVuetify } from 'vuetify';
import * as components from 'vuetify/components';
import * as directives from 'vuetify/directives';

import router from './router';

const vuetify = createVuetify({
  components,
  directives,
});

const app = createApp(App);

app.use(vuetify);
app.use(router);
app.mount('#app');


### To Run

php artisan serve
npm run dev