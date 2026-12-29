# dcit201-assignment2-php-22468382
# DCIT 201 Assignment 2: OOP in PHP

**Name:** King Tei Jedidiah Otum
**Student ID:** 22468382
**Repository:** https://github.com/KingTJedOTum/dcit201-assignment2-php-22468382

## Question 1: Encapsulation

**Run:** `cd q1-encapsulation`, then `php index.php`

**Output:**
```
Student: Ama Mensah (22468382)
bool(true)
bool(true)
bool(true)
bool(false)
bool(false)
bool(false)
Courses: 3
Average: 67.17
DCIT 201: A
DCIT 203: B
MATH 223: F
DCIT 207: N/A
Caught: Name cannot be empty
Caught: Cannot access private property StudentRecord::$scores
Caught: Cannot modify readonly property StudentRecord::$studentId
```

**private vs readonly:** `private` controls who can access a property: only
code inside the class can read or change it. `readonly` controls how often it
can be written: once, and never again.

`$studentId` is public readonly because other code needs to read it, but it
must never change. `$scores` is private because it has to change when courses
are added, but only through `addScore()`, which checks each score first.

## Question 2: Inheritance

**Run:** `cd q2-inheritance`, then `php index.php`

**Output:**
```
Jasmine Rice 5kg (FD-001) - GHS 120.00, expires 2027-06-30
Fresh Milk 1L (FD-002) - GHS 18.50, expires 2026-11-15
Electric Kettle (EL-001) - GHS 150.00, warranty 12 months
Galaxy A15 (PH-001) - GHS 2000.00, warranty 24 months, 128GB storage
Rice expired: No
Milk expired: Yes
After 10% discount: Galaxy A15 (PH-001) - GHS 1800.00, warranty 24 months, 128GB storage
SmartPhone is a Product: Yes
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product
```

**$this->name vs $this->sku:** `$name` is protected, so `Product` and all its
subclasses, including `SmartPhone`, can use it. `$sku` is private, so only
code inside `Product` can use it. Subclasses get the SKU through `getSku()`.

**Overriding getSku():**
```
Fatal error: Cannot override final method Product::getSku() in C:\Users\ASUS\dcit201-assignment2-php-22468382\q2-inheritance\FoodItem.php on line 28
```
`getSku()` is declared `final` in `Product`, so no subclass is allowed to
replace it. PHP stops with this error before the program runs.

## AI Statement

I used Claude to help with setup, errors
and git commands.