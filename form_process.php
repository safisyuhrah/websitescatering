<?php
session_start();

// Include the database connection
require_once('db_connection.php');

// Check if the form is submitted
if (isset($_POST['submit'])) {
    // Retrieve form data
    $occasion = mysqli_real_escape_string($conn, $_POST["occasion"]);
    $date = mysqli_real_escape_string($conn, $_POST["date"]);
    $time = mysqli_real_escape_string($conn, $_POST["time"]);
    $eventAddress = mysqli_real_escape_string($conn, $_POST["eventAddress"]);
    $location = mysqli_real_escape_string($conn, $_POST["location"]);
    $budget = mysqli_real_escape_string($conn, $_POST["budget"]);
    $numberofpax = mysqli_real_escape_string($conn, $_POST["numberofpax"]);
    $totalbudget = mysqli_real_escape_string($conn, $_POST["totalbudget"]);
    $contactPerson = mysqli_real_escape_string($conn, $_POST["contactPerson"]);
    $contactNumber = mysqli_real_escape_string($conn, $_POST["contactNumber"]);
    $companyName = mysqli_real_escape_string($conn, $_POST["companyName"]);
    $email = mysqli_real_escape_string($conn, $_POST["email"]);
    $specialRequest = mysqli_real_escape_string($conn, $_POST["specialRequest"]);
    $promoCode = mysqli_real_escape_string($conn, $_POST["promoCode"]);

    // SQL query with prepared statement
$sql = "INSERT INTO catering_requests (occasion, event_date, event_time, event_address, location, budget_per_pax, number_of_pax, total_budget, contact_person, contact_number, company_name, email, special_request, promo_code) 
VALUES ('$occasion', '$date', '$time', '$eventAddress', '$location', '$budget', '$numberofpax', '$totalbudget', '$contactPerson', '$contactNumber', '$companyName', '$email', '$specialRequest', '$promoCode')";

//echo $sql;

 // execute/run the sql statement
    if (mysqli_query($conn, $sql)) {
        $_SESSION['msg_create'] = "New user has been successfully registered";
        header("Location:form_response.php");
    } else {
        echo "Failed to saved data " . mysqli_error($conn);
    }

    // 3. close the db connection
    mysqli_close($conn);

}
?>