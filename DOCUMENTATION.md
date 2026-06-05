# SubTracker - Subscription Management System

## Project Topic

SubTracker is a web-based subscription tracker that helps users manage recurring expenses. It solves subscription sprawl by tracking Netflix, Spotify, Adobe subscriptions and linking them to actual bank transactions, giving users full visibility of monthly spending.

**Problem:** Users lose track of subscriptions and don't know total monthly charges
**Solution:** Central tracking of subscriptions + bank accounts + transactions with admin oversight

---

## Project Setup (Developer)

### Technologies
- **PHP 8.5.3** + **Laravel 12.53.0** (framework)
- **MySQL Database** (managed via DataGrip)
- **Composer** (PHP dependencies)
- **Node.js + npm** (frontend)
- **DataGrip** (database IDE)

### Installation

1. **Copy project folder** to your machine from its current location

2. **Open terminal/PowerShell** in project directory:
   ```bash
   composer install
   npm install
   php artisan key:generate
   ```

3. **Setup environment:**
   ```bash
   copy .env.example .env
   ```

4. **Configure database in `.env`:**
   ```ini
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=subtracker
   DB_USERNAME=root
   DB_PASSWORD=your_password
   ```

5. **Create database via DataGrip:**
   - Open DataGrip
   - Create connection to localhost:3306
   - Execute: `CREATE DATABASE subtracker;`

6. **Run migrations and seed:**
   ```bash
   php artisan migrate
   php artisan db:seed
   ```

7. **Start server:**
   ```bash
   php artisan serve
   ```
   Access: `http://localhost:8000`

**Test Credentials:**
- Admin: `admin@example.com` / `password123`
- User: `user@example.com` / `password123`

---

## Project Setup (User)

Web application - just open `http://localhost:8000` and login with test credentials above.

---

## User Manual

### System Overview

Three core resources connected by user relationships:
- **Subscriptions** - Netflix, Spotify, etc. (user owns)
- **Bank Accounts** - Checking, Savings, etc. (user owns)
- **Transactions** - Individual charges linked to subscriptions/accounts (user owns)

### User Roles

**Regular User:**
- ✅ Create, read, update, delete own subscriptions
- ✅ Manage own bank accounts and transactions
- ❌ Cannot access other users' data or admin panel

**Administrator:**
- ✅ View all users' subscriptions, transactions, bank accounts
- ✅ Manage user accounts (edit, delete)
- ❌ Cannot directly edit user data (view only)

### Quick Workflows

**Add Subscription:**
Click "My Subscriptions" → "Add" → Fill form (Name, Cost, Renewal Date, Period, Status, Category) → Save

**Record Transaction:**
Click "Transactions" → "Add" → Fill form (Date, Amount, Description, optionally link Subscription/Bank Account) → Save

**View Bank Account Details:**
Click "Bank Accounts" → "View" on account → See all linked transactions

**Admin: View All Data:**
Click "All Subscriptions", "All Transactions", "All Bank Accounts", or "Users" (nav)

---

## CRUD Documentation: Transactions

**Relationships:** Transactions depend on User, and optionally on Subscription and BankAccount

### CREATE - Add Transaction

**Access:** Transactions → "Add Transaction"

**Form Fields:**
| Field | Type | Required | Validation |
|-------|------|----------|-----------|
| Date | Date | ✅ | Must be valid date |
| Amount | Number | ✅ | Must be > 0 |
| Description | Text | ✅ | Max 255 chars |
| Subscription | Dropdown | ❌ | Must exist (if provided) |
| Bank Account | Dropdown | ❌ | Must exist (if provided) |

**Validation (Client + Server):** Amount must be positive, date valid, all required fields filled, linked resources must exist and belong to user.

### READ - View Transactions

**Access:** Transactions (users see only their own, admins see all)

**Features:** Pagination (15/page), sortable by date/amount, searchable by description

**Admin View** `/admin/transactions`: Shows user name for each transaction

### UPDATE & DELETE

