# DCIT 201 Assignment 2: OOP Principles in PHP

**Name:** Kleku Jeffrey
**Student ID:** 22451517
**Repository:** https://github.com/JeffreyKleku/dcit201-assignment2-php-22451517

Requires PHP 8.1 or later (enums and readonly properties). Start each set of commands from the top-level folder.

## Question 1: Encapsulation

**Run**

```bash
cd q1-encapsulation
php index.php
```

**Output**

```
Record: 22451517, Kleku Jeffrey
Average with no scores: 0
DCIT 201, 85: accepted
DCIT 203, 72.5: accepted
MATH 223, 64: accepted
CBAS 210, 105: rejected
DCIT 201 again: rejected
dcit201, 50: rejected
Courses: 3
DCIT 201 score: 85
Average: 73.83
Grade for DCIT 201: A
Grade for DCIT 203: B
Grade for MATH 223: C
Grade for STAT 111: N/A
Caught: Name cannot be empty
Caught: Student ID must be exactly 8 digits
Caught: Cannot access private property StudentRecord::$scores
Caught: Cannot modify readonly property StudentRecord::$studentId
```

### In the README

A `private` property can only be used inside its own class, but the class may change it. A `readonly` property can be set only once and can never be changed afterwards, even by the class.

`$studentId` is public because other code needs to read it, and readonly so that nobody can change it. `$scores` is private because outside code must not touch the array directly, or it could skip the checks in `addScore()`. It cannot be readonly because the class has to add scores to it.

## Question 2: Inheritance

**Run**

```bash
cd q2-inheritance
php index.php
```

**Output**

```
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expires: 2027-06-30
Fresh Milk 1L (FD-002) - GHS 25.00 | Expires: 2026-11-15
Electric Kettle (EL-001) - GHS 180.00 | Warranty: 12 months
Galaxy A15 (PH-001) - GHS 2000.00 | Warranty: 24 months | Storage: 128GB
Rice expired on 2026-12-24? No
Milk expired on 2026-12-24? Yes
After 10% discount: Galaxy A15 (PH-001) - GHS 1800.00 | Warranty: 24 months | Storage: 128GB
SmartPhone instanceof Product: true
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product
```

### In the README

`SmartPhone` can use `$this->name` because `$name` is `protected`, so child classes (including grandchildren) can access it. `$sku` is `private` to `Product`, so `SmartPhone` cannot access it directly and must call `getSku()`.

Overriding `getSku()` in `FoodItem` gives:

```
Fatal error: Cannot override final method Product::getSku() in FoodItem.php on line 25
```

`getSku()` is declared `final` in `Product`, so no subclass may override it. This keeps the stock code behaving the same for every product.

## Question 3: Polymorphism

**Run**

```bash
cd q3-polymorphism
php index.php
```

**Output**

```
Amount: GHS 200.00 | Method: MTN Mobile Money | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending 1234 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50
Total fees: GHS 10.50
Caught: Phone number must be 10 digits starting with 0
```

### In the README

`checkout()` only knows that it receives a `PaymentMethod`. When it calls `getName()` and `getFee()`, PHP runs the version belonging to the actual class of the object, so each object gives its own result.

To support a gift voucher, I would add a new class, for example `GiftVoucher implements PaymentMethod`, with its own `getName()` and `getFee()`, then create one where it is needed (with a `require_once` for its file). `checkout()`, the interface and the other payment classes would not change.

## Question 4: Abstraction

**Run**

```bash
cd q4-abstraction
php index.php
```

**Output**

```
Student ID,Name,Score
22451517,Kleku Jeffrey,85
22438264,Ama Mensah,78
22419573,Kofi Boateng,64
Records: 3. Generated on 2026-12-24
Saved to output/lab-scores.csv

# Lab Scores

| Student ID | Name | Score |
| --- | --- | --- |
| 22451517 | Kleku Jeffrey | 85 |
| 22438264 | Ama Mensah | 78 |
| 22419573 | Kofi Boateng | 64 |

Records: 3. Generated on 2026-12-24
Saved to output/lab-scores.md

Caught: Cannot instantiate abstract class ReportExporter
```

### In the README

`export()` is `final` because the order (header, rows, footer) must be the same for every report. `formatHeader()` and `formatRow()` are abstract because each format does them differently, so every subclass must supply its own.

* The **interface** `Exportable` says what an exporter can do. `saveReport()` depends only on it.
* The **abstract class** `ReportExporter` holds the shared data and steps, and leaves the formatting to subclasses. It cannot be instantiated.
* The **trait** `Timestampable` is a reusable piece of code (`stamp()`) that any class can include, without inheritance.

## AI use statement

I used Claude to help me with part of the code not the entire code and help me push it to github 
