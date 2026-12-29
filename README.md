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


## Question 3: Polymorphism

**Run:** `cd q3-polymorphism`, then `php index.php`

**Output:**
```
Amount: GHS 200.00 | MTN Mobile Money | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Card ending 1234 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | GCB Bank Transfer | Fee: GHS 3.50 | Total: GHS 203.50
Total fees: GHS 10.50
Caught: Invalid mobile money number: 12345
```

**How checkout() gives different results:** `checkout()` accepts any
`PaymentMethod` and calls `getName()` and `getFee()` on it. Each class has its
own version of these methods, and PHP runs the one belonging to the actual
object while the program runs.

**Adding a gift voucher:** I would add a new class, such as `GiftVoucher`,
that implements `PaymentMethod` with its own `getName()` and `getFee()`. I
would not need to change `checkout()`, the interface or the other classes.


## Question 4: Abstraction

**Run:** `cd q4-abstraction`, then `php index.php`

**Output:**
```
ID,Name,Score
10000001,Ama,85
10000002,Kofi,72
10000003,Esi,91
Records: 3. Generated on 2026-12-29

Saved to output/lab-scores.csv

# Lab Scores

| ID | Name | Score |
| --- | --- | --- |
| 10000001 | Ama | 85 |
| 10000002 | Kofi | 72 |
| 10000003 | Esi | 91 |

Records: 3. Generated on 2026-12-29

Saved to output/lab-scores.md

Caught: Cannot instantiate abstract class ReportExporter
```

**final vs abstract:** `export()` is `final` because the steps (header, rows,
footer) must be the same for every exporter. `formatHeader()` and
`formatRow()` are `abstract` because each format writes them differently, so
every subclass has to supply its own.

**Interface, abstract class and trait:** `Exportable` is the contract saying
what an exporter can do, and `saveReport()` depends only on it.
`ReportExporter` holds the shared data and the export steps, and cannot be
instantiated. `Timestampable` is a reusable piece of code, `stamp()`, that can
be added to any class.


## AI Statement

I used Claude to help with setup, errors
and git commands.