**Edit:** Click transaction → Edit → Modify fields → Update

**Delete:** Click transaction → Delete (sets subscription/account links to null)

**Permissions:** Users can only edit/delete their own; admins view-only

---

## CRUD: Subscriptions & Bank Accounts

### Subscriptions (User owns)

**CREATE:** My Subscriptions → Add → Name, Cost, Renewal Date, Period, Status, Category → Save

**READ:** My Subscriptions list (users see own only, admins see all)

**UPDATE/DELETE:** Click subscription → Edit/Delete (users can modify own only)

### Bank Accounts (User owns)

**CREATE:** Bank Accounts → Add → Account Name → Save

**READ:** Bank Accounts list with transaction count per account. Click View to see all transactions in that account.

**UPDATE/DELETE:** Click account → Edit name / Delete (cascades to delete transactions)

---

## Unauthenticated User Access

**Can:**
- View home page
- Access login/register forms
- Create account via registration

**Cannot:**
- View any subscriptions, transactions, or accounts
- Create, edit, or delete any data
- Access admin panel

**Behavior:** Accessing protected routes redirects to login page. After login, user returns to original page.

---

## Admin Features

**Access:** `/admin/subscriptions`, `/admin/transactions`, `/admin/bank-accounts`, `/admin/users`

- **All Subscriptions:** View all user subscriptions in table with user names
- **All Transactions:** See all transactions from all users
- **All Bank Accounts:** View all accounts with transaction count
- **Users:** Manage all users - edit name/email/role, delete accounts (cascades to delete their data)

**Note:** Admins can view but not edit user data directly

---

## Data & Architecture

**Stored Data:**
- Users (ID, Name, Email, Password-hashed, Role)
- Subscriptions (Name, Cost, Renewal Date, Period, Status, Category, User ID)
- Bank Accounts (Name, User ID, Transactions)
- Transactions (Amount, Date, Description, linked to Subscription & Account optionally)

**Relationships:** User has many Subscriptions/Accounts/Transactions. Transactions optionally link to Subscription/Account.

**Privacy:** Users see only their data. Admins see all. Deleted user cascades to delete all their data.

**Responsive:** Mobile (<768px), Tablet (768-991px), Desktop (≥992px)

---

## Key Mechanisms

**Form Submission:** User fills form → Client validates → Server validates → Saves to DB or shows errors with preserved data

**Authorization:** Auth check (logged in?) → Ownership check (owns this data?) → If fails, show 403 error

**Filtering:** Users can search by name, filter by status/category, sort by cost/date in tables

**Role-based UI:** Navbar shows different links for users vs admins

---

## Future Enhancements (v2.0)

**Planned Features:**
1. CSV import from bank statements
2. Email notifications for renewals
3. Spending analytics & charts
4. Subscription recommendations
5. Payment integration (Stripe)
6. Mobile app (iOS/Android)
7. Family account sharing
8. Budgeting tools by category
9. Team/organization management
10. Dark mode

**Current Limitations:**
- SQLite limited to ~10k users (needs MySQL for scaling)
- No email notifications
- No charts/analytics dashboard
- No payment processing
- No automatic subscription detection

## Recommendations

Para entregar el proyecto:
- ZIP la carpeta completa del proyecto
- Incluye esta documentación
- Proporciona el archivo para que se copie y se siga el setup anterior
- No requiere GitHub, solo copiar la carpeta

| Problem | Cause | Solution |
|---------|-------|----------|
| "Page Expired" on login | Session config wrong | Set `SESSION_DRIVER=file` in `.env` |
| Migrations fail | Database already has tables | Run `php artisan migrate:reset` |
| Foreign key errors | Can't delete parent with children | Delete child records first |
| Factory data not English | Faker locale wrong | Set `APP_FAKER_LOCALE=en_US` |
| Navbar links missing | Cache not cleared | Run `php artisan view:clear` |

---

## Project Questions & Answers

### Grade 3.0 Questions

