# DCIT 201 – Programming I: PHP OOP Assignment 2

## Student Information

- **Full Name:** Dzikunu Edward
- **Student ID:** 22493418
- **Course:** DCIT 201 – Programming I
- **Assignment:** Assignment 2 – Object-Oriented Programming Principles
- **Programming Language:** PHP
- **GitHub Repository:** https://github.com/Edward-Dzikunu/dcit201-assignment2-php-22493418

---

## 1. Project Description

This project demonstrates the four fundamental principles of Object-Oriented Programming (OOP) using PHP:

1. Encapsulation
2. Inheritance
3. Polymorphism
4. Abstraction

Each question is implemented in its own directory. Each directory contains PHP source code and a test program demonstrating the required functionality, including invalid inputs and error handling where applicable.

## 2. Project Structure

```text
dcit201-assignment2-php-22493418/
│
├── .gitignore
├── README.md
│
├── q1-encapsulation/
│   ├── StudentRecord.php
│   └── index.php
│
├── q2-inheritance/
│   ├── Product.php
│   └── index.php
│
├── q3-polymorphism/
│   ├── Payment.php
│   └── index.php
│
└── q4-abstraction/
    ├── Report.php
    ├── index.php
    └── output/
        ├── student_report.csv
        └── student_report.md
```

## 3. Requirements

- PHP 8.1 or later.
- Git.
- Git Bash or another command-line terminal.

The programs were developed and tested using PHP 8.5.14.

## 4. How to Run the Programs

Open Git Bash in the project directory.

Run each question using the following commands:

### Question 1 – Encapsulation

```bash
php q1-encapsulation/index.php
```

### Question 2 – Inheritance

```bash
php q2-inheritance/index.php
```

### Question 3 – Polymorphism

```bash
php q3-polymorphism/index.php
```

### Question 4 – Abstraction

```bash
php q4-abstraction/index.php
```

---

# 5. Implementation and Test Outputs

## Question 1: Encapsulation – Student Academic Record

**Files:** `StudentRecord.php`, `index.php`

The `StudentRecord` class demonstrates encapsulation by protecting student information and academic scores. It uses a public readonly student ID, a private student name, and a private scores array.

The test program checks valid scores, invalid scores, duplicate courses, grade calculations, average scores, empty names, invalid student IDs, and access restrictions.

### Actual Test Output

```text
===== STUDENT ACADEMIC RECORD TEST =====

Student ID: 22493418
Student Name: Dzikunu Edward

Name after trimming: Dzikunu Edward

----- ADDING VALID SCORES -----
Courses added: 9

----- TESTING INVALID INPUTS -----
Score above 100: bool(false)
Negative score: bool(false)
Invalid course code: bool(false)
Duplicate course: bool(false)

----- COURSE SCORES AND GRADES -----
DCIT 201: 85 - Grade: A
DCIT 202: 78 - Grade: B+
DCIT 203: 72 - Grade: B
DCIT 204: 67 - Grade: C+
DCIT 205: 62 - Grade: C
DCIT 206: 57 - Grade: D+
DCIT 207: 52 - Grade: D
DCIT 208: 47 - Grade: E
DCIT 209: 40 - Grade: F

Average Score: 62.22
Total Courses: 9
Grade for missing course: N/A

----- TESTING EMPTY NAME -----
Rejected: Student name cannot be empty.

----- TESTING INVALID STUDENT ID -----
Rejected: Student ID must contain exactly 8 digits.

----- TESTING ENCAPSULATION -----
Private scores protected: Cannot access private property StudentRecord::$scores
Readonly student ID protected: Cannot modify readonly property StudentRecord::$studentId

===== TESTING COMPLETED =====
```

###  Encapsulation Questions

**1. What is the difference between private and readonly?**

`private` controls access to a property. A private property can only be accessed directly within the class where it is declared.

`readonly` prevents a property from being modified after its initial assignment. It can be read from outside the class if it is publicly accessible.

Therefore, private is mainly about access control, while readonly is about preventing reassignment.

**2. Why is `$studentId` public readonly while `$scores` is private?**

The student ID is declared public readonly because other parts of the program need to access it, but it should not be changed after the student record is created.

The scores array is private because users should not directly modify academic scores. They must use controlled methods such as `addScore()` to add scores and the getter methods to retrieve information. This protects the integrity of the student's academic record.

---

## Question 2: Inheritance – Campus Shop Products

