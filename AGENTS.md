# AGENTS.md

Airbox Laravel example: send and receive WhatsApp and Instagram messages from a Laravel route. Airbox is one REST API for WhatsApp and Instagram messages, on Meta's official API.

## Run it

1. Install and set up the app:

   ```bash
   composer install
   cp .env.example .env
   php artisan key:generate
   touch database/database.sqlite && php artisan migrate
   ```

2. Put a test key in `AIRBOX_API_KEY`, in `.env`. A test key starts with `abx_test_`, and a person gets one at https://app.airboxhq.dev/signup. Never commit a key or print it.

3. Start the server:

   ```bash
   php artisan serve
   ```

4. Send a message:

   ```bash
   curl -X POST http://localhost:8000/send-text
   ```

## Webhooks

Replies and statuses come to `/airbox/webhook` as signed events. `AIRBOX_WEBHOOK_SECRET`, in `.env`, holds the signing secret from the Webhook page of the Airbox account. Keep the signature check, so a forged event is never handled.

## The simulator

A test key sends on the simulator: a message passes the same checks as a live one, and nothing reaches a customer or Meta. `POST /v1/test/inbound` writes as a customer, and its `message.received` event comes to the webhook. A live key starts with `abx_live_` and sends for real, so use one only when the person asks.

## Code

- `routes/web.php`: the route that sends, through the `Airbox` facade of airboxhq/airbox-laravel.
- `app/Listeners/ReplyToCustomer.php`: replies to each `MessageReceived` event.

## More

- Set Airbox up in another project: https://airboxhq.dev/agent-setup/SKILL.md
- The docs: https://airboxhq.dev/docs
- For agents: https://airboxhq.dev/llms.txt indexes the docs, and https://airboxhq.dev/llms-full.txt holds them in one file.
