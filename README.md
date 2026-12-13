# Airbox Laravel example

Send and receive WhatsApp and Instagram messages with [Airbox](https://airboxhq.dev) from a Laravel route: one REST API for both. The example sends on WhatsApp. To send on Instagram, set `channel` to `instagram` and `to` to the `from` of the customer's message.

## Run it

1. Get a test key: sign up at [app.airboxhq.dev/signup](https://app.airboxhq.dev/signup). A test key sends to a simulator, so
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
   AIRBOX_API_KEY=your-test-key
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

## Receive webhooks

Customers' replies come to `/airbox/webhook`. On the Webhook page of your Airbox account set `https://<your-host>/airbox/webhook`, then copy the signing secret into `AIRBOX_WEBHOOK_SECRET` in `.env`. The package registers the route itself and fires a `MessageReceived` event. `app/Listeners/ReplyToCustomer.php` listens for it and replies.

On your computer, with no public address: run `php artisan serve`, then in another terminal:

```bash
npx -y @airboxhq/cli webhooks listen --forward-to http://localhost:8000/airbox/webhook
```

It forwards your workspace's test events, signed as Airbox signs them, and saves the listen secret as `AIRBOX_WEBHOOK_SECRET` in `.env`.

## Docs

The [docs](https://airboxhq.dev/docs) cover every call, and [llms-full.txt](https://airboxhq.dev/llms-full.txt) gives a coding agent the whole API in one file.

## License

MIT