**1. Describe how the HTTP protocol works.**
HTTP is a request-response protocol. Client (browser) sends an HTTP request to server. Server processes request and sends back an HTTP response. Connection closes after response. It's stateless (each request is independent).

**2. What is the difference between HTTP and HTTPS?**
HTTP sends data in plain text (unsecure). HTTPS encrypts data using SSL/TLS certificates (secure). HTTPS prevents man-in-the-middle attacks and is required for sensitive operations like login/payments.

**3. How is an HTTP request constructed?**
Request line: `GET /subscription HTTP/1.1`
Headers: `Host: localhost:8000`, `Content-Type: application/json`
Empty line
Optional body (for POST/PUT requests)

**4. How is an HTTP response constructed?**
Status line: `HTTP/1.1 200 OK`
Headers: `Content-Type: text/html`, `Content-Length: 1234`
Empty line
Response body (HTML, JSON, etc.)

**5. How are HTTP requests handled in a Laravel project?**
1. Request hits `public/index.php`
2. Laravel kernel processes middleware
3. Router matches URL to route
4. Controller method executes
5. Response is sent back through middleware again
6. Browser receives response

**6. What are the HTTP methods?**
- GET: Retrieve data
- POST: Create/submit data
- PUT/PATCH: Update data
- DELETE: Remove data
- HEAD: Like GET but no body
- OPTIONS: Describe communication options

**7. What are the HTTP response codes?**
- 200: OK (success)
- 201: Created
- 400: Bad Request
- 403: Forbidden
- 404: Not Found
- 500: Server Error

**8. What are the HTTP headers?**
Metadata sent with request/response. Examples:
- `Content-Type: application/json` (type of data)
- `Authorization: Bearer token` (authentication)
- `Set-Cookie: sessionid=123` (session data)

**9. Which HTTP methods does HTML support by default?**
Only GET and POST. Forms can only use `method="GET"` or `method="POST"`.

**10. How to handle other HTTP methods in Laravel not supported by HTML?**
Use `@method('PUT')` or `@method('DELETE')` in Blade forms. Laravel spoofs the method via hidden `_method` field. In SubTracker, we use this for UPDATE and DELETE operations.

**11. What tools for debugging/testing web apps (UI)?**
- Browser DevTools (Chrome/Firefox/Safari)
- Screenshots and visual inspection
- User testing
- Lighthouse (performance testing)

**12. What tools for HTTP requests/JavaScript debugging?**
- Postman (send HTTP requests)
- Insomnia (API testing)
- Browser DevTools Network tab (inspect requests)
- curl command line
- JavaScript console (for frontend errors)

**13. What tools for database debugging?**
- DataGrip (database IDE) - used in this project
- phpMyAdmin (web interface for MySQL)
- Laravel Tinker (`php artisan tinker`)
- Database logs in Laravel

**14. Describe the path after typing page address and pressing enter.**
1. Browser sends GET request to server
2. Laravel kernel receives request
3. Route matches URL (e.g., `/subscription`)
4. SubscriptionController@index method executes
5. Controller queries database using Eloquent
6. View (Blade template) is rendered with data
7. HTML response sent to browser
8. Browser parses HTML and renders page

**15. Describe path after clicking "add"/"delete"/"edit" button.**
1. Form submission via POST (add/edit) or DELETE (delete)
2. Laravel receives request with form data
3. Route passes to appropriate controller method (store/update/destroy)
4. Server validates data (validation rules checked)
5. If valid: data saved/updated/deleted in database, redirect with success message
6. If invalid: redirect back with error messages and old data
7. Browser receives redirect and loads new page

**16. What is the difference between GET and POST?**
- GET: Data in URL, visible, limited size (typically ~2KB), idempotent (safe to repeat), used for retrieving data
- POST: Data in request body, hidden, large size allowed, not idempotent (repeating creates duplicates), used for creating/modifying data

