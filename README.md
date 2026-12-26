# DCIT 201 – PHP OOP Assignment 2

**Student Name:** Christabel Naa Dedei Tagoe  
**Student ID:** 22469764

## Repository link
Repository link: https://github.com/chrstbltagoe-ctrl/dcit201-assignment2-php-22469764

## Introduction

This assignment demonstrates the four main principles of Object-Oriented Programming (OOP) using PHP:

1. Encapsulation
2. Inheritance
3. Polymorphism
4. Abstraction

Each question is implemented in its own folder and includes PHP files and a test program.

## Requirements

- PHP 8.6 or a compatible PHP version.
- PHP command-line interface (CLI).

## How to Run the Programs

Open a terminal in the main assignment folder and run each question using:

```bash
cd q1-encapsulation
php index.php
```

For the other questions, return to the main folder before entering the next folder:

```bash
cd ..
cd q2-inheritance
php index.php
```

```bash
cd ..
cd q3-polymorphism
php index.php
```

```bash
cd ..
cd q4-abstraction
php index.php
```
---

## Question 1: Encapsulation – Student Record System

### Description

This question demonstrates encapsulation by creating a `StudentRecord` class.

The class uses private properties to protect the student's name and scores. It also uses a readonly student ID to prevent the ID from being changed after creation.

### Main Features

- Validates student names and scores.
- Prevents duplicate course codes.
- Adds valid scores to the student's record.
- Calculates the student's average and grade.
- Protects private and readonly properties from unauthorized changes.

### Testing

The test program checks both successful and unsuccessful operations, including:

- Adding valid scores.
- Rejecting invalid scores.
- Rejecting duplicate course codes.
- Calculating the average.
- Rejecting an empty student name.
- Preventing access to private scores.
- Preventing changes to the readonly student ID.

### Result

The program successfully demonstrated data protection, validation and controlled access to student information.

---

## Question 2: Inheritance – Product Management System

### Description

This question demonstrates inheritance by creating a parent class called `Product` and child classes called `FoodItem` and `ElectronicItem`.

The `SmartPhone` class inherits from `ElectronicItem`, which also inherits from `Product`.

### Main Features

- Uses inheritance to reuse properties and methods.
- Uses final methods to prevent certain methods from being overridden.
- Provides different product summaries for food and electronic items.
- Checks food expiry dates.
- Calculates discounts on smartphone prices.
- Demonstrates parent-child relationships between classes.

### Testing

The test program checks:

- Food product summaries.
- Electronic product summaries.
- Smartphone details.
- Expired and non-expired food items.
- Smartphone discount calculations.
- Inheritance relationships using `instanceof` and `get_parent_class()`.

### Result

The program successfully demonstrated inheritance, code reuse and method overriding through different product classes.

---

## Question 3: Polymorphism – Payment Processing System

### Description

This question demonstrates polymorphism by creating different payment methods that implement the `PaymentMethod` interface.

The payment methods include Mobile Money, Card Payment, Cash Payment and Bank Transfer.

Each payment method calculates its transaction fee differently, but all use the same `checkout()` function.

### Main Features

- Uses an interface to define common payment methods.
- Uses an enum to represent mobile money networks.
- Calculates a 1% fee for Mobile Money.
- Calculates a 2.5% fee for Card Payment.
- Charges no fee for Cash Payment.
- Charges a flat GHS 3.50 for Bank Transfer.
- Validates mobile money phone numbers.
- Displays only the last four digits of a card number.

### Testing

The test program checks all four payment methods using GHS 200.00 and tests an invalid mobile money number.

### Result

The program successfully demonstrated polymorphism because different payment classes used the same checkout function while calculating their fees differently.

The total transaction fees for the four payment methods were GHS 10.50.


---

## Question 4: Abstraction – Report Exporting System

### Description

This question demonstrates abstraction by creating an abstract class called `ReportExporter`.

The system uses two types of exporters: `CsvExporter` and `MarkdownExporter`.

It also uses an `Exportable` interface and a `Timestampable` trait.

### Main Features

- Defines common exporting methods through an interface.
- Uses an abstract class to provide shared functionality.
- Uses abstract methods for formatting headers and rows.
- Uses a final export method to maintain a consistent exporting process.
- Uses a trait to generate timestamps.
- Saves reports in CSV and Markdown formats.

### Testing

The test program checks:

- CSV report generation.
- Markdown report generation.
- Saving both reports into the output folder.
- The number of records in each report.
- Attempting to instantiate the abstract `ReportExporter` class.

### Result

The program successfully generated and saved both report formats.

The output files are:

- `output/lab_scores.csv`
- `output/lab_scores.md`

The program also demonstrated that an abstract class cannot be instantiated directly.

---

## Explanation of OOP Concepts in Question 4

### Interface

An interface defines methods that a class must implement. The `Exportable` interface requires the `export()` and `getFileExtension()` methods.

### Abstract Class

An abstract class provides shared properties and methods for its child classes. The `ReportExporter` class contains the common exporting process, while its child classes provide their own formatting methods.

### Trait

A trait allows methods to be reused in different classes. The `Timestampable` trait provides the `stamp()` method for adding a generation date to reports.

### Why is export() final?

The `export()` method is final to ensure that all exporters follow the same process of formatting the header, adding rows and generating the footer.

The `formatHeader()` and `formatRow()` methods are abstract because CSV and Markdown use different formatting styles.

## Use of AI Tools

ChatGPT was used as a learning and assistance tool during the assignment. It helped with understanding PHP OOP concepts, explaining code, identifying errors and improving the implementation. The programs were tested using the PHP command-line interface.

## Conclusion

This assignment provided practical experience in applying the four main principles of Object-Oriented Programming in PHP: encapsulation, inheritance, polymorphism and abstraction.

