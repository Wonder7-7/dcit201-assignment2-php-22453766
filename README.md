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

_To be completed._

## Question 4: Abstraction

_To be completed._

## Use of AI

I used Claude (an AI assistant by Anthropic) for this assignment.

- It explained the concepts, gave examples and checked my code for errors.
- In Question 1, it gave me the start of `getGrade()`, and I completed the remaining grade lines. My `setName()` and `getName()` follow an example it gave me.
- In Question 2, it explained `Product.php`, `FoodItem.php` and `index.php`. I wrote `ElectronicItem.php` and `SmartPhone.php` by adapting `FoodItem.php`, and it pointed out my mistakes.
