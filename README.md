This is a fantastic project to cement your knowledge. Building an **Auth Microservice** forces you to understand the core of Laravel without getting distracted by frontend code (Blade).

Since you want to recap and learn deeply, we will use **Laravel Sanctum** for API token authentication.

Here is your Roadmap. We will tackle this in **6 Phases**.

---

### Phase 1: Project Setup & Configuration
**Goal:** specific environment for an API-only application.

1.  **Create the Project:**
    *   **Hint:** When installing, use the `--api` flag. This avoids installing unnecessary frontend scaffolding (like session middleware needed for views).
    *   **Docs:** [Installation](https://laravel.com/docs/11.x/installation)
2.  **Database Connection:**
    *   Set up your MySQL or PostgreSQL database.
    *   Configure your `.env` file (`DB_DATABASE`, `DB_USERNAME`, etc.).
3.  **Sanctum Installation:**
    *   Laravel API projects usually come with Sanctum installed, but you might need to publish the configuration and run migrations.
    *   **Docs:** [Laravel Sanctum Installation](https://laravel.com/docs/11.x/sanctum#installation)

**Your Task:**
Get the app running. When you visit `localhost:8000/api/user` (after serving), it should return a "401 Unauthorized" or a generic error, but not a 404.

---

### Phase 2: Database Design & Modeling
**Goal:** Review Migrations, Factories, and Eloquent Models.

1.  **The User Migration:**
    *   You need a standard users table.
    *   **Microservice hint:** Since this is a central auth server, do you need extra columns like `role` or `is_active`? Add them now.
2.  **The User Model:**
    *   Review `$fillable` (what can be mass-assigned) vs `$hidden` (what should never be sent back in JSON, like passwords!).
    *   **Docs:** [Eloquent Serialization](https://laravel.com/docs/11.x/eloquent-serialization)
3.  **Factories & Seeding:**
    *   Create a factory to generate fake users.
    *   Use `php artisan tinker` to create 10 fake users to test your DB connection.

**Example Concept (Model):**
```php
class User extends Authenticatable
{
    // Ensure 'password' and 'remember_token' are always hidden from JSON responses
    protected $hidden = [ ... ];
    
    // Allow mass assignment for these fields
    protected $fillable = [ ... ];
}
```

---

### Phase 3: Registration Endpoint (The "C" in CRUD)
**Goal:** Learn **Form Requests** and **Controllers**.

1.  **Route:** Create a `POST /api/register` route.
2.  **Form Request Validation:**
    *   *Do not* write validation logic inside the Controller. Create a specific Request class: `php artisan make:request RegisterRequest`.
    *   Validate that the email is unique to the `users` table and the password is confirmed.
    *   **Docs:** [Form Request Validation](https://laravel.com/docs/11.x/validation#form-request-validation)
3.  **Controller Logic:**
    *   Accept the validated data.
    *   **Hash the password** (Crucial!). Never save plain text.
    *   Create the user.
    *   Return a JSON response with a generic success message.

**Example Concept (Controller):**
```php
public function register(RegisterRequest $request)
{
    // 1. Retrieve validated data
    // 2. Hash password using Hash::make()
    // 3. User::create(...)
    // 4. Return response()->json(...)
}
```

---

### Phase 4: Login & Token Issuance
**Goal:** Master **Authentication** and **Sanctum Tokens**.

1.  **Route:** Create a `POST /api/login` route.
2.  **Logic:**
    *   Check if the user exists and if the password matches.
    *   **Hint:** Use Laravel's `Auth::attempt()` or check the Hash manually using `Hash::check()`.
3.  **Generating the Token:**
    *   If credentials are valid, use the Sanctum method `$user->createToken('app_name')->plainTextToken`.
    *   Return this token in the JSON response. The client (frontend/other apps) will save this token.
    *   **Docs:** [Sanctum Issue API Tokens](https://laravel.com/docs/11.x/sanctum#issuing-mobile-application-tokens)

**Example Concept (Logic):**
```php
$user = User::where('email', $request->email)->first();

if (! $user || ! Hash::check($request->password, $user->password)) {
    // Return 401 Unauthorized error
}

// Create token and return it
return response()->json([
    'token' => $user->createToken('auth-token')->plainTextToken
]);
```

---

### Phase 5: The "Who Am I?" Endpoint & Middleware
**Goal:** Understanding **Middleware** and **API Resources**.

Now that a user has a token, they need to fetch their own profile.

1.  **Route:** `GET /api/me` or `/api/user`.
2.  **Middleware:**
    *   Protect this route using `auth:sanctum`. This ensures only requests with a valid Bearer Token can access it.
    *   **Docs:** [Protecting Routes](https://laravel.com/docs/11.x/sanctum#protecting-routes)
3.  **API Resources:**
    *   Don't return the raw Eloquent model. Use an **API Resource** to transform the data. This acts as a transformation layer (e.g., changing `created_at` to a specific date format, or ensuring strictly specific fields are returned).
    *   `php artisan make:resource UserResource`
    *   **Docs:** [API Resources](https://laravel.com/docs/11.x/eloquent-resources)

**Example Concept (Route):**
```php
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return new UserResource($request->user());
});
```

---

### Phase 6: Logout
**Goal:** Token Revocation.

1.  **Route:** `POST /api/logout`.
2.  **Logic:**
    *   This route must be protected by `auth:sanctum` (you can't log out if you aren't logged in).
    *   Access the current access token and delete it.
    *   **Hint:** `$request->user()->currentAccessToken()->delete();`

---

### Ready to start?

Start with **Phase 1**.
Reply when you have set up the **Laravel Project** and configured the **Database**. Let me know if you run into issues connecting them!
