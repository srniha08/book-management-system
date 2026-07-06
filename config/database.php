<?php
/**
 * Database configuration for the Book Management System.
 * This file connects PHP to the MySQL database using MySQLi.
 */

// Database connection details
$host = 'localhost';      // MySQL server address (usually localhost on XAMPP)
$username = 'root';       // Default XAMPP MySQL username
$password = '';           // Default XAMPP MySQL password is empty
$database = 'book_management_system'; // Name of the database we created

// Create a new MySQLi connection
$conn = new mysqli($host, $username, $password, $database);

// Check if the connection failed
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

// Optional: set charset to support text correctly
$conn->set_charset('utf8');

// Return the connection object for use in other files
return $conn;
?>
