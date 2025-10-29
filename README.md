#TITLE: A Web-Based Pet Grooming Management System
Project type: Web application (PHP + MySQL)
Author / Student: Pollene Joy De Chavez 
Course and Section: BSIS 3A

#PROJECT DESCRIPTION
-A Web-Based Pet Grooming Management System is an online platform developed to streamline the operational processes of pet grooming establishments. It replaces traditional manual record-keeping methods with a centralized database that enhances data accuracy, organization, and accessibility in managing customer information, pet profiles, services, and appointment records. The system is designed to accommodate three primary user roles the Customer, Staff, and Administrator, each assigned with specific privileges and functionalities. 

#FEATURES IMPLEMENTED
User Management
•	Allows Administrators, Staff, and Customers to register and log in using valid credentials.
•	Each user role has specific access privileges and functions.
•	Administrators can add, update, or remove staff and customer accounts.

Pet Management
•	Customers can register and manage pet profiles, including name, species, breed, and age.
•	Administrators can also manage all pet records.
•	Pet data is securely stored and linked to each owner’s account.

Appointment Management
•	Customers can book grooming appointments by selecting service, date, and time.
•	Administrator can monitor the appointment records.
•	Staff can view, update, and change appointment status (pending, ongoing, completed and cancelled).
•	All appointments are stored and displayed in real-time on dashboards.

Service Management
•	Staff and administrator can add, view, update, and delete available grooming services.
•	Service types include bathing, trimming, and nail clipping.

Payment Management
•	Staff can record and update payments for completed services.
•	Transactions can be marked as “paid” or “unpaid.”
•	Administrators can monitor all payment records for transparency.

Dashboard and Data Visualization
•	Customer Dashboard: Displays number of pets and upcoming appointments.
•	Staff Dashboard: Shows daily appointments, tasks, revenue, and completed services.
•	Administrator Dashboard: Summarizes total users, pets, appointments, and payments.
•	Includes visual analytics such as Monthly Appointments, Service Popularity, and Revenue Trends.

Reports and Analytics
•	Generates comprehensive business reports combining data from users, pets, services, appointments, and payments.

#SETUP INSTRUCTIONS(RUN LOCALLY)
-Before using the Web-Based Pet Grooming Management System, ensure that the XAMPP package is installed on your local computer. Follow the steps below to properly set up and run the system:

Install XAMPP
-Download and install XAMPP from the Apache Friends website
. This package includes the required components such as Apache (for running PHP) and MySQL (for the database).

Start Services
-Open the XAMPP Control Panel and activate the Apache and MySQL modules by clicking the Start buttons beside each service.

Copy the Project Folder
-Place the project folder named petGroomingMS inside the htdocs directory of your XAMPP installation.
Example path:C:\xampp\htdocs\petGroomingMS

Import the Database
-Open your web browser and go to: http://localhost/phpmyadmin/
-Create a new database named pets_groom_db
-Click on the Import tab, then choose the provided SQL file (e.g., pets_groom_db.sql)
-Click Go to import the database structure and data successfully.

Access the System
-After importing the database, open your browser and enter the following address:
http://localhost/petGroomingMS/

Recommended Browsers
-For best performance and compatibility, use Google Chrome or Microsoft Edge when accessing the system.

#DATABASE STRUCTURES
-Table Name: users
Column Name — Data Type
user_id — int(11)
username — varchar(50)
password — varchar(255)
first_name — varchar(50)
middle_name — varchar(50)
last_name — varchar(50)
email — varchar(100)
contact_number — varchar(20)
house_no — varchar(20)
street — varchar(100)
barangay — varchar(100)
city — varchar(100)
province — varchar(100)
role — varchar(100)
status — enum('Active','Inactive')
created_at — datetime

Table Name: pets
Column Name — Data Type
pet_id — int(11)
owner_id — int(11)
pet_name — varchar(50)
species — varchar(50)
breed — varchar(50)
age — int(11)
gender — enum('Male','Female')
notes — text
date_added — datetime

Table Name: services
Column Name — Data Type
service_id — int(11)
service_name — varchar(100)
description — text
price — decimal(10,2)
duration_minutes — int(11)
status — enum('Available','Unavailable')