**Files:** `Product.php`, `index.php`

This question demonstrates inheritance using a parent `Product` class and child classes: `FoodItem`, `ElectronicItem`, and `SmartPhone`.

The subclasses inherit common product properties and methods. They also add their own features, such as expiry dates, warranty periods, and storage capacity.

The test program checks product summaries, food expiry dates, discounts, inheritance relationships, and the final method restriction.

### Actual Test Output

```text
===== CAMPUS SHOP PRODUCT TEST =====

----- PRODUCT SUMMARIES -----
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expiry Date: 2026-01-15
Cooking Oil 2L (FD-002) - GHS 85.00 | Expiry Date: 2027-12-31
HP Wireless Mouse (EL-001) - GHS 150.00 | Warranty: 12 months
Samsung Galaxy A56 (SP-001) - GHS 3,500.00 | Warranty: 24 months | Storage: 256GB

----- FOOD EXPIRY TEST -----
Jasmine Rice expired: Yes
Cooking Oil expired: No

----- DISCOUNT TEST -----
Phone price before discount: GHS 3,500.00
Phone price after 10% discount: GHS 3,150.00

----- INHERITANCE TEST -----
SmartPhone is an ElectronicItem: bool(true)
SmartPhone is a Product: bool(true)
SmartPhone parent class: ElectronicItem
ElectronicItem parent class: Product

----- FINAL METHOD TEST -----
Product SKU: SP-001

===== TESTING COMPLETED =====
```

### Inheritance Questions

**1. Why can SmartPhone access `$this->name` but not `$this->sku`?**

The `$name` property is declared protected in the `Product` class. Protected properties can be accessed within the parent class and its child classes. This allows `SmartPhone` to access `$this->name` through inheritance.

The `$sku` property is declared private. Private properties can only be accessed directly inside the class where they are declared. Therefore, `SmartPhone` cannot directly access `$this->sku`. It must use the public `getSku()` method inherited from `Product`.

**2. What happens when you attempt to override `getSku()` in FoodItem? Why?**

The attempt produces the following PHP error:

```text
PHP Fatal error: Cannot override final method Product::getSku()
```

This happens because `getSku()` is declared with the `final` keyword in the `Product` class.

The `final` keyword prevents child classes from overriding that method. It ensures that the original implementation remains unchanged in every subclass.

---

## Question 3: Polymorphism – Checkout Payment Methods

**Files:** `Payment.php`, `index.php`

This question demonstrates polymorphism through a `PaymentMethod` interface.

The classes `MobileMoney`, `CardPayment`, `CashPayment`, and `BankTransfer` implement the same interface but calculate their payment fees differently.

The `checkout()` function accepts any object implementing `PaymentMethod`. It does not need to check the actual class of the payment object.

The test program processes four payment methods using GHS 200 and checks an invalid mobile money phone number.

### Actual Test Output

```text
===== CHECKOUT PAYMENT TEST =====

----- PAYMENT DETAILS -----
Payment Method: MTN Mobile Money
Amount: GHS 200.00
Fee: GHS 2.00
Total: GHS 202.00

Payment Method: Card ending in 5678
Amount: GHS 200.00
Fee: GHS 5.00
Total: GHS 205.00

Payment Method: Cash
Amount: GHS 200.00
Fee: GHS 0.00
Total: GHS 200.00

Payment Method: GCB Bank Transfer
Amount: GHS 200.00
Fee: GHS 3.50
Total: GHS 203.50

----- TOTAL FEES -----
Total fees collected: GHS 10.50

----- INVALID MOBILE MONEY TEST -----
Rejected: Phone number must contain 10 digits and start with 0.

===== TESTING COMPLETED =====
```

###  Polymorphism Questions

**1. How does dynamic dispatch allow checkout() to produce different results without changing its code?**

Dynamic dispatch allows PHP to determine which implementation of a method should be executed based on the actual object passed to the function.

The `checkout()` function accepts a `PaymentMethod` object. Each payment class implements `getName()` and `getFee()` differently.

When `checkout()` calls these methods, PHP executes the implementation belonging to the actual payment object.

For example, Mobile Money charges 1%, Card Payment charges 2.5%, Cash charges no fee, and Bank Transfer charges a fixed GHS 3.50.

The same `checkout()` function handles all four payment methods without using `if`, `switch`, or `instanceof` to identify their classes.

