# Task Manager: Dynamic-content, MySQL connected PHP webpage 

The Task Manager is a single-user PHP/MySQL application that continues the preceding HTML/CSS task form, summary and relational database project. The project applies the principals of PHP OOP, CRUD operations and business rules; PDO with parameter binding and SQL injection protection are used for successfull database access. The app consists of data input, data management, and data analysis/visualisation layers.

The HTML5 forms send requests to PHP. The webpage is responsive due to CSS Grid and Flexbox; it supports desktop and mobile layouts. PHP user-defined classes represent Task, Category, Priority, Status, Difficulty, Period and Tag. Localhost is no longer used; better alternative MySQL. Lookup and task tables are consistent due to primary and foreign keys. Many-to-many relationship was imporoved: a user-task relationship was replaced by a task-tag one. No task-tag duplicates due to a junction table with a composite primary key. PDO prepared statements bind dynamic values. Server-side validation enforces required fields, valid dates, foreign keys and reasonable text lengths.

The website supports search, filters, direct status changes, counts and statistical calculations. Additional features include editable tags, completion rate, overdue/upcoming counts, and filtered CSV export.
