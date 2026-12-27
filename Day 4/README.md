### Day 4 – PHP Sessions, Cookies and Include Files

### Project Overview

This project is part of my PHP Developer Internship (Day 4).

In this task, I learned how to organize a PHP website using manage user information with sessions, and remember the user's theme preference using cookies.

The main purpose of this task is to understand how different PHP features work together in a simple website.

### Objectives

1. Split the website layout into separate header, navigation and footer files.
2. Use PHP `include()` to reuse common files on multiple pages.
3. Use sessions to store a user's name and display it across different pages.
4. Use cookies to remember the user's selected theme.
5. Understand how to start and destroy a PHP session.

### Technologies Used

- PHP
- HTML
- CSS
- XAMPP Server
- Visual Studio Code
- Git and GitHub

### Features Implemented

### 1. PHP Include Files

I divided the common website layout into three separate files:

- header.php – Contains the website heading and starting HTML structure.
- nav.php – Contains navigation links.
- footer.php – Contains the footer section.

I used `include()` to reuse these files on different pages. This helps avoid writing the same code again and again.

### 2. PHP Sessions

I used PHP sessions to store the user's name.

- The user enters their name on the Home page.
- The name is stored using `$_SESSION`.
- The same name is displayed on the About and Profile pages.
- The Logout option destroys the session.

### 3. PHP Cookies

I used cookies to remember the user's theme preference.

- Light Theme
- Dark Theme

When the user selects a theme, it is stored in a cookie using `setcookie()`.

The selected theme is remembered for 30 days.

### 4. Multiple Pages

I created Home, About and Profile pages to understand how sessions work across different pages.

### How to Run the Project

1. Install and open XAMPP.
2. Start the Apache server.
3. Copy the Day 4 folder into the `htdocs` directory.
4. Open a web browser.
5. Enter the following URL:

`http://localhost/Day 4/index.php`

6. Enter your name and test the session.
7. Navigate to About and Profile pages.
8. Select Light or Dark Theme and test the cookie.

## Testing

I tested the following functionalities:

- Header, navigation and footer display correctly.
- Common layout works on multiple pages.
- User name is stored and displayed using sessions.
- User can navigate between pages without losing the session name.
- Logout destroys the session.
- Light and Dark theme selection works.
- Theme preference is remembered using cookies.

## What I Learned

During this task, I learned:

- How to use PHP include files.
- How to create reusable website components.
- How PHP sessions work.
- How to store and access session variables.
- How to create and read cookies.
- How to remember user preferences.
- How to organize a PHP project into multiple files.

## My Experience

While completing this task, I understood why we separate common website sections into different files instead of writing everything on one page.

I also learned the difference between sessions and cookies. Sessions are useful for keeping user information across pages, while cookies are useful for remembering preferences like website themes.

This task helped me improve my practical PHP knowledge and understand how to manage data between different pages.

## Author

**Bhautik Dabhi**

PHP Developer Internship – Day 4

Learning through practical implementation.

---
⭐ This project is created as part of my PHP Developer Internship learning journey.
