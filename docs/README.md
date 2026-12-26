# FloraDesk – Database & SQL Learning Brief

## 1. Project Overview

FloraDesk is a plant nursery management project used as a practical example to understand relational databases, database design, SQL and Docker.

The objective of this brief is to learn how to organize, store, retrieve and manage data using MySQL and SQL while applying database concepts to a realistic business scenario.

## 2. Learning Objectives

This brief covers the following topics:

- Understanding relational databases and DBMS.
- Learning database modeling using ERD.
- Identifying entities, attributes, relationships and cardinalities.
- Understanding primary keys, foreign keys and junction tables.
- Applying database normalization (1NF, 2NF and 3NF).
- Learning SQL data types and constraints.
- Creating and managing database tables.
- Performing CRUD operations using SQL.
- Retrieving and analyzing data using SELECT queries.
- Understanding SQL joins, subqueries and views.
- Discovering Docker images, containers and volumes.

## 3. Database Concepts

### Relational Database and DBMS

A relational database organizes information into tables connected through relationships.

A DBMS (Database Management System) is software that allows users to create, manage and manipulate databases.

Example: MySQL.

### ERD (Entity Relationship Diagram)

An ERD represents the structure of a database before implementation.

Main concepts:

- Entity: An object represented by a table, such as Plant or Category.
- Attribute: An element describing an entity, such as name, price or quantity.
- Relationship: A connection between entities.
- Cardinality: Defines how entities are associated (1-1, 1-N and N-N).

### Keys and Relationships

- Primary Key (PK): Uniquely identifies each record.
- Foreign Key (FK): Connects one table to another.
- Junction Table: Implements many-to-many relationships.

### Database Normalization

Normalization organizes database tables to reduce unnecessary duplication and improve data consistency.

- 1NF: Each cell contains one atomic value.
- 2NF: Every non-key attribute depends on the entire candidate key.
- 3NF: Non-key attributes depend directly on the key, without transitive dependencies.

## 4. SQL Fundamentals

SQL (Structured Query Language) is used to communicate with relational databases.

### SQL Data Types

| Type | Description |
|---|---|
| INT | Integer numbers |
| VARCHAR | Variable-length text |
| DECIMAL | Exact decimal numbers |
| DATE | Date values |

### SQL Constraints

- NOT NULL: Requires a value.
- UNIQUE: Prevents duplicate values.
- CHECK: Enforces a condition.
- DEFAULT: Defines a default value.
- PRIMARY KEY: Identifies records.
- FOREIGN KEY: Maintains relationships.

### SQL Commands

| Command | Purpose |
|---|---|
| CREATE TABLE | Creates a table |
| INSERT | Adds records |
| SELECT | Retrieves records |
| UPDATE | Modifies records |
| DELETE | Removes records |

### Data Retrieval

Topics covered:

- WHERE: Filters records.
- ORDER BY: Sorts results.
- GROUP BY: Groups records.
- HAVING: Filters groups.
- COUNT(): Counts records.
- SUM(): Calculates totals.
- AVG(): Calculates averages.
- MIN() and MAX(): Find minimum and maximum values.

### Advanced SQL

- INNER JOIN: Returns matching records from two tables.
- LEFT JOIN: Returns all records from the left table and matching records from the right table.
- Subqueries: Queries inside other queries.
- Views: Saved SQL queries presented as virtual tables.

## 5. Docker Fundamentals

Docker is a platform used to run applications in isolated environments called containers.

Main concepts:

- Image: A template used to create containers.
- Container: A running instance of an image.
- Volume: Persistent storage used to preserve data independently of a container's lifecycle.

Docker can be used to run MySQL without requiring a traditional local MySQL installation.

## 6. FloraDesk Database Examples

The database concepts can be applied to the following entities:

- Plants
- Categories
- Suppliers
- Customers

Example relationships:

- One category can contain multiple plants (1-N).
- One supplier can provide multiple plants.
- One plant can be provided by multiple suppliers (N-N).

A junction table can connect plants and suppliers.

## 7. Expected Learning Outcomes

At the end of this brief, I should be able to:

- Explain the fundamentals of relational databases.
- Design a database using an ERD.
- Identify primary and foreign keys.
- Understand and apply database normalization.
- Write basic and advanced SQL queries.
- Perform CRUD operations.
- Retrieve information using joins and subqueries.
- Explain the purpose of MySQL and Docker.
- Understand how Docker images, containers and volumes work.

## 8. Tools and Technologies

- **MySQL:** Relational database management system.
- **SQL:** Database query language.
- **phpMyAdmin:** Graphical interface for managing MySQL databases.
- **Visual Studio Code:** Code editor.
- **Docker Desktop:** Container management platform.
- **Git and GitHub:** Version control and project collaboration.

## 9. Conclusion

This brief provides the theoretical and practical foundations of relational database management.

Through FloraDesk examples, I will learn how to model data, create structured databases, write SQL queries and understand how Docker helps manage development environments.

The final objective is to develop a solid understanding of database concepts and prepare for the final knowledge assessment.