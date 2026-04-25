# TourEase - Batticaloa Tourist Day-Visit Planner

A professional web application for tourists visiting Batticaloa, Sri Lanka. This system helps users discover tourist attractions and plan a practical one-day itinerary.

## Project Overview

TourEase is built with **Core PHP** and **MySQL**, providing a lightweight and efficient solution for local tourism planning. It features a curated list of locations within a 25km radius of Batticaloa town, categorized by nature, history, and culture.

## Key Features

- **Explore Places**: Browse through historical sites, beaches, and cultural landmarks.
- **Trip Planner**: Select multiple locations to generate a realistic one-day travel itinerary.
- **User Authentication**: Register and login to save your custom trip plans.
- **Admin Dashboard**: Manage places, categories, and view user-generated plans.
- **Dynamic Itinerary**: Automated sorting of visits based on distance and travel buffers.

## Technology Stack

- **Backend**: Core PHP 8.x
- **Database**: MySQL (MariaDB)
- **Frontend**: Bootstrap 5, FontAwesome 6, Google Fonts
- **Architecture**: Plain MVC-inspired PHP structure

## Installation

1. Clone or download the repository to your local server (e.g., XAMPP/htdocs).
2. Import the database schema from `database/tourEase_update.sql` into your MySQL server.
3. Configure your database connection in `includes/db.php`.
4. Access the application at `http://localhost/tourEase/`.

## Database Configuration

- **Database Name**: `tourEase`
- **Host**: `localhost`
- **Username**: `root`
- **Password**: `empty`

## Role Management

- **Guests**: Can browse places and use the planner.
- **Registered Users**: Can save generated itineraries to their profile.
- **Administrators**: Access to the admin dashboard for CRUD operations on tourist locations.
