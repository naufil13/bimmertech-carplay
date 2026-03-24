# BimmerTech CarPlay MMI — Software Update Portal

A Symfony app that lets customers find the correct firmware for their CarPlay / Android Auto MMI device, and lets BimmerTech staff manage firmware versions through an admin panel.

---

## Requirements

- PHP 8.1+
- Composer
- MySQL or MariaDB
- PHP extensions: `pdo`, `pdo_mysql`, `intl`, `mbstring`, `xml`

---

## Installation

**1. Install dependencies**
```bash
composer install
composer require symfony/security-csrf
```

**2. Configure the database**

Edit `.env` and set your database credentials:
```
DATABASE_URL="mysql://root:@127.0.0.1:3306/bimmertech_carplay?serverVersion=8.0&charset=utf8mb4"
```

**3. Set up the database**
```bash
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate
php bin/console doctrine:fixtures:load
php bin/console cache:clear
```

**4. Start the server**
```bash
php -S localhost:8000 -t public/
```

---

## Pages

| Page | URL |
|---|---|
| Customer download page | http://localhost:8000 |
| Admin panel | http://localhost:8000/admin |

---

## Product Info

The MMI unit comes in three hardware types, two generations, and two chip variants:

| | Options |
|---|---|
| Hardware type | CIC, NBT, EVO |
| Generation | Standard, LCI (facelift) |
| Chip variant | ST, GD |

Each combination requires different firmware. The customer enters their **Software Version** and **HW Version** from MMI Settings → System → System/firmware version, and the app returns the correct download link.

**Latest versions:** Standard → `v3.3.7` · LCI → `v3.4.4`

---

## Admin Panel

Go to `/admin` to add, edit, or delete firmware versions.

### Key fields

| Field | Description |
|---|---|
| Product name | E.g. `MMI Prime CIC` |
| Software version | As shown in MMI, without leading `v`. E.g. `3.3.7.mmipri.c` |
| Hardware type | CIC, NBT, or EVO |
| LCI | Tick for LCI hardware, leave unticked for standard |
| ST / GD link | Google Drive folder URL for the respective chip firmware |
| Is latest | Tick for the current release. **Untick the previous latest entry for the same product.** |

### Adding a new release

1. Click **+ Add Version**
2. Add one entry per hardware type (CIC, NBT, EVO)
3. Tick **Is latest** on the new entries
4. Edit the previous latest entries and **untick Is latest**

---

## Test Records

| Software Version | HW Version | Result |
|---|---|---|
| `3.3.6.mmipri.c` | `CPAA_2023.01.01` | ST download link |
| `3.3.7.mmipri.c` | `CPAA_2023.01.01` | Up to date |
| `3.3.6.mmipri.b` | `CPAA_G_2023.01.01` | GD download link |
| `3.3.7.mmipri.b` | `CPAA_G_2023.01.01` | Up to date |
| `3.4.2.mmiprilci` | `B_C_2023.01.01` | ST download link (LCI CIC) |
| `3.4.4.mmiprilci` | `B_C_2023.01.01` | Up to date |
| `3.3.6.mmipri.c` | `INVALID` | Error |

---

## Troubleshooting

**Access denied on database** — check credentials in `.env`

**CSRF error on form submit** — run `composer require symfony/security-csrf`

**Migration syntax error** — ensure you are using the MySQL migration file (`INT AUTO_INCREMENT`, not `INTEGER AUTOINCREMENT`)

**Version not found** — version string or HW version pattern does not match the database; use the test records above to verify
