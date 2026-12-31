# Daymark

![CI](https://github.com/lamija02/web-lab13-countries/actions/workflows/ci.yml/badge.svg)

A small PHP app that searches public holidays. The browser calls our own `/api/holidays.php` endpoint; that endpoint calls Nager.Date and returns a compact JSON response.

## Run locally

Requirements: PHP 8.3+, Composer 2, and the PHP JSON extension.

```sh
composer install
php -S 127.0.0.1:8080 -t public
```

Open <http://127.0.0.1:8080>, enter a two-letter country code such as `BA`, and choose a year. Example endpoint:

```text
/api/holidays.php?country=BA&year=2026
```

Run the unit tests with:

```sh
vendor/bin/phpunit
```

The tests cover a normal holiday response and empty or malformed rows. They test the pure summary function and never call the live API.

## CI and deployment

GitHub Actions runs PHP syntax checks and PHPUnit on each push to `main` and on pull requests. Render can deploy this repository with the included Dockerfile. Create a **Web Service** from the GitHub repository, select **Docker**, use branch `main`, and set **Auto-Deploy** to **After CI Checks Pass**. The container listens on Render's `PORT` value.

After creating the service, replace the badge URL above with the real GitHub owner, then add the live HTTPS URL below and push the README change:

```text
Live app: https://<your-service>.onrender.com
Health:   https://<your-service>.onrender.com/api/health.php
```

The health endpoint returns the running commit when Render provides `RENDER_GIT_COMMIT`.

## CI deployment gate proof

The workflow status for each revision is the deployment gate. To record the red run required by the lab, temporarily change an expected test value, push, and copy that failed Actions run URL here. Restore the expected value and push again; the green run can then deploy the corrected commit.

Red run (not deployed): [failed CI run](https://github.com/lamija02/web-lab13-countries/actions/runs/52981781659)

Nager.Date provides the public holiday data without an API key. Never commit `.env`, API keys, or passwords.
