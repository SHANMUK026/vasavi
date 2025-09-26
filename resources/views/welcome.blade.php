<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Expense Tracker API</title>
        <style>
            body {
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                margin: 0;
                padding: 0;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                min-height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
            }
            .container {
                background: white;
                padding: 3rem;
                border-radius: 15px;
                box-shadow: 0 20px 40px rgba(0,0,0,0.1);
                text-align: center;
                max-width: 600px;
                margin: 2rem;
            }
            h1 {
                color: #333;
                margin-bottom: 1rem;
                font-size: 2.5rem;
            }
            .subtitle {
                color: #666;
                font-size: 1.2rem;
                margin-bottom: 2rem;
            }
            .features {
                text-align: left;
                margin: 2rem 0;
            }
            .features h3 {
                color: #333;
                margin-bottom: 1rem;
            }
            .features ul {
                list-style: none;
                padding: 0;
            }
            .features li {
                padding: 0.5rem 0;
                color: #666;
                position: relative;
                padding-left: 1.5rem;
            }
            .features li:before {
                content: "✓";
                color: #4CAF50;
                font-weight: bold;
                position: absolute;
                left: 0;
            }
            .api-info {
                background: #f8f9fa;
                padding: 1.5rem;
                border-radius: 10px;
                margin: 2rem 0;
            }
            .api-info h3 {
                color: #333;
                margin-bottom: 1rem;
            }
            .endpoint {
                background: #e9ecef;
                padding: 0.5rem 1rem;
                border-radius: 5px;
                margin: 0.5rem 0;
                font-family: 'Courier New', monospace;
                font-size: 0.9rem;
            }
            .credentials {
                background: #fff3cd;
                border: 1px solid #ffeaa7;
                padding: 1rem;
                border-radius: 5px;
                margin: 1rem 0;
            }
            .credentials h4 {
                margin-top: 0;
                color: #856404;
            }
        </style>
    </head>
    <body>
        <div class="container">
            <h1>💰 Expense Tracker API</h1>
            <p class="subtitle">Multi-User Expense & Budget Management System</p>
            
            <div class="features">
                <h3>🚀 Features</h3>
                <ul>
                    <li>JWT Authentication with Role-based Access Control</li>
                    <li>Expense Management with Categories</li>
                    <li>Budget Tracking & Reports</li>
                    <li>CSV, PDF & Excel Export</li>
                    <li>Admin Panel for User Management</li>
                    <li>RESTful API for Mobile Integration</li>
                    <li>AJAX Support for Dynamic Updates</li>
                </ul>
            </div>

            <div class="api-info">
                <h3>📡 API Endpoints</h3>
                <div class="endpoint">POST /api/register</div>
                <div class="endpoint">POST /api/login</div>
                <div class="endpoint">GET /api/expenses</div>
                <div class="endpoint">GET /api/categories</div>
                <div class="endpoint">GET /api/export/expenses/csv</div>
                <div class="endpoint">GET /api/admin/users</div>
            </div>

            <div class="credentials">
                <h4>🔑 Default Admin Credentials</h4>
                <p><strong>Email:</strong> admin@expensetracker.com</p>
                <p><strong>Password:</strong> password</p>
            </div>

            <div class="credentials">
                <h4>👤 Sample User Credentials</h4>
                <p><strong>Email:</strong> john@example.com</p>
                <p><strong>Password:</strong> password</p>
            </div>

            <p style="color: #666; margin-top: 2rem;">
                Built with Laravel {{ app()->version() }} & JWT Authentication
            </p>
        </div>
    </body>
</html>
