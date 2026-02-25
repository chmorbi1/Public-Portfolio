# 📝 Dynamic Dual CV Platform

A full-stack, interactive web portfolio designed to host and manage the resumes of Alexis and Yanis. Instead of a static webpage, I built a complete CRUD (Create, Read, Update, Delete) application that allows users to seamlessly switch between a public "View" mode and a private "Edit" mode to update their professional experiences, education, and skills in real-time. 

### 📦 Technologies

This project was built from scratch using a classic, robust web stack:
* **Frontend:** HTML5, CSS3, Vanilla JavaScript (using the Fetch API for asynchronous requests).
* **Backend:** PHP (handling REST-like API endpoints).
* **Database:** MySQL / MariaDB (using PHP Data Objects - PDO for secure interactions).

### 🦄 Features

Here's what you can do with this platform:
* **Dual Portfolio Hub:** A landing page that lets visitors choose between Alexis's or Yanis's CV.
* **Live Edit Mode:** Switch to `edit.php` to directly modify profile information, bio, and contact details.
* **Full CRUD Functionality:** Add, update, or delete Work Experiences, Education history, and Skills directly from the user interface.
* **Interactive UI:** Smooth scrolling navigation and collapsible sections (toggle boxes) to keep the resume clean and readable.
* **Fast User Switching:** Instantly toggle between Alexis's and Yanis's profiles without returning to the home page.

### 🎯 Hidden UI Interactions:

Speed up your editing workflow with these built-in interactions:
* **Quick Delete:** When in edit mode, simply **double-click** on a skill tag to instantly delete it.
* **Quick Edit:** **Single-click** on a skill tag to open the edit pop-up.
* **Toggle Sections:** Click the `+` or `−` buttons in the top right of any section to expand or collapse the content.

### 👩🏽‍🍳 The Process

I started by designing the database schema, creating tables for `users`, `experiences`, `education`, and `skills` with foreign keys linking everything to the specific user ID. 

Next, I built the backend logic in `api.php`. Instead of reloading the page for every action, I designed a single API entry point that listens for specific actions (like `get_user`, `add_experience`, `update_skill`) and returns JSON data. 

For the frontend, I wanted a modern, gradient-based UI. I created a dynamic JavaScript engine (`script.js`) that detects whether the user is on `view.php` or `edit.php`. If they are in edit mode, the script injects "Edit" and "Delete" buttons, and mounts event listeners for the pop-up forms. This approach kept the codebase DRY (Don't Repeat Yourself) while serving two completely different user experiences.

### 📚 What I Learned

During this project, I significantly leveled up my understanding of vanilla full-stack development without relying on heavy frameworks:

* 🧠 **Vanilla JavaScript Mastery:**
    * **DOM Manipulation:** I learned how to dynamically generate HTML elements and inject them into the DOM using JavaScript based on API responses.
    * **Fetch API:** I mastered sending asynchronous `GET` and `POST` requests (using `FormData`) to communicate with the PHP backend without reloading the page.
* 🗄️ **PHP & Database Security:**
    * **PDO Prepared Statements:** I learned to secure SQL queries against injection attacks by using prepared statements (`?` placeholders) in my PHP API.
* ⚙️ **State Management (Light):**
    * Managing the UI state between the 'view' and 'edit' modes taught me how to conditionally render components based on a simple global variable (`pageMode`).

### 💭 How can it be improved?

* **Authentication:** Currently, the edit mode is accessible via the URL. Adding a secure login system with session management would protect the data.
* **Image Uploads:** Instead of pasting an image URL for the profile picture, implement an actual file upload system moving images to a dedicated server folder.
* **PDF Export:** Add a button to dynamically generate and download a clean PDF version of the resume.
* **More Dynamic Tagging:** Allow users to add custom colors or icons to different skill categories.

### 🚦 Running the Project

To run this project on your local machine, you will need a local server environment like XAMPP, WAMP, or MAMP.

1. Clone the repository into your local server's root directory (e.g., `htdocs` or `www`).
2. Open your MySQL management tool (like phpMyAdmin).
3. Import the `database.sql` file to create the `resume_db` database and populate it with the initial data.
4. Check the `config.php` file to ensure the database credentials match your local setup (`username` and `password`).
5. Start your Apache and MySQL servers.
6. Open your browser and navigate to `http://localhost/your-folder-name/index.html`.
