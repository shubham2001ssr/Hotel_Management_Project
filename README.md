# Hotel-Management-System

The **Shubh Palace Hotel Management System** is a robust and user-friendly lodging and boarding system built on modern web programming concepts. 

Developed as my **BCA final year graduation project (December 2023)**, the core motivation behind this application is to promote a **paperless environment**. By digitizing hotel bills, room booking workflows, and over-the-counter hotel management tasks, this project drastically reduces paper waste. This digital transformation guarantees data safety, improves user interactivity, and builds trust between the hotel administration and its guests.
Tools Used:
Front-end: HTML, CSS, JavaScript
Back-end: MySQL, PHP

Screenshots:
![1](https://user-images.githubusercontent.com/29058362/84313269-e9cfda00-ab83-11ea-9b35-ca3ff7b75708.JPG)
![2](https://user-images.githubusercontent.com/29058362/84313303-f6543280-ab83-11ea-9845-d8e912f66686.JPG)

Features:
1. User Login: This contains all the tools and options required by any user who's willing to book a hotel room.
2. Admin Login: This contains all the controls that an administrator has to manage the hotel including adding and deleting rooms.
3. Image Gallery: This contains image gallery of the rooms in the hotel.
4. Room Brochure: This is room rate card.
5. Room Booking History: This is the previous room bookings history stored for future references.

Working:
1. A new user sign up and creates a new account. Then the user logins using the email and password.
2. After logging in, user books a room.
3. The room booking request is sent to hotel administrator. This is the admin job to either confirm or delete the request. User can also delete his/her room booking request if any changes in plan happens.
4. After the room is confirmed, user will get an option to pay the amount as per the services. 
5. After the user checks out, user will pay the amount and an entry will be made to room booking history.
6. If any change to plans happens and user opts to extend his stay at the hotel, there is an option available to extend the check out date.

Database file name is `iwp.sql`. Please import it into your MySQL server before running the application.

## 🔑 Default Login Credentials & Links

### Admin Login
- **URL**: [http://localhost/Hotel_Management/admin_login.php](http://localhost/Hotel_Management/admin_login.php)
- **Admin ID**: `shubh`
- **Password**: `12345`

### User Login
- **URL**: [http://localhost/Hotel_Management/user_login.php](http://localhost/Hotel_Management/user_login.php)
- **Phone Number**: `1234`
- **Password**: `12345`

---
**Main Application URL:** [http://localhost/Hotel_Management/](http://localhost/Hotel_Management/)