**17. What do we use individual HTTP methods for?**
- GET: Retrieve/read data (safe, no side effects)
- POST: Create new resource (side effects, not idempotent)
- PUT/PATCH: Update existing resource (idempotent)
- DELETE: Remove resource

**18. How does frontend validation work?**
HTML5 validation attributes: `required`, `type="email"`, `min="0.01"`, `max="255"`
JavaScript prevents form submission if validation fails
User sees error immediately (better UX)
**Important:** Frontend validation is not secure (user can bypass with DevTools)

**19. How does Laravel server-side validation work?**
In controller: `$validated = $request->validate(['field' => 'rule1|rule2'])`
If validation fails: redirects back with error messages in `$errors` variable
In Blade view: `@error('field') {{ $message }} @enderror` shows errors
**Secure:** Cannot be bypassed by client

**20. What are migrations and how to create them?**
Migrations are version-controlled database schema changes. Create with `php artisan make:migration create_subscriptions_table`
In SubTracker, migrations create tables: users, subscriptions, transactions, bank_accounts with foreign keys and constraints

**21. What are seeders and how to create them?**
Seeders populate database with test/initial data. Create with `php artisan make:seeder UserSeeder`
In SubTracker, UserSeeder creates test admin/user accounts and sample subscriptions/transactions for testing

**22. What are controllers and how to create them?**
Controllers handle request logic. Create with `php artisan make:controller SubscriptionController`
In SubTracker: SubscriptionController, TransactionController, BankAccountController handle CRUD operations, validation, authorization

**23. What are models and how to create them?**
Models represent database tables and handle data. Create with `php artisan make:model Subscription`
In SubTracker: User, Subscription, Transaction, BankAccount models with relationships defined

**24. What are views and how to create them?**
Views are Blade templates that render HTML. Create in `resources/views/`
In SubTracker: subscriptions/index.blade.php, transactions/create.blade.php, etc. display data and forms

**25. What is routing and how to create it?**
Routes map URLs to controller methods. Define in `routes/web.php`
In SubTracker: `Route::resource('subscription', SubscriptionController::class)` creates 7 RESTful routes

**26. How can a route be secured so only admin can access?**
Using middleware: `Route::middleware(['auth', 'admin'])->group(function() { ... })`
In SubTracker: `/admin/*` routes protected with `AdminMiddleware` that checks `Auth::user()->role === 'admin'`

**27. What is CSRF Token and why required?**
CSRF (Cross-Site Request Forgery) token prevents malicious sites from making requests on user's behalf
Laravel generates unique token per session: `@csrf` in forms
Server validates token before processing POST/PUT/DELETE requests
In SubTracker: All forms include CSRF token

**28. How to display variables in Blade (XSS protection)?**
- `{{ $variable }}` - echoes and escapes HTML (safe from XSS)
- `{!! $variable !!}` - echoes without escaping (UNSAFE - only for trusted content)
- Blade automatically uses `htmlspecialchars()` to prevent XSS attacks

**29. Difference between Eloquent ORM and Query Builder?**
- Eloquent ORM: Object-oriented, models with relationships. `$user->subscriptions->first()`
- Query Builder: Lower-level, array-based. `DB::table('subscriptions')->where(...)->first()`
In SubTracker: We use Eloquent ORM exclusively (models + relationships)

**30. What is .env file for? Why not in repository?**
- Stores sensitive data: database credentials, API keys, environment-specific config
- Should NOT be committed to GitHub because:
  - Exposes passwords and secrets
  - Different per machine (local vs production settings)
  - Security risk if leaked
- Solution: Commit `.env.example` (template), add `.env` to `.gitignore`

**31. Where to find application logs?**
- Laravel logs: `storage/logs/`
- Log file: `storage/logs/laravel.log`
- View with: `tail -f storage/logs/laravel.log` (terminal)
- Configure channel in `config/logging.php`

**32. HTTP is stateless – how does Laravel remember logged-in user?**
Via sessions:
1. User logs in, Laravel creates session ID
2. Session stored on server (file/database)
3. Session ID sent to browser as cookie
4. Browser sends cookie with each request
5. Laravel validates session on each request
6. `Auth::user()` retrieves user from session/database

