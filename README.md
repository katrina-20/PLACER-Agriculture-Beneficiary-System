# PLACER Agriculture Beneficiary System

Laravel application for beneficiary registration, farm information, assistance inventory, and distribution monitoring for the Municipality of Placer.

## Run locally

From this folder in PowerShell:

```powershell
php artisan serve
```

Open `http://127.0.0.1:8000` in a browser. This starter setup uses Laravel's local SQLite database at `database/database.sqlite`, so XAMPP is not required to run it.

## Demo sign-in

- Administrator: `admin@placer.gov.ph` / `admin123`
- Barangay Secretary (San Isidro): `user@placer.gov.ph` / `user123`

These are local demo accounts. Change their passwords before using any real beneficiary data.

## Database

The Laravel models, migrations, and seed data live in `app/Models`, `database/migrations`, and `database/seeders`. To recreate the local demo database and its sample data:

```powershell
php artisan migrate:fresh --seed
```

`migrate:fresh` removes and recreates tables in the currently configured database. Do not run it after entering real records unless you intend to erase them.

To use XAMPP MySQL instead of SQLite, first start MySQL in XAMPP and create an empty database named `placer_agriculture` in phpMyAdmin. Set the `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD` values in `.env`, then run:

```powershell
php artisan config:clear
php artisan migrate --seed
```

The sample seed data will be created in MySQL; existing SQLite records are not copied automatically.
