
cd /var/www/eventquote-api.techenablers.info/code
pull 

dc -f  docker-compose.npm.yml up 


de code_laravel-vue-boilerplate1_1

bash cache.sh 

composer require symfony/mailgun-mailer symfony/http-client


<!-- for node modules hit this command instead of npm install -->
 npm install --legacy-peer-deps
 

 php artisan db:seed --class=UserSeeder
packages used 

npm install vue3-toastify --legacy-peer-deps

## Stripe wallet and movie payments

Add the following server-side values to `.env` before accepting payments:

```dotenv
STRIPE_SECRET=sk_test_...
STRIPE_WEBHOOK_SECRET=whsec_...
STRIPE_CURRENCY=pkr
MOVIE_RENTAL_PRICE=50
STRIPE_MINIMUM_CHARGE=150
```

Run `php artisan migrate` to create the wallet transaction ledger. Configure a Stripe webhook for
`checkout.session.completed` at `https://your-domain.example/api/payments/stripe/webhook` and set
its signing secret as `STRIPE_WEBHOOK_SECRET`. For local development, Stripe CLI can forward events
to `http://localhost:8000/api/payments/stripe/webhook`. Wallet top-ups and movie rentals use Stripe
Checkout; successful payments are recorded by the signed webhook and verified again when the
customer returns to the site. Keep the Stripe secret and webhook secret out of client-side code.
Movies marked `Free` remain playable without a purchase; other movies require library ownership,
and their rental price is managed by an administrator under Site Settings. The price applies to
paid movies and series, including wallet and card purchases. Until it is saved there,
`MOVIE_RENTAL_PRICE` supplies the default. Existing Stripe checkout sessions retain their original
price if the setting changes.
Stripe may reject charges that convert to less than USD 0.50. With the default Rs 50 rental price,
the checkout charges the configured `STRIPE_MINIMUM_CHARGE` (Rs 150 by default), applies Rs 50 to
the movie purchase, and credits the remainder to the user's wallet. Wallet top-ups must also meet
this configured minimum. Adjust `STRIPE_MINIMUM_CHARGE` if Stripe's minimum for your account or
currency requires a different amount.
The checkout page currently processes card payments through Stripe. JazzCash and EasyPaisa are
shown as selectable options but require their merchant API credentials and provider integrations
before they can process payments.
On successful payment, movie ownership is recorded in `user_movies`, the wallet balance is stored
in `user_wallets`, and each ledger entry is written to `wallet_transactions` with a `wallet_id`
reference to its wallet.

Administrators can change the wallet support WhatsApp number under Site Settings. Enter the
international number as 7 to 15 digits, including the country code and without `+` or a leading
zero. The existing wallet contact number remains in use until an administrator saves a new one.

## Latest movie positions

Run `php artisan migrate` before using position locks. In the admin Latest Movies ordering page,
move an active movie to a position and select **Lock**. Other movies skip locked positions when
added or reordered; unlock a movie before moving it. Positions count only active movies, matching
the storefront. Deactivating a movie removes its lock. If removal or deactivation leaves too few
active movies to keep every locked position, affected locks move to the last available positions.
