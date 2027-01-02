# Day 2 – PHP Basics: Variables, Arrays and Control Flow

## bjective
To understand and practice the fundamental concepts of PHP programming, including variables, strings, arrays, conditional statements, loops, and functions. 
The task also includes developing a marks-to-grade calculator using PHP functions.

## Tools and Technologies Used
- PHP
- XAMPP Server
- Visual Studio Code
- Git and GitHub

## Topics Covered

### 1. Variables (`variables.php`)
- Declaring and using PHP variables.
- Understanding different data types.
- Displaying variable values.

### 2. Strings (`strings.php`)
- Creating and storing string values.
- Combining strings using concatenation.
- Displaying string information.

### 3. String Functions (`string-functions.php`)
- `strlen()` – Counts characters.
- `strtoupper()` – Converts text to uppercase.
- `strtolower()` – Converts text to lowercase.
- `str_word_count()` – Counts words.
- `strrev()` – Reverses a string.
- `str_replace()` – Replaces text.
- `trim()` – Removes extra spaces.

### 4. Indexed Arrays (`indexed-array.php`)
- Creating indexed arrays.
- Accessing array elements using numeric indexes.
- Displaying array values using `foreach`.

### 5. Associative Arrays (`associative-array.php`)
- Creating arrays with named keys.
- Accessing values using keys.
- Displaying key-value pairs.

### 6. If-Else Statements (`if-else.php`)
- Understanding conditional statements.
- Checking conditions using `if` and `else`.

### 7. Elseif Statements (`else_if.php`)
- Using multiple conditions.
- Applying `if`, `elseif`, and `else` to determine results.

### 8. Switch Statements (`switch.php`)
- Using switch-case statements.
- Practicing two different switch examples.
- Understanding the use of `break` and `default`.

### 9. Loops (`loops.php`)
- `for` loop
- `while` loop
- `do-while` loop
- `foreach` loop

### 10. Functions (`functions.php`)
- Creating reusable functions.
- Passing parameters.
- Returning values.
- Calling functions and displaying results.

### 11. Marks-to-Grade Calculator (`marks-grade-calculator.php`)
- Created a reusable `calculateGrade()` function.
- Validated marks between 0 and 100.
- Applied conditional statements to calculate grades.
- Tested the function with multiple marks.
- Displayed the results in an HTML table.

## How to Run the PHP Files

1. Install and open XAMPP.
2. Start the Apache server.
3. Place the Day 2 folder inside the `htdocs` directory.
4. Open your web browser.
5. Enter the following URL:

## Reviewer Feedback Improvements

The following improvements were implemented based on reviewer feedback:

1. Added explanatory comments to make the code easier to understand, including for non-IT readers.
2. Added the missing `elseif` branch in `else_if.php`.
3. Displayed the result of `calculateGrade(85)` using `echo` and tested the function with multiple marks.
4. Used HTML `<br>` tags for proper line breaks in browser output.
5. Added a second switch-case example in `switch.php`.
6. Created a separate `string-functions.php` file to demonstrate common PHP string functions.

## Learning Outcomes

After completing this task, I learned how to:

- Work with PHP variables and data types.
- Manipulate strings using built-in functions.
- Create and manage indexed and associative arrays.
- Apply conditional statements.
- Use different types of loops.
- Create reusable functions.
- Develop a marks-to-grade calculator.
- Test and debug PHP scripts using XAMPP.

## Conclusion

Successfully completed Day 2 of the PHP Developer Internship by practicing fundamental PHP programming concepts through individual scripts and practical examples.
Each topic was implemented in a separate PHP file with explanatory comments to improve readability and understanding.
