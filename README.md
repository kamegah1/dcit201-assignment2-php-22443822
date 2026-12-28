# DCIT 201 – Assignment 2 (PHP Object-Oriented Programming)

## Student Details
- Full Name: Klenam Amegah
- Student ID: 22443822
- Course:DCIT 201 – Programming I / Object-Oriented Programming
- Repository Link: https://github.com/kamegah1/dcit201-assignment2-php-22443822

---

## How to Run Each Question

Make sure PHP 8.1+ is installed and run each command from the root of the repository:

```bash
# Question 1: Encapsulation
php q1-encapsulation/index.php

Difference between private and readonly:
private restricts visibility so only the declaring class can read or write a property, whereas readonly restricts mutability so a property can only be initialized once and cannot be overwritten afterward.
Why $studentId is public readonly while $scores is private:
external code needs to read the student's ID without modifying it, whereas $scores must stay hidden so external code cannot bypass the validation rules in addScore().

# Question 2: Inheritance
php q2-inheritance/index.php

Why SmartPhone can use $this->name but not $this->sku:
$name is protected and therefore inherited by subclasses (ElectronicItem and SmartPhone), whereas $sku is private to Product and can only be read through getSku().
Result of trying to override getSku() in FoodItem:Explain that marking getSku() as final locks the method so subclasses cannot override or alter how SKUs are returned.

# Question 3: Polymorphism
php q3-polymorphism/index.php

How checkout() gives a different result for each object without changing its code:
polymorphism / dynamic dispatch through the PaymentMethod interface: checkout() only calls getName() and getFee($amount), and PHP invokes the implementation matching whichever object was passed in.
Adding a new payment type (e.g., Gift Voucher):
you would only need to add a new class such as GiftVoucher implements PaymentMethod implementing getName() and getFee(), and you would not need to modify checkout(), PaymentMethod, or any existing payment class.

# Question 4: Abstraction
php q4-abstraction/index.php

Why export() is final while formatHeader() and formatRow() are abstract:
Template Method pattern: export() is final to lock the sequence (header → rows → footer), while formatHeader() and formatRow() are abstract so each subclass defines its own formatting.
Roles of the interface, abstract class, and trait:
Interface (Exportable): Defines the contract (export(), getFileExtension()) that functions like saveReport() depend on.
Abstract Class (ReportExporter): Holds shared properties ($title, $date), the common export() algorithm, and formatFooter().
Trait (Timestampable): Provides reusable stamp() formatting logic without requiring inheritance.


AI USAGE
I used an AI assistant to understand OOP design structure, clarify PHP 8 syntax (constructor property promotion, readonly, match, backed enums, and traits), and review error messages. I typed, tested, and verified all PHP files and outputs myself."