# The Give Circle

The Give Circle is a web-based donation and community support platform that connects individuals to verified organizations and active campaigns. The platform allows donors to support causes through **cash donations**, **volunteering**, or **material contributions**, making giving accessible, transparent, and purpose-driven.

This project was developed as part of an individual software engineering project and demonstrates full-stack web development concepts including database design, PHP backend logic, and user-centered UI/UX design.

---

## ✨ Features

### 🔹 Campaign Browsing

* View active campaigns created by registered organizations
* Campaign cards display campaign image, title, and organization name
* "Learn More" redirects to a detailed campaign page

### 🔹 Campaign Details Page

* Displays campaign name, organization, category, and description
* Campaign image used as a dynamic background
* Cash donation form handled separately (via Paystack)
* Non-cash support options generated based on campaign needs

### 🔹 Non-Cash Support (No Backend Processing)

* Volunteer and item-donation needs generate **email templates**
* Uses `mailto:` links to open the user’s email client
* Email is pre-filled with campaign and support details

### 🔹 Secure Cash Donations

* Integrated with **Paystack** for online payments
* Supports test and live environments
* Cash donations are isolated from volunteer/material flows

---

## Technologies Used

* **Frontend:** HTML5, CSS3
* **Backend:** PHP (MySQLi)
* **Database:** MySQL / MariaDB
* **Payments:** Paystack API
* **Development Environment:** XAMPP

---

## Database Structure (Core Tables)

### `organizations`

* `org_id`
* `name`
* `email`

### `campaigns`

* `campaign_id`
* `title`
* `description`
* `category`
* `image_path`
* `org_id` (FK)

### `campaign_needs`

* `need_id`
* `campaign_id` (FK)
* `need_type` (volunteer | item | money)
* `need_label`

---

## 📁 Project Structure

```
IndividualProject/
│── index.php              
│── campaign-details.php   
│── donate.php             
│── connection.php         
│── style.css              
│── assets/  
```

---

## 🚀 Setup Instructions

1. Clone or download the project
2. Place the folder inside `htdocs` (XAMPP)
3. Import the database into MySQL
4. Update database credentials in `connection.php`
5. Start Apache & MySQL via XAMPP
6. Visit:

   ```
   http://localhost/IndividualProject/
   ```

---

## 🔐 Paystack Configuration

* Create a Paystack account
* Obtain **Test Public Key** and **Test Secret Key**
* Store keys securely (server-side only for secret key)
* Use public key in frontend payment initialization

---

## 🧠 Design Decisions

* Cash donations separated from other support types for clarity
* Email-based volunteer/material support to avoid unnecessary backend complexity
* SQL filtering used to exclude money-based needs from buttons
* Prepared statements used to prevent SQL injection

---

## 📈 Future Improvements

* User authentication for donors
* Admin dashboard for organizations
* Campaign progress tracking
* File uploads for proof of donation
* SMS / WhatsApp integration

---

## 👩‍💻 Author

**Cindy Wanyika Kilonzo**
Computer Science Student- Ashesi University

---

## 📄 License

This project is forlearning purposes.
