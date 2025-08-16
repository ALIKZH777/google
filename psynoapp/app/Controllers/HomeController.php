<?php

namespace App\Controllers;

class HomeController {
    public function index() {
        // This method will render the home page
        require_once __DIR__ . '/../../templates/home.php';
    }

    public function userDashboard() {
        // Add logic to check if user is logged in
        require_once __DIR__ . '/../../templates/user/dashboard.php';
    }

    public function psychologistDashboard() {
        // Add logic to check if user is logged in and is a psychologist
        require_once __DIR__ . '/../../templates/psychologist/dashboard.php';
    }

    public function adminDashboard() {
        // Add logic to check if user is logged in and is an admin
        require_once __DIR__ . '/../../templates/admin/dashboard.php';
    }

    public function chat() {
        // Add logic to check if user is logged in
        require_once __DIR__ . '/../../templates/user/chat.php';
    }

    // Psychologist Panel Methods
    public function psychologistAppointments() {
        require_once __DIR__ . '/../../templates/psychologist/appointments.php';
    }

    public function psychologistAvailability() {
        require_once __DIR__ . '/../../templates/psychologist/availability.php';
    }

    public function psychologistClients() {
        require_once __DIR__ . '/../../templates/psychologist/clients.php';
    }

    // Admin Panel Methods
    public function adminApplications() {
        require_once __DIR__ . '/../../templates/admin/applications.php';
    }

    public function adminUserManagement() {
        require_once __DIR__ . '/../../templates/admin/user_management.php';
    }

    public function adminApiSettings() {
        require_once __DIR__ . '/../../templates/admin/api_settings.php';
    }
}
