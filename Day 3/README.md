# Day 3 – PHP Forms and Input Validation

## 1. Introduction

In this task, I developed a Student Registration and Search System using PHP and HTML.
The main objective was to understand how to collect user information, validate form inputs on the server,
display meaningful error messages, and safely handle user-submitted data.

## 2. Tools and Technologies Used

- PHP
- HTML
- XAMPP
- Visual Studio Code
- GitHub

## 3. Files Included

| File Name | Description |
|---|---|
| registration.php | Provides the student registration form using POST. |
| validation.php | Validates submitted information and manages registration. |
| search.php | Searches for a registered student using GET. |

## 4. Registration Form

The registration form collects the following information:
- Student Name
- Email Address
- Phone Number
- Password
The POST method is used to submit registration information to the server.

## 5. Server-Side Validation

I implemented server-side validation to ensure that users enter correct information.

### Name Validation

- Checks whether the name is empty.
- Accepts only letters and spaces.
- Displays an appropriate error message for invalid names.

### Email Validation

- Checks whether the email field is empty.
- Uses `filter_var()` with `FILTER_VALIDATE_EMAIL`.
- Rejects invalid email addresses.

### Phone Validation

- Checks whether the phone number is empty.
- Uses `ctype_digit()` to accept digits only.
- Uses `strlen()` to ensure exactly 10 digits.
- Rejects decimal numbers and alphabetic characters.

### Password Validation

- Checks whether the password is empty.
- Requires at least 8 characters.

## 6. PHP Functions Practiced

| Function | Purpose |
|---|---|
| trim() | Removes unnecessary spaces. |
| filter_var() | Validates email addresses. |
| ctype_digit() | Checks whether a string contains only digits. |
| strlen() | Counts the number of characters. |
| preg_match() | Checks the name format. |
| htmlspecialchars() | Safely displays user-submitted information. |
| session_start() | Starts or resumes a PHP session. |
| isset() | Checks whether a variable is set. |
| strcasecmp() | Compares two strings without case sensitivity. |

## 7. GET and POST Methods

**POST Method:**

Used to submit student registration information securely through the request body.

**GET Method:**

Used to submit a student name through the URL for searching registered student information.

## 8. Student Search Functionality

I also implemented a student search feature using PHP Sessions.
After successful registration, the student's name, email, and phone number are stored in a session.
The search page compares the entered name with the registered student's name.

- If the name matches, the student's details are displayed.
- If the name does not match, a Student Not Found message is displayed.
- If the search field is empty, a Please Enter a Name message is displayed.

## 9. Error Handling and Output Security

- Displays appropriate validation messages.
- Prevents registration when required fields are invalid.
- Uses `htmlspecialchars()` to escape displayed user input.
- Checks empty search input separately to avoid unnecessary error messages.

## 10. How to Run the Project

1. Install and open XAMPP.
2. Start Apache.
3. Place the Day 3 folder inside the XAMPP `htdocs` directory.
4. Open the browser.
5. Run the registration page:
`http://localhost/PHP-Developer-Internship/Day%203/registration.php`
6. Enter valid or invalid information to test validation.
7. After successful registration, open the search page:
`http://localhost/PHP-Developer-Internship/Day%203/search.php`
8. Enter the registered student name and click Search.

## 11. Testing Performed

I tested the application using different input conditions.
- Empty registration fields.
- Invalid student names.
- Incorrect email addresses.
- Phone numbers containing letters.
- Phone numbers containing decimal values.
- Phone numbers with fewer or more than 10 digits.
- Passwords shorter than 8 characters.
- Successful student registration.
- Searching for a registered student.
- Searching for an unregistered student.
- Empty search input.

## 12. Learning Outcomes

Through this practical task, I learned:
- How to create HTML registration forms.
- How to use GET and POST methods.
- How to perform server-side validation in PHP.
- How to validate email and phone numbers.
- How to display meaningful error messages.
- How to use PHP Sessions to store registration information.
- How to search registered student information.
- How to escape output using `htmlspecialchars()`.

## 13. Conclusion

This practical task helped me understand the importance of form handling,
server-side validation, and safe output handling in PHP.
I successfully developed a basic student registration and 
search system that validates user information and
displays registered student details through a PHP Session.
