Business Rating System
Project Overview

The Business Rating System is a web-based application that allows users to manage businesses and provide ratings.
It is built using PHP, MySQL, jQuery, AJAX, and Bootstrap.

Users can:

Add new businesses
Edit existing businesses
Delete businesses
Give ratings to businesses
View average ratings

 Features
Business Management
Add Business
Edit Business
Delete Business
View Business List

Rating System
Users can submit ratings (1 to 5)
Multiple users can rate a business
Average rating is calculated using database
Ratings displayed as stars

Instructions step -
1. User Interaction Steps
Include these to guide the person testing your application:

Step 1: Adding a Listing: Click the "Add Business" button and fill in the details. Note that the table will refresh instantly without reloading the page.

Step 2: Rating a Business: Click directly on the stars in the "Avg Rating" column of any business row.

Step 3: Updating a Rating: If you submit a new rating using an email or phone number that you already used for that specific business, the system will update your previous rating instead of creating a duplicate.

2. Validation Rules (The "Standard" Level)
Explicitly list your rules so the examiner knows what to test for:

Phone Validation: The system strictly accepts 10-digit numbers starting with 6, 7, 8, or 9.

Email Validation: Inputs must contain an @ symbol to be accepted.

Star Selection: Users cannot submit a rating of 0; they must select at least half a star to proceed.

3. Verification & Cleanup Steps
Deletion: When a business is deleted, a modern confirmation popup will appear. Clicking "Yes" will remove the business and all its associated ratings from the database.

Database Reset: If you wish to clear all test data and restart IDs from 1, use the TRUNCATE command provided in the "Maintenance" section.
