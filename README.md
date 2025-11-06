# 🌐 Projeto Laravel Landing Page + Formulário de Contato
Este projeto serve como prática para publicação de uma aplicação **Laravel com Docker no Render**.

1. Clone este repositório:
   ```bash
   git clone https://github/com/seu-usuario/laravel-landing-page.git
    cd laravel-landing-page
    ```
2. Configure as variáveis de ambiente no arquivo `.env` conforme necessário.

3. Criar o Model e Migration para o formulário de contato:
   ```bash
   php artisan make:model Contact -m
   ```
4. Defina os campos necessários na migration criada em `database/migrations/xxxx_xx_xx_create_contacts_table.php`:
   ```php
    public function up()
    {
         Schema::create('contacts', function (Blueprint $table) {
              $table->id();
              $table->string('name');
              $table->string('email');
              $table->text('message');
              $table->timestamps();
         });
    }
    ```
5. Execute a migration para criar a tabela no banco de dados:
    ```bash
   php artisan migrate
   ```
6. Crie um controlador para gerenciar o formulário de contato:
   ```bash
    php artisan make:controller ContactController
    ```
7. Implemente os métodos no `ContactController` para exibir o formulário e salvar os dados:
    ```php
     use App\Models\Contact;
     use Illuminate\Http\Request;
    
     class ContactController extends Controller
     {
            public function showForm()
            {
                  return view('contact');
            }
    
            public function submitForm(Request $request)
            {
                  $request->validate([
                     'name' => 'required|string|max:255',
                     'email' => 'required|email|max:255',
                     'message' => 'required|string',
                  ]);
    
                  Contact::create($request->all());
    
                  return redirect()->back()->with('success', 'Mensagem enviada com sucesso!');
            }
     }
     ```
 8. Criar rotas para exibir o formulário e processar o envio:
    ```php
    use App\Http\Controllers\ContactController;
    
    Route::get('/contact', [ContactController::class, 'showForm']);
    Route::post('/contact', [ContactController::class, 'submitForm']);
    ```
 9. Criar a Landing Page com Tailwind CSS e o formulário de contato em `resources/views/contact.blade.php`:
    ```html
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Landing Page com Formulário de Contato</title>
        <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    </head>
    <body class="bg-gray-100">
        <div class="container mx-auto p-4">
            <h1 class="text-4xl font-bold mb-4">Bem-vindo à Nossa Landing Page</h1>
            @if(session('success'))
                <div class="bg-green-100 text-green-800 p-4 mb-4 rounded">
                    {{ session('success') }}
                </div>
            @endif
            <form action="/contact" method="POST" class="bg-white p-6 rounded shadow-md">
                @csrf
                <div class="mb-4">
                    <label for="name" class="block text-gray-700">Nome:</label>
                    <input type="text" id="name" name="name" class="w-full p-2 border border-gray-300 rounded" required>
                </div>
                <div class="mb-4">
                    <label for="email" class="block text-gray-700">Email:</label>
                    <input type="email" id="email" name="email" class="w-full p-2 border border-gray-300 rounded" required>
                </div>
                <div class="mb-4">
                    <label for="message" class="block text-gray-700">Mensagem:</label>
                    <textarea id="message" name="message" class="w-full p-2 border border-gray-300 rounded" required></textarea>
                </div>
                <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Enviar</button>
            </form>
        </div>
    </body>
    </html>
    ```
10. Configurar o Model No arquivo `app/Models/Contact.php`, adicione os campos preenchíveis:
    ```php
    namespace App\Models;

    use Illuminate\Database\Eloquent\Factories\HasFactory;
    use Illuminate\Database\Eloquent\Model;

    class Contact extends Model
    {
        use HasFactory;

        protected $fillable = ['name', 'email', 'message'];
    }
    ```
11. Configurar o Dockerfile
```
    FROM php:8.3-apache

RUN apt-get update && apt-get install -y \
    libzip-dev unzip git curl \
    && docker-php-ext-install pdo pdo_mysql zip

COPY --from=composer:2.7 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

COPY . .

RUN composer install --no-dev --optimize-autoloader
RUN chown -R www-data:www-data storage bootstrap/cache
RUN a2enmod rewrite

COPY ./docker/apache.conf /etc/apache2/sites-available/000-default.conf

EXPOSE 80

CMD ["apache2-foreground"]
```
12. docker/apache.conf
```
<VirtualHost *:80>
    DocumentRoot /var/www/html/public
    <Directory /var/www/html/public>
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```
13. Criar o arquivo .dockerignore
```
vendor
node_modules
.env
```
14. Construir e rodar o container Docker:
    ```bash
    docker build -t laravel-landing-page .
    docker run -p 8000:80 laravel-landing-page
    ```
15. Publicar aplicação no Render seguindo as instruções em https://render.com/docs/deploy-laravel-with-docker.

Passos para fazer o deploy no Render:
1. Crie uma conta no [Render](https://render.com/) se ainda não tiver uma.
2. Clique em "New" e selecione "Web Service".
3. Conecte seu repositório GitHub/GitLab onde o projeto está hospedado.
4. Configure as seguintes opções:
   - **Environment**: Docker
   - **Build Command**: `docker build -t laravel-landing-page .`
   - **Start Command**: `docker run -p 80:80 laravel-landing-page`
   - **Instance Type**: Escolha conforme sua necessidade (Free, Starter, etc.)
   - **Region**: Escolha a região mais próxima de seus usuários.

