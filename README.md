# Airbox Laravel example

Send a WhatsApp message with [Airbox](https://github.com/airboxhq) from a Laravel route: one call to the Airbox API,
which sends WhatsApp and Instagram messages through one REST API.

## Run it

1. Get a test key: sign up at https://crm.fintelligence.kz/register/integrator. A test key sends to a simulator, so
   nothing reaches a real phone.
2. Install and set up the app:

   ```bash
   composer install
   cp .env.example .env
   php artisan key:generate
   touch database/database.sqlite && php artisan migrate
   ```

3. Put your key in `.env`:

   ```dotenv
   WHATSAPP_API_KEY=your-test-key
   ```

4. Start the server:

   ```bash
   php artisan serve
   ```

Then send a message:

```bash
curl -X POST http://localhost:8000/send-text
```

The route is in `routes/web.php`. It calls the `Airbox` facade from
[airboxhq/airbox-laravel](https://github.com/airboxhq/airbox-laravel).

## License

MIT
