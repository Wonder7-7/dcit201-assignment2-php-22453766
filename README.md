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

_To be completed._

## Question 3: Polymorphism

_To be completed._

## Question 4: Abstraction

_To be completed._

## Use of AI

I used Claude (an AI assistant by Anthropic) for this assignment.

- It explained the concepts, gave examples and checked my code for errors.
- In Question 1, it gave me the start of `getGrade()`, and I completed the remaining grade lines. My `setName()` and `getName()` follow an example it gave me.
