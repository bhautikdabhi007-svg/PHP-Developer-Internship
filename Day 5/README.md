# College Notice Board Database

## Project Overview

The College Notice Board Database is designed to manage college notices in an organised and structured way.
The database allows Admin and Faculty members to manage notices, while Students can only view published notices.
This practical focuses on MySQL database design, phpMyAdmin operations, SQL queries and Entity Relationship (ER) Diagram creation using phpMyAdmin.

## Objectives

- Design a database for a college notice board.
- Create tables with Primary Keys and Foreign Keys.
- Store user, category and notice information.
- Practise SQL CRUD operations.
- Understand table relationships using JOIN queries.
- Design an ER Diagram.

## Database Information

**Database Name:** `college_notice_board`

### 1. Users Table

Stores information about Admin, Faculty and Students.

| Field Name | Data Type |
|---|---|
| user_id | INT (Primary Key) |
| name | VARCHAR(100) |
| email | VARCHAR(100) |
| password | VARCHAR(255) |
| role | ENUM |
| created_at | TIMESTAMP |

### 2. Categories Table

Stores different types of college notices.

| Field Name | Data Type |
|---|---|
| category_id | INT (Primary Key) |
| category_name | VARCHAR(100) |
| description | TEXT |

### 3. Notices Table

Stores notice information and connects users with categories.

| Field Name | Data Type |
|---|---|
| notice_id | INT (Primary Key) |
| title | VARCHAR(200) |
| description | TEXT |
| category_id | INT (Foreign Key) |
| user_id | INT (Foreign Key) |
| notice_date | DATE |
| status | ENUM('active', 'inactive') |
| expiry_date | DATE (Nullable) |
| created_at | TIMESTAMP |

## Database Relationships

- Users to Notices: One-to-Many (1:M)
- Categories to Notices: One-to-Many (1:M)
- `notices.user_id` references `users.user_id`.
- `notices.category_id` references `categories.category_id`.

The duplicate `created_by` column was removed, and `user_id` is used to identify the notice creator.

## User Roles and Permissions

| Operation | Admin | Faculty | Student |
|---|---|---|---|
| View Notice | Yes | Yes | Yes |
| Add Notice | Yes | Yes | No |
| Update Notice | Yes | Yes | No |
| Delete Notice | Yes | Yes | No |

*These permissions represent the planned application-level access rules.*

## Technologies and Tools Used

- MySQL
- phpMyAdmin
- SQL

## SQL Operations Practised

1. **CREATE** – Creating database tables.
2. **INSERT** – Adding users, categories and notices.
3. **SELECT** – Retrieving database records.
4. **UPDATE** – Modifying existing records.
5. **DELETE** – Removing records.
6. **JOIN** – Combining data from multiple tables.

## Database Improvements

- Removed the duplicate `created_by` column and kept `user_id`.
- Added `status` to manage active and inactive notices.
- Added `expiry_date` to manage notice expiration.
- Established foreign key relationships between all three tables.

## Password Security Note

Current password values are temporary test values used only for database practice. Secure password hashing using PHP `password_hash()` and `password_verify()` will be implemented in Day 8.

## ER Diagram

The database ER Diagram is designed using phpMyAdmin.

It represents three main entities:
- Users
- Categories
- Notices

The diagram shows Primary Keys, Foreign Keys and One-to-Many relationships.

## Learning Outcomes

Through this practical, I learned:
- How to create and manage a MySQL database.
- How to use phpMyAdmin for database operations.
- How Primary Keys and Foreign Keys work.
- How to write basic SQL queries.
- How to connect multiple tables using JOIN.
- How to design database relationships in phpMyAdmin.

## Author

**Name:** Bhautik Dabhi     
**Project:** College Notice Board Database
