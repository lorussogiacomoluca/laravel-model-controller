# 🎬 EX - Movies

## 📝 Descrizione

**Nome repo:** `laravel-model-controller`

Oggi facciamo la nostra prima vera interazione con il database utilizzando **Eloquent**, l'ORM di Laravel! 🚀

![Laravel Movies Project](https://lwfiles.mycourse.app/6368e5089f20781a7e4f1805-public/f6d87c9777256b23ca45e03be683a260.png)

## 🛠️ Svolgimento

### 1️⃣ Create un nuovo progetto Laravel
```bash
composer create-project laravel/laravel laravel-model-controller
```

### 2️⃣ Tramite phpMyAdmin o MySQL Workbench create un nuovo database `laravel_model_controller`
🗄️ Database setup

### 3️⃣ Importate nel vostro database la tabella movies in allegato
📥 Import SQL file

### 4️⃣ Inserite le vostre credenziali per il database nel file `.env`
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel_model_controller
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

### 5️⃣ Create un model Movie.php col comando
```bash
php artisan make:model Movie
```

### 6️⃣ Create un controller che gestirà la rotta `/` col comando
```bash
php artisan make:controller Guest/PageController
```

### 7️⃣ All'interno della funzione `index()` del controller, recuperate tutti i film dal database e passateli alla view, che quindi li visualizzerà a schermo, tramite delle card.

🎯 **Obiettivo:** Visualizzare tutti i movie in formato card utilizzando Bootstrap