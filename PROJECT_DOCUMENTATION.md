# Customer Management System - Complete Documentation

## Requirements Fulfilled

### 1. MVC Structure in Laravel ✅
Implemented complete MVC architecture with Models, Views, and Controllers.

### 2. Database Migration ✅
Created database table with all required fields:
- name (Customer name)
- email (Email address)
- address (Full address)
- phoneNumber (Phone number)
- gender (Male or Female)
- birthday (Customer's date of birth)

### 3. Fake Data Generation ✅
Generated 100 fake customer records using Laravel Faker and Factory.

### 4. Table Display ✅
Displayed customer data in professional table format with all required columns.

### 5. Filtering ✅
Implemented filters for:
- Gender (Male or Female)
- Birthday (Customers born after year 2000)

---

## Project Folder Structure

```
customer-management/
│
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       └── CustomerController.php         # Controller handling all customer operations
│   │
│   └── Models/
│       └── Customer.php                        # Customer Model with fillable fields
│
├── database/
│   ├── factories/
│   │   └── CustomerFactory.php                 # Factory for generating fake customer data
│   │
│   ├── migrations/
│   │   └── 2025_11_19_091824_create_customers_table.php  # Migration file for customers table
│   │
│   └── seeders/
│       └── DatabaseSeeder.php                  # Seeder to generate 100 fake customers
│
├── resources/
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php                   # Main layout with Bootstrap & Font Awesome
│       │
│       ├── customers/
│       │   ├── index.blade.php                 # Customer list with filters and table
│       │   ├── create.blade.php                # Create customer form
│       │   ├── edit.blade.php                  # Edit customer form
│       │   └── show.blade.php                  # Show customer details
│       │
│       └── vendor/
│           └── pagination/
│               └── bootstrap-5.blade.php       # Custom pagination view
│
└── routes/
    └── web.php                                 # Application routes
```

---

## File Contents

### 1. MODEL (app/Models/Customer.php)

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Customer extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'address',
        'phoneNumber',
        'gender',
        'birthday',
    ];

    protected $casts = [
        'birthday' => 'date',
    ];
}
```

**Purpose**: Defines the Customer model with mass-assignable fields and date casting for birthday.

---

### 2. CONTROLLER (app/Http/Controllers/CustomerController.php)

```php
<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    /**
     * Display a listing of customers with filters
     */
    public function index(Request $request)
    {
        $query = Customer::query();

        // Filter by gender
        if ($request->has('gender') && $request->gender != '') {
            $query->where('gender', $request->gender);
        }

        // Filter by birthday (born after 2000)
        if ($request->has('after_2000') && $request->after_2000 == '1') {
            $query->where('birthday', '>', '2000-12-31');
        }

        $customers = $query->orderBy('created_at', 'desc')->paginate(10);
        return view('customers.index', compact('customers'));
    }

    /**
     * Show the form for creating a new customer
     */
    public function create()
    {
        return view('customers.create');
    }

    /**
     * Store a newly created customer
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:customers,email',
            'address' => 'required|string',
            'phoneNumber' => 'required|string|max:255',
            'gender' => 'required|in:Male,Female',
            'birthday' => 'required|date',
        ]);

        Customer::create($validated);

        return redirect()->route('customers.index')
            ->with('success', 'Customer created successfully!');
    }

    /**
     * Display the specified customer
     */
    public function show(Customer $customer)
    {
        return view('customers.show', compact('customer'));
    }

    /**
     * Show the form for editing customer
     */
    public function edit(Customer $customer)
    {
        return view('customers.edit', compact('customer'));
    }

    /**
     * Update the specified customer
     */
    public function update(Request $request, Customer $customer)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:customers,email,' . $customer->id,
            'address' => 'required|string',
            'phoneNumber' => 'required|string|max:255',
            'gender' => 'required|in:Male,Female',
            'birthday' => 'required|date',
        ]);

        $customer->update($validated);

        return redirect()->route('customers.index')
            ->with('success', 'Customer updated successfully!');
    }

    /**
     * Remove the specified customer
     */
    public function destroy(Customer $customer)
    {
        $customer->delete();

        return redirect()->route('customers.index')
            ->with('success', 'Customer deleted successfully!');
    }
}
```

**Purpose**: Handles all CRUD operations and implements filtering by gender and birthday.

---

### 3. MIGRATION (database/migrations/2025_11_19_091824_create_customers_table.php)

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->text('address');
            $table->string('phoneNumber');
            $table->enum('gender', ['Male', 'Female']);
            $table->date('birthday');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};
```

