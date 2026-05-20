# Digital Coupon Organizer — MongoDB Schema

This application uses **MongoDB** as the primary database via `mongodb/laravel-mongodb` and Eloquent-style models.

## Database

| Setting | Default |
|---------|---------|
| Database name | `digital_coupon_organizer` |
| Host | `127.0.0.1` |
| Port | `27017` |

Configure in `.env`:

```env
DB_CONNECTION=mongodb
DB_HOST=127.0.0.1
DB_PORT=27017
DB_DATABASE=digital_coupon_organizer
```

## Collections

### `users`

Session-based authentication. One user owns many coupons.

| Field | Type | Description |
|-------|------|-------------|
| `_id` | ObjectId | Primary key |
| `name` | string | Display name |
| `email` | string | Unique login email |
| `password` | string | Bcrypt hashed |
| `phone` | string | Optional |
| `bio` | string | Optional profile bio |
| `avatar` | string | Path under `storage/app/public/avatars` |
| `theme` | string | `light` or `dark` |
| `notifications_enabled` | boolean | Dashboard expiry alerts |
| `remember_token` | string | Optional “remember me” |
| `created_at` | datetime | Auto timestamp |
| `updated_at` | datetime | Auto timestamp |

### `coupons`

Core collection for discount coupons (scoped per user via `user_id`).

| Field | Type | Description |
|-------|------|-------------|
| `_id` | ObjectId | Primary key |
| `user_id` | string | Owner user `_id` |
| `title` | string | Coupon title |
| `code` | string | Coupon / promo code |
| `brand` | string | Store or brand name |
| `category` | string | Food, Fashion, Electronics, Travel, Entertainment, Grocery |
| `expiry_date` | date | Expiration date |
| `description` | string | Optional notes |
| `image` | string | Path under `storage/app/public/coupons` |
| `discount_percentage` | float | 1–100 |
| `status` | string | `active` or `expired` (auto-synced from `expiry_date`) |
| `created_at` | datetime | Auto timestamp |
| `updated_at` | datetime | Auto timestamp |

**Status logic:** `Coupon::resolveStatus()` sets `expired` when `expiry_date` is before today; otherwise `active`. Sync runs on dashboard load and listing.

### `categories`

Reference metadata seeded from `config/coupon.php`.

| Field | Type | Description |
|-------|------|-------------|
| `_id` | ObjectId | Primary key |
| `name` | string | Category name |
| `slug` | string | URL-friendly slug |
| `icon` | string | Bootstrap Icons class |
| `color` | string | Hex accent color |
| `gradient` | string | CSS gradient for UI cards |
| `description` | string | Short label |
| `created_at` | datetime | Auto timestamp |
| `updated_at` | datetime | Auto timestamp |

## Seed categories

```bash
php artisan db:seed --class=CategorySeeder
```

## File storage

Coupon images and avatars are stored on the `public` disk:

```bash
php artisan storage:link
```

## REST API (session auth)

| Method | Endpoint | Action |
|--------|----------|--------|
| GET | `/api/v1/coupons` | List user coupons |
| POST | `/api/v1/coupons` | Create coupon |
| PUT | `/api/v1/coupons/{coupon}` | Update coupon |
| DELETE | `/api/v1/coupons/{coupon}` | Delete coupon |
| GET | `/api/v1/coupons/category/{category}` | Filter by category |

Requires an active browser session (login first).

## Requirements

- PHP 8.2+ with **mongodb** extension
- MongoDB Server 4.4+ running locally or remotely