Table Name: appointments
Column Name — Data Type
appointment_id — int(11)
pet_id — int(11)
service_id — int(11)
staff_id — int(11)
payment_id — int(11)
appointment_date — date
appointment_time — time
status — enum('Pending','Ongoing','Completed','Cancelled')
remarks — text
created_at — datetime

Table Name: payments
Column Name — Data Type
payment_id — int(11)
appointment_id — int(11)
amount — decimal(10,2)
payment_status — enum('Paid','Unpaid')
payment_date — datetime
recorded_by — int(11)

#PHP FUNCTIONS 
loadAppointments() – Custom function that fetches and displays appointment records dynamically.
include() – Inserts and runs another PHP file (used for including sidebar and header).
prepare() – Prepares an SQL statement for execution to prevent SQL injection.
execute() – Executes a prepared SQL statement with given parameters.
lastInsertId() – Returns the ID of the most recently inserted record in the database.
fetchColumn() – Fetches a single column value from the next row of a result set.
json_encode() – Converts a PHP array or object into a JSON string for output.
getMessage() – Retrieves the error message from a caught exception.
header() – Sends an HTTP header to the browser (e.g., sets content type or redirects).
exit() – Stops the execution of the current PHP script immediately.
rowCount() – Returns the number of rows affected by the last executed SQL statement.
fetchAll() – Retrieves all rows from a result set as an array.
fetch() – Retrieves a single row from a result set.
query() – Executes an SQL statement directly without using prepared statements and returns a result set.
number_format() – Formats a number with grouped thousands and decimal points (commonly for currency).
session_start() – Starts or resumes a session to access $_SESSION variables.
bindParam() – Binds a PHP variable to a named or question-mark placeholder in a prepared statement.
password_hash() – Creates a secure, hashed version of a password for safe database storage.
password_verify() – Checks if an entered password matches the hashed password in the database.
checkRole($allowedRoles = []) – Verifies if the logged-in user’s role matches allowed roles; redirects if unauthorized.
array_map() – Applies a function to each element of an array.
in_array() – Checks if a specific value exists within an array.
basename() – Extracts the filename from a file path (used for highlighting active sidebar links).
trim() – Removes whitespace from the beginning and end of a string (cleans form input).
htmlspecialchars() – Converts special characters into HTML entities to prevent XSS attacks.
session_unset() – Removes all session variables (often before destroying a session).
session_destroy() – Ends the current session and deletes session data.
date() – Returns the current date or time in a specified format.
strtotime() – Converts a date/time string into a Unix timestamp.
count() – Counts the number of elements in an array.
ucfirst() – Converts the first character of a string to uppercase.
urlencode() – Encodes a string for use in a URL query.

#LIST OF API ENDPOINTS AND THEIR DESCRIPTION
/api/users/create.php – Accepts POST requests to add a new user to the system.
/api/users/read.php – Handles GET requests to retrieve user information or a list of users.
/api/users/update.php – Processes POST requests to modify user account details.
/api/users/delete.php – Executes DELETE requests to remove a user record from the database.

/api/pets/create.php – Adds a new pet record for a registered customer.
/api/pets/read.php – Retrieves pet details or lists all pets under a specific owner.
/api/pets/update.php – Updates existing pet information such as breed, age, or notes.
/api/pets/delete.php – Deletes a pet record from the database.

/api/services/create.php – Adds a new grooming service with price and description.
/api/services/read.php – Retrieves available services and their corresponding details.
/api/services/update.php – Updates service information such as price or availability.
/api/services/delete.php – Removes or disables a service record from the system.

/api/appointments/create.php – Creates a new appointment record with selected pet, service, and schedule.
/api/appointments/read.php – Retrieves appointment details including date, time, status, and assigned staff.
/api/appointments/update.php – Updates appointment status (e.g., Completed, Cancelled) or reschedules it.
/api/appointments/delete.php – Deletes or cancels an existing appointment record.

/api/payments/create.php – Records a new payment made by a customer for a completed appointment.
/api/payments/read.php – Retrieves payment information and transaction history.
/api/payments/update.php – Updates payment details such as amount or payment status.
/api/payments/delete.php – Removes or voids a payment record.

/api/dashboard/counts.php – Returns total counts for dashboard summary.
/api/dashboard/charts.php – Provides data for charts (appointments, revenue, services).