**Purpose**: Creates the customers table with all required fields including name, email, address, phoneNumber, gender, and birthday.

---

### 4. FACTORY (database/factories/CustomerFactory.php)

```php
<?php

namespace Database\Factories;

use App\Models\Customer;
use Illuminate\Database\Eloquent\Factories\Factory;

class CustomerFactory extends Factory
{
    protected $model = Customer::class;

    /**
     * Define the model's default state using Faker
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'address' => fake()->address(),
            'phoneNumber' => fake()->phoneNumber(),
            'gender' => fake()->randomElement(['Male', 'Female']),
            'birthday' => fake()->dateTimeBetween('1950-01-01', '2010-12-31')->format('Y-m-d'),
        ];
    }
}
```

**Purpose**: Generates realistic fake data for customers using Laravel Faker:
- name: Random name
- email: Random safe email
- address: Random full address
- phoneNumber: Random phone number
- gender: Randomly Male or Female
- birthday: Random date between 1950 and 2010

---

### 5. SEEDER (database/seeders/DatabaseSeeder.php)

```php
<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Customer;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // Create 100 fake customers using Faker
        Customer::factory(100)->create();
    }
}
```

**Purpose**: Seeds database with 100 fake customer records.

---

### 6. ROUTES (routes/web.php)

```php
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CustomerController;

Route::get('/', [CustomerController::class, 'index'])->name('home');

Route::resource('customers', CustomerController::class);
```

**Purpose**: Defines RESTful routes for customer resource.

---

## VIEW FILES

### Main Layout (resources/views/layouts/app.blade.php)

Contains:
- Bootstrap 5.3.2 CSS
- Font Awesome 6.5.1 icons
- Google Fonts (Inter)
- Custom CSS with color palette (#F79B72, #2A4759, #EEEEEE)
- Sidebar navigation
- Responsive design

### Customer Index (resources/views/customers/index.blade.php)

Features:
- Filter form for gender and birthday
- Statistics cards (Total Customers, Current Page, Per Page)
- Data table displaying:
  * Name with avatar
  * Email
  * Address
  * Phone Number
  * Gender (with badge and icon)
  * Birthday (with age calculation)
  * Action buttons (View, Edit, Delete)
- Pagination with custom Bootstrap 5 design

### Create/Edit Forms (create.blade.php, edit.blade.php)

Input fields:
- Name (text)
- Email (email)
- Address (textarea)
- Phone Number (text)
- Gender (select dropdown: Male/Female)
- Birthday (date picker)

### Show Details (show.blade.php)

Displays customer information in styled cards with icons for each field.

---

## How to Run

1. **Reset and Migrate Database**:
```bash
php artisan migrate:fresh --seed
```

2. **Start Development Server**:
```bash
php artisan serve
```

3. **Access Application**:
```
http://127.0.0.1:8000
```

---

## Features Implemented

✅ Complete MVC structure
✅ Database migration with all required fields
✅ 100 fake customer records generated
✅ Professional table display with Bootstrap
✅ Gender filter (Male/Female)
✅ Birthday filter (Born after 2000)
✅ Pagination (10 records per page)
✅ CRUD operations (Create, Read, Update, Delete)
✅ Form validation
✅ Responsive design
✅ Custom color scheme
✅ Font Awesome icons
✅ Age calculation from birthday

---

## Database Schema

**Table**: customers

| Column      | Type         | Attributes       |
|-------------|--------------|------------------|
| id          | BIGINT       | Primary Key      |
| name        | VARCHAR(255) | Required         |
| email       | VARCHAR(255) | Unique, Required |
| address     | TEXT         | Required         |
| phoneNumber | VARCHAR(255) | Required         |
| gender      | ENUM         | Male/Female      |
| birthday    | DATE         | Required         |
| created_at  | TIMESTAMP    | Auto             |
| updated_at  | TIMESTAMP    | Auto             |

---

End of Documentation
