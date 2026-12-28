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

## AI Statement

I used Claude to help with setup, errors
and git commands.