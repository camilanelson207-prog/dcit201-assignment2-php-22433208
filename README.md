# dcit201-assignment2-php-22433208

|**Name** | Camila Awurakua Nelson |
|**Student ID** | 22433208 |
|**Repository** | https://github.com/camilanelson207-prog/dcit201-assignment2-php-22433208 |

## Question 1: Encapsulation (Student Academic Record)

## How to run
cd q1-encapsulation
php index.php

## Output

php index.php
Justine Amponsah
Average with no scores: 0
Rejected
Rejected
Rejected
Rejected
Rejected
Rejected
Rejected
Courses: 0
Average: 0
DCIT 207 Grade: N/A
DCIT 203 Grade: N/A
DCIT 201 Grade: N/A
MATH 223 Grade: N/A
The name cannot be empty.
Cannot access private property StudentRecord::$scores
Cannot modify readonly property StudentRecord::$studentId

### README Answers
 
Explain the difference between private and readonly, and why $studentId is public and readonly while $scores is private

For private, only the code within the class can read or change it. Fot readonly, the property is set once, it can not be changed and not even changed by its own class.

$studenId is public readonly because it needs to be read by other code, however once a student record has been created. It shouldn't be changed by anyone. $Score is private because it it required to change when new courses are added. Private means that code in the global scope can't access $scores but only through the getter addScore().

---

## Question 2: Inheritance (Campus Shop Products)

## How to run

cd q2-inheritance
php index.php

## Output

php index.php
Suagr 2kg - (FD-009) - GHS 35.00, expires 2028-03-12
Kellogs Cornflakes - (FD-007) - GHS 80.00, expires 2025-09-15
Phillips Dry Iron HD117 - (FD-005) - GHS 300.00, warranty 12 months
iPhone 16 - (FD-004) - GHS 13,000.00, warranty 12 months, 256 GB Storage
Sugar expired? No
Cornflakes expired? Yes
30% Discount for phone: iPhone 16 - (FD-004) - GHS 9,100.00, warranty 12 months, 256 GB Storage
Is smartphone a product? Yes
Parent of Smart Phone: ElectronicItem
Parent of Electronic Item: Product

## README Answers

Explain why smartPhone can use $this->name but not $this->sku. Then try to override getSku() in FoodItem, paste the error and explain it.

$name is protected, so any class that inherits from the class it comes from can use it directly. $sku is priavte,thus only the code from its class can acess it.

error

php index.php

Fatal error: Cannot override final method Product::getSku() in C:\Users\CAMILA\PhpstormProjects\dcit201-assignment2-php-22433208\q2-inheritance\FoodItem.php on line 30

The reason for the error is that getSku() is declared as final. Other subclasses can use but can not modify it or replace it. It causes the program to halt before printing.

## Question 3: Polymorphism (Checkout Payment Methods)

## How to run

cd q3-polymorphism
php index.php

## Output

php index.php
Amount: GHS 200 | Method: Telecel Mobile Money | Fee: GHS 2 | Total: GHS 202
Amount: GHS 200 | Method: Card Ending9999 | Fee: GHS 5 | Total: GHS 205
Amount: GHS 200 | Method: Cash | Fee: GHS 0 | Total: GHS 200
Amount: GHS 200 | Method: Bank Transfer (ABSA Bank) | Fee: GHS 3.5 | Total: GHS 203.5
Total Fees: GHS 10.5
Phone number must be 10 digits and must start with 0

## README Answers

Explain how checkout() gives a different result for each onject although its code never changes. Say what you would need to add, and what you would not need to change, to support a new payment type such as a gift voucher

checkout is meant to recieve payment using the four payment methods, and the getters getName() and getFee() are written differently for each payment method.

To support a new payment method such as a gift voucher, you would need to create a new class for that. You would not need to changed the checkout(), the foreach loop, the PaymentMethod interface. 

You would have to add require_one __DIR__ . '/GiftVoucher.php': to index.php.

---

## Question 4: Abstraction (Reprt Exporters)

## How to run

cd q4-abstraction
php index.php

## Ouput

php index.php
ID,Name,Score
10293754,Mariama Abdullah,90
20638624,Sedenam Aponsah,76
10835287,David Richards,30
20198357,Kristen Bell,50

Number of Records: 4. Generated on 2026-12-25
#Quiz 3 Scores

| ID |Name |Score | 
| --- | --- | --- |
| 10293754 | Mariama Abdullah | 90|
| 20638624 | Sedenam Aponsah | 76|
| 10835287 | David Richards | 30|
| 20198357 | Kristen Bell | 50|

Number of Records: 4. Generated on 2026-12-25
Saved: output/Quiz 3 Scores.csv
Saved: output/Quiz 3 Scores.md
Cannot instantiate abstract class ReportExporter

## README Answers

Explain why export() is final while formatHeader() and formatRow() are abstract. Compare the roles of the interface, the abstract class and the trait in your solution.

Export has the required steps that all the reports should follow, hence it must be final so that other classes will be prevented from overriding it.

formatHeader() and formatRow() have to be written by the subclasses but they differ depending on the subclass, tus why it must be abstract.

My interface is Exportable. It has getFileExtension, saveReport() and export(). It doesn't contain any codes.

My abstract class is ReportExporter. It has the title and the date and provides the code for export() and the footer. Due to it being an abstract class, it can't be instantiated. It contains finished methods and abstract methods.

My trait is Timestampable. It provides the stamp() to any class that needs to use it. It has finished methods

## Use of AI tools
I used Claude AI to help me identify errors in my code for questions 2 and 3