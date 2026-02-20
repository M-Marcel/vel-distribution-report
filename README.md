# Commission Report -- Company ABC

A commission report generator for Company ABC, an MLM company that sells handbags through a network of Distributors. When a Customer purchases through a referring Distributor, the Distributor earns a commission. The percentage depends on how many other Distributors they've referred.

This is a Laravel 12 app running on Sail (Docker), backed by MariaDB with an imported SQL dump of real company data.

---

## Setup

Clone and configure:

```bash
git clone <repo-url> backend-tsa
cd backend-tsa
cp .env.example .env
```

Set these in `.env` (they should already be correct in `.env.example`, but double-check):

```
DB_CONNECTION=mariadb
DB_DATABASE=nxm_assessment_2023
SESSION_DRIVER=file
CACHE_STORE=file
QUEUE_CONNECTION=sync
```

Install dependencies. If you don't have PHP/Composer locally, use the Docker one-liner:

```bash
# Option A: local Composer
composer install

# Option B: no local PHP needed
docker run --rm -v "$(pwd):/app" -w /app composer:latest composer install
```

Start the containers:

```bash
./vendor/bin/sail up -d
```

Wait a few seconds for MariaDB to become healthy, then create the database and import the dump:

```bash
./vendor/bin/sail exec mariadb mariadb -u sail -ppassword -e "CREATE DATABASE IF NOT EXISTS nxm_assessment_2023"
docker exec -i backend-tsa-mariadb-1 mariadb -u sail -ppassword nxm_assessment_2023 < nxm_assessment_2023.sql
```

Run migrations (for the cache and jobs tables -- the main tables come from the dump):

```bash
./vendor/bin/sail artisan migrate
```

Visit [http://localhost/commission-report](http://localhost/commission-report). You should see the report.

---

## Commission Logic

The rules are specific and a bit tricky, so here's the full breakdown.

**Who earns commission:**

- Commission is only earned when the **purchaser is a Customer** (`category_id = 2`).
- The earning Distributor is the purchaser's **referrer** (`users.referred_by`), but only if that referrer is a **Distributor** (`category_id = 1`).
- If the purchaser is NOT a Customer, or the referrer is NOT a Distributor: commission is **$0**.

**How the percentage is determined:**

"Referred Distributors" means the count of Distributors that the referrer has referred **as of the order date** (`enrolled_date <= order_date`). This is a point-in-time calculation, not a current count.

| Referred Distributors | Commission Rate |
|----------------------|-----------------|
| 0 -- 4               | 5%              |
| 5 -- 10              | 10%             |
| 11 -- 20             | 15%             |
| 21 -- 29             | 20%             |
| 30+                  | 30%             |

The commission amount = order total * rate.

---

## Verification Data

These five invoices can be used to verify the logic is correct:

| Invoice    | Expected Commission | Notes                          |
|------------|--------------------:|--------------------------------|
| ABC4170    |              $6.00  |                                |
| ABC6931    |             $37.20  |                                |
| ABC23352   |             $27.60  |                                |
| ABC3010    |              $0.00  | Referrer is not a Distributor  |
| ABC19323   |              $0.00  | Purchaser is not a Customer    |

---

## Architecture and Design Decisions

This section explains *why* the code is structured the way it is, not just what's in each folder.

### Project Structure

```
app/
├── Contracts/          # Interfaces for repositories and services
├── DTOs/               # Immutable data transfer objects
├── Enums/              # PHP 8.1 native enums (commission tiers, user categories)
├── Http/
│   ├── Controllers/    # Thin -- delegates to service, returns view
│   └── Requests/       # Form Request validation for filters
├── Models/             # Eloquent models (User, Order, OrderDetail)
├── Providers/          # Service provider bindings
├── Repositories/       # Query builder logic for the report
└── Services/           # Commission calculation and business rules
```

### Why Query Builder over Eloquent for the report

The commission query involves 4 JOINs and 2 correlated subqueries (one to resolve the referrer's category, one to count referred Distributors as of the order date). Trying to express this through Eloquent relationships would mean either N+1 queries or awkward `withCount` / subquery gymnastics that end up harder to read than the SQL itself.

I went with the query builder because it produces a single efficient query. This aligns with the general rule: use Eloquent for CRUD, use query builder (or a repository) when the query is complex enough to warrant it.

### Why the Repository pattern

This isn't a CRUD app. There's essentially one complex read operation: "give me all orders with their commission data." That query is complex enough that it deserves its own class rather than living in a service or (worse) a controller. The repository handles SQL construction and nothing else. The service layer stays clean -- it only deals with business logic.

### Why the Service layer sits between Controller and Repository

The repository returns raw database row objects. The service is where the actual commission rules live: is the purchaser a Customer? Is the referrer a Distributor? What tier does the referrer fall into? The service applies those rules and transforms rows into typed DTOs.

The separation matters because if commission rules change (new tiers, different eligibility criteria), you edit the service. The query doesn't change. And if the data source changes (different table structure, API instead of DB), you swap the repository. The rules don't change.

### Why DTOs instead of arrays

`CommissionReportRowDTO` makes it impossible to pass a malformed row to the view. You get type errors at the point of construction, not mysterious "undefined index" errors in a Blade template at render time. `CommissionReportFilterDTO` keeps request-layer details out of the service -- the service doesn't know or care that the data came from an HTTP request.

### Why CommissionCalculator is its own service

The tier logic (referred count to percentage to dollar amount) is pure math. Zero database dependencies. Pulling it out into its own class means it's trivially unit-testable -- the 50 unit tests covering all tier boundaries and edge cases run in about 0.2 seconds, no database required.

### Why interfaces/contracts

Not for abstraction theater. For testability. You can swap `CommissionReportRepositoryInterface` with a fake in tests without touching the database. The bindings are in `AppServiceProvider`, one place to see what's wired to what.

### Why the User model is NOT Authenticatable

The `users` table in the dump has no email, no password, no `remember_token`. These aren't application users -- they're referral/enrollment records (Distributors and Customers). Extending `Authenticatable` would be lying about what the model represents. The model only has what the data actually supports: relationships, category casting, and scopes.

### Why we deleted the default users migration

Laravel ships with a `create_users_table` migration. The SQL dump already creates the `users` table with its own schema. Running both would conflict. I deleted the default migration and kept only the cache and jobs table migrations, since those don't exist in the dump.

### Why SESSION_DRIVER=file

The deleted default migrations also included the `sessions` table. No sessions table means you can't use `SESSION_DRIVER=database`. The file driver works fine for this use case -- there's no authentication, no session-heavy features, just a report page with optional filters.

### Why DatabaseTransactions in feature tests

The test database is the real imported data. We don't use factories or seeders -- the dump *is* the dataset. `DatabaseTransactions` rolls back after each test so no test mutates the data for the next one. This means tests run against real data, which is exactly what you want for a report that needs to match specific expected values.

---

## Running Tests and Quality Checks

Full test suite (67 tests):

```bash
./vendor/bin/sail pest
```

Static analysis (PHPStan level 5, 0 errors):

```bash
./vendor/bin/sail exec laravel.test ./vendor/bin/phpstan analyse
```

Code style check (Pint, PSR-12 + Laravel preset):

```bash
./vendor/bin/sail exec laravel.test ./vendor/bin/pint --test
```
