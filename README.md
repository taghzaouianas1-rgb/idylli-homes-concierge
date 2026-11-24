# Idylli Homes Guest Concierge

A small, clean PHP demo for the guest concierge. The interface is built with HTML, CSS, and vanilla JavaScript; `api.php` serves property facts and records demo requests to a local JSON file.

## Run it locally

1. Install PHP 8.1 or newer.
2. Open a terminal in this folder.
3. Run `php -S localhost:8000`.
4. Visit <http://localhost:8000>.

The API writes support requests to `data/requests.json`. The demo uses example property information and a simple keyword matcher. It does not connect to an AI provider, send notifications, or contact the Idylli team. Replace the example facts and support details before showing it as a live service.

## Files

- `index.html` — guest concierge page
- `style.css` — responsive styling
- `app.js` — browser interaction and API calls
- `api.php` — property FAQ and request endpoint
- `data/requests.json` — local demo request log

## GitHub

Create a private repository named `idylli-homes-concierge`, then upload these project files. Do not commit guest information or production credentials.
