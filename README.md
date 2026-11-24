# Idylli Homes Guest Concierge

A small, clean PHP demo for the guest concierge. The interface is built with HTML, CSS, and vanilla JavaScript; `api.php` serves property facts and records demo requests to a local JSON file.

## Preview it (no setup)

Open this folder and double-click `index.html`. The page and sample concierge answers work without PHP. In this preview mode, support requests are saved only in this browser and are not sent to staff.

## Run with PHP

Use PHP 8.1 or newer if you want requests recorded in `data/requests.json` instead of the browser. PHP must be installed and available as the `php` command.

1. Double-click `start-demo.bat`, or run `php -S 127.0.0.1:8000` in a terminal opened in this folder.
2. While that server window is open, visit <http://127.0.0.1:8000>.

The localhost address is only valid while the local PHP server is running. This project uses example property information and a simple keyword matcher. It does not connect to an AI provider, send notifications, or contact the Idylli team. Replace the example facts and support details before showing it as a live service.

## Files

- `index.html` — guest concierge page
- `style.css` — responsive styling
- `app.js` — browser interaction and API calls
- `api.php` — property FAQ and request endpoint
- `data/requests.json` — local demo request log

## GitHub

Create a private repository named `idylli-homes-concierge`, then upload these project files. Do not commit guest information or production credentials.
