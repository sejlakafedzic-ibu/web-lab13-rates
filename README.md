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

[CI run #2](https://github.com/sejlakafedzic-ibu/web-lab13-rates/actions/runs/52732380510)
failed after I deliberately changed the expected result from 11.23 to 11.24
in commit `e0a2147`. With Render set to **After CI Checks Pass**, the
[health endpoint](https://web-lab13-rates.onrender.com/api/health.php)
still reported the previous commit `33bae87` after the failure.
