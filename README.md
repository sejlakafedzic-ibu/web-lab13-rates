# Euro converter

![CI](https://github.com/sejlakafedzic-ibu/web-lab13-rates/actions/workflows/ci.yml/badge.svg)

**Live app** [https://web-lab13-rates.onrender.com](https://web-lab13-rates.onrender.com)

Convert euros to USD, GBP, CHF, JPY or TRY. The page calls
`GET /api/convert.php?amount=100&to=USD`. PHP fetches the latest EUR rates
from Frankfurter and returns the converted amount, currency, rate and date.

## Run locally

Use PHP 8.2+ and Composer.

```sh
composer install
composer test
php -S localhost:8000 -t public
```

Open http://localhost:8000. The unit tests use sample data and run offline.

## Deployment

GitHub Actions checks PHP syntax and runs PHPUnit on pushes to main and pull requests.
The Dockerfile serves public/ with PHP 8.3 and Apache.
Check the deployed commit at `/api/health.php`.

## Red run (not deployed)

Pending CI deployment check.
