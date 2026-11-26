# Amar Dokan - Project Decisions

## Stack
- HTML5
- CSS3
- Vanilla JavaScript
- Bootstrap 5
- PHP 8+
- MySQL 8
- PDO
- Composer
- JWT
- Git

## Architecture
- Frontend and backend are separated.
- Backend exposes REST APIs.
- MVC-style organization.
- Database access uses PDO.
- Environment secrets are stored in .env.

## Business Rules
- Guests can view retail prices.
- Customers can buy at retail price.
- Retailers must be approved before wholesale access.
- Admin manages products, prices, inventory and orders.
- Backend validates all prices, quantities and permissions.

## API
- Prefix: /api/v1
- Response format: JSON

## Git
- Commit completed tasks.
- Do not commit .env.
- No architecture changes without approval.