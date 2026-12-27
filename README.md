# DCIT 201 Assignment 2: OOP Principles in PHP

**Name:** KUAGBEDZI EDUDZI KOFI  
**Student ID:** 22494664  
**Repository:** https://github.com/EdudziKayCodes/dcit201-assignment2-php--22494664-

## How to run

Requires PHP 8.1 or later. From the top folder:


php q1-encapsulation/index.php
php q2-inheritance/index.php
php q3-polymorphism/index.php
php q4-abstraction/index.php


## Question 1: Encapsulation

### Output


Student: Ama Mensah (12345678)
Average with no scores: 0
DCIT 201 (85): added
MATH 223 (79.5): added
STAT 111 (42): added
UGRC 110 (105): rejected
DCIT 201 (70): rejected
dcit201 (60): rejected
Courses: 3
Average: 68.83
DCIT 201 score: 85
DCIT 201 grade: A
MATH 223 grade: B+
STAT 111 grade: F
UGRC 110 grade: N/A
Rejected: Student ID must be exactly 8 digits.
Rejected: Name cannot be empty.
Rejected: Cannot access private property StudentRecord::$scores
Rejected: Cannot modify readonly property StudentRecord::$studentId


### In your README

`private` controls **where** a property can be reached: only code inside the class. `readonly` controls **how often** it can be written: once, after which it cannot change, even from inside the class.

`$studentId` is `public readonly` because other code needs to read it, but it must never change. `$scores` is `private` because it must change as courses are added, but only through `addScore()`, which checks each score.

## Question 2: Inheritance

### Output


Jasmine Rice 5kg (FD-001) - GHS 120.00, expires 2027-08-31
Fresh Milk 1L (FD-002) - GHS 25.50, expires 2026-11-15
Electric Kettle (EL-001) - GHS 180.00, 12-month warranty
Galaxy A15 (PH-001) - GHS 2,000.00, 24-month warranty, 128GB storage
FD-001 expired: no
FD-002 expired: yes
After 10% off: Galaxy A15 (PH-001) - GHS 1,800.00, 24-month warranty, 128GB storage
New price: 1,800.00
SmartPhone is a Product: yes
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product
Rejected: Discount must be from 0 to 100.


### In your README

`$name` is `protected`, so the class and its subclasses (including `SmartPhone`) can use it. `$sku` is `private`, so only code written in `Product` can use it. Subclasses read it through `getSku()`.

I added a `getSku()` method to `FoodItem` and got:


PHP Fatal error:  Cannot override final method Product::getSku() in /tmp/q2/Products.php on line 52


`getSku()` is declared `final` in `Product`, which forbids any subclass from redefining it, so PHP stops before running the program.

## Question 3: Polymorphism

### Output


Amount: GHS 200.00 | Method: MTN Mobile Money | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending 1234 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50
Total fees: GHS 10.50
Rejected: Invalid mobile money number: 12345


### In your README

`checkout()` only knows that it receives a `PaymentMethod`, so it can call `getName()` and `getFee()`. When it runs, PHP calls the version belonging to the actual object's class. Each class answers differently, so the result differs although `checkout()` is the same.

To add a gift voucher, I would write a new class, e.g. `GiftVoucher implements PaymentMethod`, with `getName()` and `getFee()`, and create an object of it. I would not change `checkout()`, the interface or the other payment classes.

## Question 4: Abstraction

### Output


Student ID,Name,Score
12345678,Ama Mensah,85
23456789,Kofi Boateng,72
34567890,Esi Owusu,64
Records: 3. Generated on 2026-12-26

Saved: output/lab-scores.csv

# DCIT 201 Lab Scores

| Student ID | Name | Score |
| --- | --- | --- |
| 12345678 | Ama Mensah | 85 |
| 23456789 | Kofi Boateng | 72 |
| 34567890 | Esi Owusu | 64 |

Records: 3. Generated on 2026-12-26

Saved: output/lab-scores.md

Rejected: Cannot instantiate abstract class ReportExporter


### In your README

`export()` is `final` because the order (header, rows, footer) must be the same for every exporter. `formatHeader()` and `formatRow()` are `abstract` because each format writes them differently, so every concrete subclass must supply them.

The interface `Exportable` is the contract: it says what an exporter can do, and `saveReport()` depends only on it. The abstract class `ReportExporter` holds the shared data and steps and leaves the formatting to subclasses; it cannot be instantiated. The trait `Timestampable` is a reusable piece of code (`stamp()`) that any class could use without inheriting from it.

## AI statement

I used AI to help me explain the concepts and take me through the coding. It helped me generate a README for my code too.