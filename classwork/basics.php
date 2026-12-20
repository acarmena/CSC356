<?php
    // any code in between the php code symbols needs to follow the rules of PHP
    // comment your php code! this will help remind you what the code does and is helpful for other devs
    // 4 core concepts of programming - variables, functions, decision logic (if/else), loops

    // variables - chunk of code that allows you to store a value that you can use throughout the website
    // PHP is loosely typed - PHP will guess what the data type is for your variables
    // to create a variable in php, start with the $ - after the $ you can use letter, or _ ; 
    // you can then use numbers in the variable name
    // camelCase is the preferred style of naming variables in PHP (you technically can use snake_case)
    $name = "Carmen";

    // PHP is case sensitive - $name and $Name are not the same variable
    $Name = "Abby";

    // starting capitals should only be used with constants - variables that don't change
    // the uppercase variable name is a sign for other developers to not change the value of this variable
    $PI = 3.14;

    // concatenation (concat) in PHP when you add strings together to display them, use the "."
    echo "name=" . $name;

    // Variable Data Types in PHP - string, Integer (whole number), Float (number with decimal point),
    // Boolean (true/false), Array, Object

    // variable scope - where your variables exist and can be used is a bit different in PHP
    // 4 variable scopes - local (in a function), global (outside a function), static (variable in a function that retains its value), function parameters (values passed into a function)

    // functions - allow us to organize and possible reuse our code
    // this is a standalone function - it does not take in any values and it does not return any values
    function calcPayroll(){
        // local variable
        $hoursPerWeek = 20;

        // watch out for typos with your PHP variable names, for example, here instead of changing the value
        // of the hoursPerWeek variable, we created a new variable - these variables will look identical to our brains
        $hourPerWeek = 10;

        // local variable
        $payRate = 20;

        $totalPay = $hoursPerWeek * $payRate;

        // print out the total pay
        echo "<br>total pay: " . $totalPay;
    }

    // call the function we just created
    calcPayroll();

    // this would be a global variable - reside in a different part of computer memory than the local function variable in calcPayroll
    $hoursPerWeek = 30;

    // create a function that uses a parameter (value is passed into the function) and a global variable
    function calcPay($payRate){
        // we want to use the global hoursPerWeek variable
        // be careful when working with global variables because they can be updated in other parts of the website which can cause issues
        global $hoursPerWeek;

        // calculate total pay
        $totalPay = $hoursPerWeek * $payRate;

        // print out the total pay
        echo "<br>total pay: " . $totalPay;
    }

    // call the calc pay function, passing in the pay rate
    calcPay(25);   
    
    // create a function to demonstrate how static variables in PHP work
    // static variables in a function remember the value between function calls for a particular user
    // no parameters, a return value
    function calculateTotalPay(){
        $hoursPerWeek = 10;
        $payRate = 20;

        // declare the total pay variable
        static $totalPay;
        $totalPay = $totalPay + ($hoursPerWeek * $payRate);

        // return the total pay to the calling code
        return $totalPay;
    }

    // call the function, get the total pay returned to us
    $total = calculateTotalPay();
    echo "<br>total pay: " . $total;
    // call the function a 2nd time, the total should be double what it was the first time
    $total = calculateTotalPay();
    echo "<br>total pay: " . $total;
    $total = calculateTotalPay();
    echo "<br>total pay: " . $total;

    // this function will take in parameter(s) and return a value
    function calculatePay($hoursPerWeek, $payRate){
        // potentially add some validation here to make sure we are working with reasonable numbers
        return $hoursPerWeek * $payRate;
    }

    // call the calculate pay function, pass in the hours and pay rate and get back the total pay
    $pay = calculatePay(25, 15);
    echo "<BR>pay=" . $pay;
?>