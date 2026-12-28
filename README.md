# DCIT 201 Assignment 2: Object-Oriented Programming in PHP

**Name:** Steve Donkor Hark

**Student ID:** 22453766

**Repository:** https://github.com/Wonder7-7/dcit201-assignment2-php-22453766

## How to run

Requires PHP 8.2. Run these from the top folder of the project.

```
php q1-encapsulation/index.php
php q2-inheritance/index.php
php q3-polymorphism/index.php
php q4-abstraction/index.php
```

## Question 1: Encapsulation

### Output

```
Add DCIT 201: true
Add DCIT 203: true
Add MATH 223: true
Score above 100: false
Duplicate course: false
Bad course code: false
Courses: 3
Average: 72.5
DCIT 201 grade: A
DCIT 203 grade: B
MATH 223 grade: C
STAT 111 grade: N/A
Rejected: Student name can't be empty
Rejected: Cannot access private property StudentRecord::$scores
Rejected: Cannot modify readonly property StudentRecord::$studentId
```

### In your README: private and readonly

`private` controls **who** can reach a property: only code inside the class that declares it.
`readonly` controls **how often** it can be set: once, after which it cannot be changed, even from inside the class.

`$studentId` is `public readonly` because other code needs to read the ID, but it must never change after the record is created.

`$scores` is `private` because it does change as courses are added, but only through `addScore()`, which checks the course code, the score range and duplicates. If outside code could reach the array, it could skip those checks. It cannot be `readonly`, because then no new scores could be added.

## Question 2: Inheritance

### Output

```
Jasmine Rice 5kg (FD-001) - GHS 120.00, expires 2027-06-30
Fresh Milk 1L (FD-002) - GHS 25.00, expires 2026-01-31
LED TV 43 inch (EL-001) - GHS 3,200.00, warranty 24 months
Galaxy A15 (PH-001) - GHS 2,500.00, warranty 12 months, storage 128 GB
Rice expired: false
Milk expired: true
After 10% discount: Galaxy A15 (PH-001) - GHS 2,250.00, warranty 12 months, storage 128 GB
Phone is a Product: true
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product
```

### In your README: `$name` and `$sku`

`$name` is `protected` in `Product`, so `Product` and every class that extends it can use it. `SmartPhone` extends `ElectronicItem`, which extends `Product`, so `SmartPhone` can use `$this->name`.

`$sku` is `private`, so only code written inside `Product` can use it. `SmartPhone` cannot use `$this->sku`, but it can get the value through the public method `getSku()`.

### In your README: overriding getSku()

When I added a `getSku()` method to `FoodItem`, PHP showed this error:

```
Fatal error: Cannot override final method Product::getSku() in ...\q2-inheritance\FoodItem.php on line 27
```

`getSku()` is declared `final` in `Product`, which means no child class may replace it. PHP stops with a fatal error before the program can run. This guarantees that `getSku()` behaves the same way for every product. I removed the method afterwards.

## Question 3: Polymorphism

### Output

```
Amount: GHS 200.00 | Method: MTN Mobile Money | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending 1234 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: GCB Bank transfer | Fee: GHS 3.50 | Total: GHS 203.50
Total fees: GHS 10.50
Rejected: Phone number must be 10 digits starting with 0
```

### In your README: how checkout() works

`checkout()` accepts any object that implements `PaymentMethod`, so it knows the object has `getName()` and `getFee()`. When it calls them, PHP runs the version belonging to that object's class. Mobile money charges 1%, card 2.5%, cash nothing and bank transfer GHS 3.50, so the result changes although the code in `checkout()` does not.

To support a gift voucher, I would add a new class, for example `GiftVoucher`, that implements `PaymentMethod` with its own `getName()` and `getFee()`, then load the file and create a voucher object where it is needed. I would not need to change `checkout()`, the interface or the other payment classes.

## Question 4: Abstraction

### Output

```
Name,Lab 1,Lab 2
Ama Mensah,85,78
Kofi Boateng,67,72
Esi Owusu,91,88
Records: 3. Generated on 2026-12-27

Saved: output/scores.csv

# Lab Scores

| Name | Lab 1 | Lab 2 |
| --- | --- | --- |
| Ama Mensah | 85 | 78 |
| Kofi Boateng | 67 | 72 |
| Esi Owusu | 91 | 88 |

Records: 3. Generated on 2026-12-27

Saved: output/scores.md

Rejected: Cannot instantiate abstract class ReportExporter
```

### In your README: final and abstract methods

`export()` is `final` because every report must follow the same steps in the same order: header, rows, then footer. No child class can change that. `formatHeader()` and `formatRow()` are `abstract` because these are the parts that differ between formats, so each child class is forced to write its own.

### In your README: interface, abstract class and trait

- The interface `Exportable` says **what** an exporter must do (`export()` and `getFileExtension()`) without any code. `saveReport()` depends only on it.
- The abstract class `ReportExporter` holds the **shared** properties and steps, and leaves the format-specific methods to its children. It cannot be created with `new`.
- The trait `Timestampable` is a **reusable piece of code**, `stamp()`, that any class can use without having to inherit from a particular parent.

## Use of AI

I used Claude (an AI assistant by Anthropic) for this assignment.

- It explained the concepts, gave examples and checked my code for errors.
- In Question 1, it gave me the start of `getGrade()`, and I completed the remaining grade lines. My `setName()` and `getName()` follow an example it gave me.
- In Question 2, i wrote `ElectronicItem.php` and `SmartPhone.php` by adapting `FoodItem.php`, and it pointed out my mistakes.
- In Question 3, i wrote `CashPayment.php` with its help.
- In Question 4, i wrote `CsvExporter.php` with its help.
- It drafted this README, including the written answers for all four questions.
