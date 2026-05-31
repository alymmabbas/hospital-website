# 🏥 Hospital Website

A comprehensive Hospital Management System built with Laravel, featuring multi-role authentication, appointment booking, prescription management, lab request tracking, an integrated pharmacy e-commerce module, and a full REST API.

---

## 📋 Table of Contents

- [About](#about)
- [Features](#features)
- [Tech Stack](#tech-stack)
- [User Roles](#user-roles)
- [Installation](#installation)
- [Default Credentials](#default-credentials)
- [Database Schema](#database-schema)
- [REST API](#rest-api)
- [System Flow](#system-flow)
- [Project Structure](#project-structure)

---

## 📖 About

Hospital Website is a full-stack web application that manages the complete lifecycle of a patient hospital visit — from browsing doctors and booking appointments, to receiving prescriptions, lab test results, and purchasing medications from an integrated online pharmacy.

The system supports **6 user roles**, each with a dedicated dashboard and feature set, includes full **Arabic/English localization** with RTL support, real-time **database notifications**, **search functionality**, and a complete **REST API** powered by Laravel Sanctum.

---

## ✨ Features

### 🔐 Authentication & Authorization
- Registration and login with email verification
- Role-based access control using custom middleware
- Automatic redirect to role-specific dashboard after login
- Shared profile management (photo, name, phone, gender, date of birth)
- Password change via Jetstream

### 👤 Patient
- Browse active doctors 
- View available appointment slots (unavailable days hidden automatically)
- Book and cancel appointments
- View full appointment history grouped by doctor
- View prescriptions with medication details
- Order medications directly from prescriptions with quantity control and live price calculation
- Browse pharmacy and place free orders
- View and download lab results
- Receive notifications when lab results are uploaded
- Track order status and cancel pending orders

### 🩺 Doctor
- View today's appointments and upcoming schedule
- Manage medical profile (specialization, bio, clinic, experience)
- Mark specific days as unavailable
- View patient history and full appointment details
- Add prescriptions with multiple medications (dosage, duration, instructions)
- Request lab tests and scans for patients using a dropdown of test types
- View uploaded lab results and add comments
- Update prescriptions after reviewing lab results
- Receive notifications when appointments are booked

### 🔬 Lab Supervisor
- View all pending lab requests
- Upload result files (PDF or image) for each request
- Add notes to uploaded results
- Results are instantly visible to both doctor and patient

### 💊 Pharmacist
- Manage pharmacy product catalog (add, edit, delete, upload product images)
- Control product stock levels
- View and manage all patient orders
- Update order status (pending → confirmed → cancelled)
- Stock auto-adjusts when orders are placed or cancelled
- Search orders by patient name

### 🔧 Admin
- Full system oversight and control
- Create doctor, lab supervisor, and pharmacist accounts (single form with role selector)
- Manage doctor appointment slots (date, time, room)
- Activate/deactivate staff accounts
- View all appointments across the system
- Monitor all orders

### 🔔 Notifications
- Bell icon in navbar with unread count
- Doctor notified when patient books an appointment
- Doctor and patient notified when lab result is uploaded
- Mark individual or all notifications as read


### 🌍 Localization
- Full Arabic and English support
- RTL layout for Arabic using Bootstrap RTL
- Translated doctor specializations and lab test types
- Language switcher available on all pages

### 🛒 Pharmacy (E-Commerce)
- Product catalog with stock management and product images
- Order from prescription (pre-filled cart)
- Free browsing and ordering from pharmacy
- Live price calculation with quantity control
- Order history with status tracking

### 🌐 REST API
- Full API powered by Laravel Sanctum
- Token-based authentication
- Patient-facing endpoints for all core features
- JSON responses for all endpoints

---

## 🛠 Tech Stack

| Layer | Technology |
|-------|-----------|
| Backend | Laravel 12 |
| Authentication | Laravel Jetstream + Fortify |
| API Authentication | Laravel Sanctum |
| Frontend | Blade Templates + Bootstrap 5 |
| Database | MySQL |
| File Storage | Laravel Storage (public disk) |
| Notifications | Laravel Database Notifications |
| Localization | Laravel Lang |
| Development | XAMPP, VSCode, Postman |

---

## 👥 User Roles

| Role | Description |
|------|-------------|
| admin | Full system control |
| doctor | Manages appointments, prescriptions, lab requests |
| patient | Books appointments, views prescriptions, orders medications |
| lab_supervisor | Uploads lab results |
| pharmacist | Manages products and orders |

---

## ⚙️ Installation

### Prerequisites
- PHP >= 8.2
- Composer
- Node.js and NPM
- MySQL
- XAMPP or similar local server

### Steps

**1. Clone the repository:**
```bash
git clone https://github.com/yourusername/hospital-website.git
cd hospital-website
```

**2. Install PHP dependencies:**
```bash
composer install
```

**3. Install Node dependencies:**
```bash
npm install
```

**4. Copy environment file:**
```bash
cp .env.example .env
```

**5. Configure .env:**
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=hospital_db
DB_USERNAME=root
DB_PASSWORD=
```

**6. Generate application key:**
```bash
php artisan key:generate
```

**7. Run migrations and seed database:**
```bash
php artisan migrate:fresh --seed
```

**8. Create storage link:**
```bash
php artisan storage:link
```

**9. Build frontend assets:**
```bash
npm run dev
```

**10. Start the development server:**
```bash
php artisan serve
```

**11. Visit:** http://127.0.0.1:8000

---

## 🔑 Default Credentials

| Role | Email | Password |
|------|-------|----------|
| Admin | admin@hospital.com | password123 |
| Doctor 1 | ahmed@hospital.com | password123 |
| Doctor 2 | sara@hospital.com | password123 |
| Patient | patient@hospital.com | password123 |
| Lab Supervisor | lab@hospital.com | password123 |
| Pharmacist | pharmacist@hospital.com | password123 |

---

## 🗄️ Database Schema

### Tables (12)

| Table | Description |
|-------|-------------|
| users | All system users with role column |
| doctor_profiles | Doctor specialization, bio, clinic info |
| doctor_unavailabilities | Dates when a doctor is unavailable |
| doctor_slots | Appointment slots created by admin |
| appointments | Patient-doctor appointment bookings |
| prescriptions | Medical prescriptions per appointment |
| prescription_items | Individual medications in each prescription |
| lab_requests | Lab test/scan requests by doctors |
| lab_results | Uploaded results by lab supervisor |
| products | Pharmacy product catalog |
| orders | Patient medication orders |
| order_items | Individual products in each order |

### Roles (enum in users table)
```
admin | doctor | patient | lab_supervisor | pharmacist
```

---

## 🌐 REST API

Base URL: http://127.0.0.1:8000/api

### Authentication

| Method | Endpoint | Auth Required | Description |
|--------|----------|---------------|-------------|
| POST | /register | No | Register as patient |
| POST | /login | No | Login and get token |
| POST | /logout | Yes | Logout and delete token |
| GET | /user | Yes | Get current user info |

### Doctors

| Method | Endpoint | Auth Required | Description |
|--------|----------|---------------|-------------|
| GET | /doctors | No | List all active doctors |
| GET | /doctors/{id} | No | Get single doctor details |
| GET | /doctors/{id}/slots | No | Get available slots for doctor |

### Appointments

| Method | Endpoint | Auth Required | Description |
|--------|----------|---------------|-------------|
| GET | /appointments | Yes | Get patient appointments |
| POST | /appointments | Yes | Book an appointment |
| PUT | /appointments/{id}/cancel | Yes | Cancel an appointment |

POST /appointments body:
```json
{
    "slot_id": 1,
    "doctor_id": 2
}
```

### Prescriptions

| Method | Endpoint | Auth Required | Description |
|--------|----------|---------------|-------------|
| GET | /prescriptions/{id} | Yes | Get prescription details |

### Pharmacy

| Method | Endpoint | Auth Required | Description |
|--------|----------|---------------|-------------|
| GET | /products | No | List all available products |
| GET | /products?search=name | No | Search products by name |

### Orders

| Method | Endpoint | Auth Required | Description |
|--------|----------|---------------|-------------|
| GET | /orders | Yes | Get patient orders |
| POST | /orders | Yes | Place a new order |
| PUT | /orders/{id}/cancel | Yes | Cancel a pending order |

POST /orders body:
```json
{
    "products": [1, 2],
    "quantities": [2, 1],
    "prescription_id": null
}
```

### Required Headers
```
Accept: application/json
Authorization: Bearer {token}
```

---

## 🔄 System Flow

```
Patient registers / logs in
       ↓
Browses doctors → Books appointment slot
       ↓
Doctor notified → Views appointment
       ↓
Doctor adds prescription + Lab request
       ↓
Lab Supervisor uploads result file
       ↓
Doctor and Patient notified
       ↓
Doctor reviews result → Adds comment → Updates prescription
       ↓
Patient views prescription → Orders medications
       ↓
Stock decremented automatically
       ↓
Pharmacist manages order → Updates status
       ↓
Admin oversees everything
```

---

## 📁 Project Structure

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Api/
│   │   │   ├── AuthController.php
│   │   │   ├── DoctorController.php
│   │   │   ├── AppointmentController.php
│   │   │   ├── PrescriptionController.php
│   │   │   ├── ProductController.php
│   │   │   └── OrderController.php
│   │   ├── AdminController.php
│   │   ├── DoctorController.php
│   │   ├── PatientController.php
│   │   ├── LabSupervisorController.php
│   │   ├── PharmacistController.php
│   │   ├── AppointmentController.php
│   │   ├── PrescriptionController.php
│   │   ├── LabRequestController.php
│   │   ├── LabResultController.php
│   │   ├── ProductController.php
│   │   ├── OrderController.php
│   │   ├── DoctorSlotController.php
│   │   └── ProfileController.php
│   └── Middleware/
│       ├── AdminMiddleware.php
│       ├── DoctorMiddleware.php
│       ├── PatientMiddleware.php
│       ├── LabSupervisorMiddleware.php
│       ├── PharmacistMiddleware.php
│       └── ChangeLang.php
├── Models/
│   ├── User.php
│   ├── DoctorProfile.php
│   ├── DoctorSlot.php
│   ├── DoctorUnavailability.php
│   ├── Appointment.php
│   ├── Prescription.php
│   ├── PrescriptionItem.php
│   ├── LabRequest.php
│   ├── LabResult.php
│   ├── Product.php
│   ├── Order.php
│   └── OrderItem.php
└── Notifications/
    ├── LabResultUploaded.php
    └── AppointmentBooked.php
```

---

## 👨‍💻 Developer

Built as a graduation project for a PHP Laravel course.

---

## 📄 License

This project is open source and available for educational purposes.