**2. What would you add to support a Gift Voucher payment method? What would you not need to change?**

I would create a new `GiftVoucher` class that implements the existing `PaymentMethod` interface.

The class would provide its own implementations of `getName()` and `getFee()`.

I would not need to modify the existing payment classes, the `PaymentMethod` interface, or the `checkout()` function, provided the gift voucher follows the existing interface contract.

This demonstrates the flexibility and extensibility of polymorphism.

---

## Question 4: Abstraction – Report Exporters

**Files:** `Report.php`, `index.php`

This question demonstrates abstraction using an interface, an abstract class, and a trait.

The `Exportable` interface defines the required export methods. The `ReportExporter` abstract class provides shared export functionality, while `CsvExporter` and `MarkdownExporter` implement their own formatting methods.

The `Timestampable` trait provides a reusable timestamp method.

The test program exports three student records into CSV and Markdown formats, saves both files in the output directory, and tests that the abstract class cannot be instantiated directly.

### Actual Test Output

```text
===== REPORT EXPORTER TEST =====

----- CSV REPORT -----
Student ID,Name,Course,Score
22493418,Edward,DCIT 201,85
22493419,Ama,DCIT 202,78
22493420,Kwame,DCIT 203,72
Total records: 3
Generated on 2026-12-26

----- MARKDOWN REPORT -----
# Student Academic Report

| Student ID | Name | Course | Score |
| --- | --- | --- | --- |
| 22493418 | Edward | DCIT 201 | 85 |
| 22493419 | Ama | DCIT 202 | 78 |
| 22493420 | Kwame | DCIT 203 | 72 |
Total records: 3
Generated on 2026-12-26

----- SAVING REPORTS -----
CSV saved to: q4-abstraction/output/student_report.csv
Markdown saved to: q4-abstraction/output/student_report.md

----- FILE EXTENSIONS -----
CSV extension: csv
Markdown extension: md

----- ABSTRACT CLASS TEST -----
Rejected: Cannot instantiate abstract class ReportExporter

===== TESTING COMPLETED =====
```

###  Abstraction Questions

**1. Why is `export()` final while `formatHeader()` and `formatRow()` are abstract?**

The `export()` method is declared final because it provides the common export procedure that all report exporters must follow. It builds the header, processes each row, and generates the footer.

Making it final prevents child classes from changing this common procedure.

The `formatHeader()` and `formatRow()` methods are abstract because different exporters need different formatting rules. For example, CSV uses comma-separated values, while Markdown uses headings and tables.

Therefore, each concrete exporter must provide its own implementation of these methods.

**2. What is the difference between an interface, an abstract class, and a trait?**

An **interface** defines a contract that classes must follow. It specifies methods that implementing classes are required to provide. In this project, `Exportable` requires the `export()` and `getFileExtension()` methods.

An **abstract class** is a class that cannot be instantiated directly. It can contain both implemented methods and abstract methods that child classes must implement. In this project, `ReportExporter` provides common export functionality and requires subclasses to define their formatting methods.

A **trait** provides reusable methods that can be included in multiple classes. It helps avoid repeating the same code. In this project, `Timestampable` provides the `stamp()` method for generating report timestamps.

---

# 6. Generated Output Files

Question 4 generates two report files automatically:

- `q4-abstraction/output/student_report.csv`
- `q4-abstraction/output/student_report.md`

These files are included in the repository.

# 7. Git and GitHub Version Control

The project was developed incrementally and committed to Git as the questions were completed.

The repository contains at least five commits, covering initial project setup and the implementation of the four questions.

**Public GitHub Repository:**

https://github.com/Edward-Dzikunu/dcit201-assignment2-php-22493418

# 8. Use of Artificial Intelligence

Artificial Intelligence tools, including ChatGPT, were used during the development of this assignment for programming guidance, explanations of OOP concepts, code review, debugging, and assistance with testing.

The code was reviewed and tested by running the PHP programs from the command line. AI assistance was used as a learning and development aid, and I take responsibility for understanding and explaining the submitted implementation.

---

# 9. Conclusion

This assignment provided practical experience implementing the four fundamental principles of Object-Oriented Programming in PHP.

Through the four questions, I demonstrated how encapsulation protects data, inheritance promotes code reuse, polymorphism allows different objects to share a common interface, and abstraction separates common functionality from specific implementations.

All four programs were executed and tested successfully, including the required invalid-input and error-handling cases.