**33. How should passwords be stored? What mechanism?**
- Never store plain text!
- Use bcrypt hashing: Laravel's `Hash::make($password)`
- In SubTracker: UserFactory and seeders use `Hash::make('password123')`
- Why: If database leaked, hackers can't reverse bcrypt (one-way hash)
- Verification: `Hash::check($plaintext, $hashed)` compares without exposing hash

### Grade 4.0 Questions

**1. How is distinction between Admin and User implemented?**
Using middleware + role check:
- AdminMiddleware checks: `if (Auth::user()->role === 'admin')`
- Routes: `/admin/*` protected with `AdminMiddleware`
- In views: `@if (Auth::user()->role !== 'admin')` shows different UI
- Controllers: Check role and deny access if not admin
In SubTracker: Admins see All Subscriptions/Transactions/Users; regular users see only their own

**2. Explain database relationships (One-to-Many) in models.**
One-to-Many: One user has many subscriptions
- In User model: `public function subscriptions() { return $this->hasMany(Subscription::class); }`
- In Subscription model: `public function user() { return $this->belongsTo(User::class); }`
- Access in controller: `$user->subscriptions` returns all subscriptions for that user
- In Blade view: `@foreach ($user->subscriptions as $sub)` iterates over related subscriptions
In SubTracker: User→Subscriptions, User→Transactions, Transaction→Subscription relationships

**3. What are FormRequest classes? Why use them?**
FormRequest classes centralize validation logic instead of putting it in controller
Create with: `php artisan make:request StoreSubscriptionRequest`
Define rules in `rules()` method, custom messages in `messages()`
Benefits: Cleaner controller code, reusable validation, can add authorization checks
In SubTracker: We use direct validation in controllers (simpler for this project size)

**4. How does Route Model Binding work?**
Laravel automatically finds model in database based on URL parameter
Example: Route `GET /subscription/{subscription}` automatically:
1. Takes `subscription` from URL
2. Queries: `Subscription::find($subscription)` or `Subscription::where('id', $subscription)`
3. Passes model instance to controller method
Benefits: Eliminates manual querying, automatic 404 if not found
In SubTracker: `public function show(Transaction $transaction)` - $transaction is auto-loaded from URL

**5. How to ensure user can edit/delete only their own resources?**
Authorization check in controller:
```php
public function authorize(Transaction $transaction) {
    $user = Auth::user();
    if ($user->role !== 'admin' && $transaction->user_id !== $user->id) {
        abort(403);
    }
}
```
In SubTracker: Every edit/delete method checks ownership first

**6. What Blade directives did you use for DRY structure?**
- `@extends('layouts.base')` - inherit base layout
- `@section('content')` - define content section
- `@yield('content')` - output section content
- `@include('components.footer')` - include partial template
In SubTracker: All views extend base.blade.php layout, reuses navbar/footer, reduces duplication

**7. How is file uploading handled? Visibility?**
File upload process:
1. Form: `<input type="file" name="file">`
2. Controller: `$request->file('file')->store('path', 'disk')`
3. File stored in `storage/app/path/`
4. Create symlink: `php artisan storage:link`
5. Access via: `<img src="{{ asset('storage/path/file.jpg') }}">`
In SubTracker: No file uploads implemented (not required for grade 4.0)

**8. What are Soft Deletes? Implementation?**
Soft Deletes mark records as deleted without removing from database
Implementation:
1. Add to migration: `$table->softDeletes();`
2. In model: `use SoftDeletes;`
3. Query includes soft-deleted: `Model::withTrashed()`
4. Query excludes soft-deleted: `Model::withoutTrashed()` (default)
Use cases: Audit trail, recover deleted data, maintain referential integrity
In SubTracker: Not implemented (we use hard deletes - permanent removal acceptable for grade 4.0)

---

