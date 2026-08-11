<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Db_setup extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    public function index() {
        $sql = file_get_contents(FCPATH . 'laundry_db.sql');
        if (!$sql) {
            echo "<h1>Error</h1><p>laundry_db.sql file not found in root directory!</p>";
            return;
        }

        // Separate SQL statements
        $queries = array_filter(array_map('trim', explode(';', $sql)));

        $success_count = 0;
        $error_count = 0;
        $errors = array();

        foreach ($queries as $query) {
            if (empty($query)) continue;
            // Ignore SET comments/foreign key checks if needed
            if (strpos($query, 'SET FOREIGN_KEY_CHECKS') === 0) continue;

            if ($this->db->query($query)) {
                $success_count++;
            } else {
                $error_count++;
                $errors[] = $this->db->error();
            }
        }

        echo "<!DOCTYPE html>
        <html>
        <head>
            <title>Laundry Database Setup</title>
            <style>
                body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; background: #0f172a; color: #f8fafc; padding: 40px; }
                .card { max-width: 600px; margin: 0 auto; background: #1e293b; border-radius: 16px; padding: 32px; box-shadow: 0 10px 25px rgba(0,0,0,0.5); border: 1px solid #334155; }
                h1 { color: #38bdf8; margin-top: 0; }
                .success { color: #4ade80; font-weight: bold; }
                .btn { display: inline-block; background: #3b82f6; color: white; text-decoration: none; padding: 12px 24px; border-radius: 8px; font-weight: bold; margin-top: 20px; }
                .btn:hover { background: #2563eb; }
            </style>
        </head>
        <body>
            <div class='card'>
                <h1>🧺 Laundry App Database Installer</h1>
                <p>Database initialization process completed!</p>
                <ul>
                    <li>Queries Executed: <strong>" . ($success_count + $error_count) . "</strong></li>
                    <li class='success'>Successful: <strong>$success_count</strong></li>
                    <li>Errors/Skipped: <strong>$error_count</strong></li>
                </ul>";

        if ($error_count > 0) {
            echo "<details><summary style='color:#f87171; cursor:pointer;'>View Error Log</summary><pre style='background:#0f172a; padding:10px; border-radius:8px; font-size:12px; color:#fca5a5;'>";
            print_r($errors);
            echo "</pre></details>";
        }

        echo "  <p>Admin Login Credentials:</p>
                <div style='background:#0f172a; padding:14px; border-radius:8px; font-size:14px;'>
                    <strong>Email:</strong> admin@laundry.com<br>
                    <strong>Password:</strong> admin123
                </div>
                <a href='" . site_url('admin/login') . "' class='btn'>Go to Admin Portal &rarr;</a>
            </div>
        </body>
        </html>";
    }
}
