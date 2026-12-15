# Harshitha K · Web programming lab

1. Open index.html and bio.html for the résumé and printable bio-data.
2. Open register.html for the workshop registration demo. jQuery posts to api/register.php, which validates the fields and returns JSON for a printable slip. No database is used.

Run locally with PHP 8 from the repository root using `php -S localhost:8000` and visit http://localhost:8000/. Opening the HTML directly will not run PHP.

Vercel uses the community vercel-php runtime configured in vercel.json. jQuery 3.7.1 is bundled locally under the MIT license.
