# DCIT 201 Assignment 2 (PHP)

**Name:** Joseph Sackey  
**Student ID:** 22471518  
**Repository:** https://github.com/joesackey246/dcit201-assignment2-php--22471518-

## Question 1

Run: `cd q1-encapsulation` then `php index.php`

### Output

```
12345678 Ama Mensah
Average with no scores: 0
Add DCIT 201 85: added
Add DCIT 203 72.5: added
Add MATH 223 44: added
Add DCIT 205 101: rejected
Add DCIT 205 -1: rejected
Add DCIT 201 60: rejected
Add dcit201 70: rejected
Score DCIT 201: 85
Courses: 3
Average: 67.17
Grade DCIT 201: A
Grade DCIT 203: B
Grade MATH 223: F
Grade DCIT 999: N/A
Caught: Student ID must be exactly 8 digits
Caught: Name cannot be empty
Caught: Cannot access private property StudentRecord::$scores
Caught: Cannot modify readonly property StudentRecord::$studentId
```

### Answer

`private` controls **where** a property can be accessed: only inside its own class. `readonly` controls **how often** it can be written: once, after which it cannot change. `$studentId` is public so other code can read it, and readonly so nobody can change it. `$scores` is private because it must change (courses get added), but only through `addScore()`, which validates each entry.

## Question 2

Run: `cd q2-inheritance` then `php index.php`

### Output

```
Jasmine Rice 5kg (FD-001) - GHS 120.00, expires 2027-06-30
Fresh Milk 1L (FD-002) - GHS 25.00, expires 2026-11-15
LED TV 43in (EL-001) - GHS 3200.00, 24 months warranty
Galaxy A15 (PH-001) - GHS 2000.00, 12 months warranty, 128GB storage
FD-001 is not expired
FD-002 is expired
After 10% off: Galaxy A15 (PH-001) - GHS 1800.00, 12 months warranty, 128GB storage
Caught: Discount must be between 0 and 100
bool(true)
ElectronicItem
Product
```

### Answer

`$name` is protected, so subclasses can access it. `$sku` is private to `Product`, so `SmartPhone` cannot use `$this->sku` and must call `getSku()`.

Overriding `getSku()` in `FoodItem` gives:

```
PHP Fatal error:  Cannot override final method Product::getSku() in /tmp/o/products.php on line 39
```

`getSku()` is declared `final`, so no subclass may override it.

## Question 3

Run: `cd q3-polymorphism` then `php index.php`

### Output

```
Amount: GHS 200.00 | MTN Mobile Money (0241234567) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Card ending 1234 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Bank transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50
Total fees: GHS 10.50
Caught: Phone number must be 10 digits starting with 0
```

### Answer

`checkout()` only relies on the `PaymentMethod` interface. When it calls `getName()` and `getFee()`, PHP runs the version belonging to the actual object passed in. To add a gift voucher, write a `GiftVoucher` class that implements `PaymentMethod`, then create an object of it. `checkout()`, the interface and the other classes stay the same.

## Question 4

Run: `cd q4-abstraction` then `php index.php`

### Output

```
ID,Name,Score
10000001,Ama Mensah,85
10000002,Kofi Boateng,72
10000003,Esi Owusu,64
3 records. Generated on 2026-12-28

Saved: output/lab-scores.csv

# DCIT 201 Lab Scores

| ID | Name | Score |
| --- | --- | --- |
| 10000001 | Ama Mensah | 85 |
| 10000002 | Kofi Boateng | 72 |
| 10000003 | Esi Owusu | 64 |

3 records. Generated on 2026-12-28

Saved: output/lab-scores.md

Caught: Cannot instantiate abstract class ReportExporter
```

### Answer

`export()` is final so every exporter follows the same steps: header, rows, footer. `formatHeader()` and `formatRow()` are abstract because each format must supply its own version.

- The interface `Exportable` states what an exporter can do; `saveReport()` depends only on it.
- The abstract class `ReportExporter` holds the shared data and the shared export steps, and cannot be instantiated.
- The trait `Timestampable` is a reusable method that any class could include, related or not.

## AI use

I used AI(claude) to expalin the stages of the assignment , errors encounted and to assit me to able to understand what needed to be done at each stage and also during the compilation of the php code.
