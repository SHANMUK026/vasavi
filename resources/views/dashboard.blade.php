<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Expense Tracker Dashboard</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f7fa;
            color: #333;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .header {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        
        .header h1 {
            color: #2c3e50;
            margin-bottom: 10px;
        }
        
        .user-info {
            color: #7f8c8d;
        }
        
        .logout-btn {
            background: #e74c3c;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 5px;
            cursor: pointer;
            float: right;
            margin-top: -40px;
        }
        
        .logout-btn:hover {
            background: #c0392b;
        }
        
        .main-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        
        .card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .card h3 {
            color: #2c3e50;
            margin-bottom: 15px;
            border-bottom: 2px solid #3498db;
            padding-bottom: 10px;
        }
        
        .form-group {
            margin-bottom: 15px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 5px;
            color: #555;
            font-weight: 500;
        }
        
        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
        }
        
        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #3498db;
            box-shadow: 0 0 5px rgba(52, 152, 219, 0.3);
        }
        
        .btn {
            background: #3498db;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            transition: background 0.3s;
        }
        
        .btn:hover {
            background: #2980b9;
        }
        
        .btn-success {
            background: #27ae60;
        }
        
        .btn-success:hover {
            background: #229954;
        }
        
        .btn-danger {
            background: #e74c3c;
        }
        
        .btn-danger:hover {
            background: #c0392b;
        }
        
        .expenses-list {
            max-height: 400px;
            overflow-y: auto;
        }
        
        .expense-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px;
            border-bottom: 1px solid #eee;
        }
        
        .expense-item:last-child {
            border-bottom: none;
        }
        
        .expense-info {
            flex: 1;
        }
        
        .expense-category {
            font-weight: bold;
            color: #3498db;
        }
        
        .expense-amount {
            font-weight: bold;
            color: #e74c3c;
        }
        
        .expense-date {
            color: #7f8c8d;
            font-size: 12px;
        }
        
        .expense-actions {
            display: flex;
            gap: 5px;
        }
        
        .alert {
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 15px;
        }
        
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 20px;
        }
        
        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            text-align: center;
        }
        
        .stat-value {
            font-size: 2em;
            font-weight: bold;
            color: #3498db;
        }
        
        .stat-label {
            color: #7f8c8d;
            margin-top: 5px;
        }
        
        .loading {
            text-align: center;
            padding: 20px;
            color: #7f8c8d;
        }
        
        @media (max-width: 768px) {
            .main-content {
                grid-template-columns: 1fr;
            }
            
            .stats {
                grid-template-columns: repeat(2, 1fr);
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>💰 Expense Tracker Dashboard</h1>
            <div class="user-info">
                Welcome, <span id="userName">Loading...</span>
            </div>
            <button class="logout-btn" onclick="logout()">Logout</button>
        </div>
        
        <div class="stats" id="statsContainer">
            <div class="stat-card">
                <div class="stat-value" id="totalExpenses">$0.00</div>
                <div class="stat-label">Total Expenses</div>
            </div>
            <div class="stat-card">
                <div class="stat-value" id="expenseCount">0</div>
                <div class="stat-label">Number of Expenses</div>
            </div>
            <div class="stat-card">
                <div class="stat-value" id="averageExpense">$0.00</div>
                <div class="stat-label">Average Expense</div>
            </div>
        </div>
        
        <div class="main-content">
            <div class="card">
                <h3>➕ Add New Expense</h3>
                <div id="alertContainer"></div>
                <form id="expenseForm">
                    <div class="form-group">
                        <label for="category">Category:</label>
                        <select id="category" name="category_id" required>
                            <option value="">Select Category</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="amount">Amount:</label>
                        <input type="number" id="amount" name="amount" step="0.01" min="0.01" required>
                    </div>
                    <div class="form-group">
                        <label for="expense_date">Date:</label>
                        <input type="date" id="expense_date" name="expense_date" required>
                    </div>
                    <div class="form-group">
                        <label for="description">Description:</label>
                        <textarea id="description" name="description" rows="3"></textarea>
                    </div>
                    <button type="submit" class="btn btn-success">Add Expense</button>
                </form>
            </div>
            
            <div class="card">
                <h3>📋 Recent Expenses</h3>
                <div class="expenses-list" id="expensesList">
                    <div class="loading">Loading expenses...</div>
                </div>
            </div>
        </div>
    </div>

    <script>
        let authToken = localStorage.getItem('authToken');
        let currentUser = null;
        
        // Check if user is logged in
        if (!authToken) {
            window.location.href = '/';
        }
        
        // Initialize dashboard
        document.addEventListener('DOMContentLoaded', function() {
            loadUserProfile();
            loadCategories();
            loadExpenses();
            loadStatistics();
            
            // Set today's date as default
            document.getElementById('expense_date').value = new Date().toISOString().split('T')[0];
        });
        
        // Load user profile
        async function loadUserProfile() {
            try {
                const response = await fetch('/api/user-profile', {
                    headers: {
                        'Authorization': 'Bearer ' + authToken,
                        'Accept': 'application/json'
                    }
                });
                
                if (response.ok) {
                    currentUser = await response.json();
                    document.getElementById('userName').textContent = currentUser.name;
                } else {
                    logout();
                }
            } catch (error) {
                console.error('Error loading user profile:', error);
                logout();
            }
        }
        
        // Load categories
        async function loadCategories() {
            try {
                const response = await fetch('/api/categories', {
                    headers: {
                        'Authorization': 'Bearer ' + authToken,
                        'Accept': 'application/json'
                    }
                });
                
                if (response.ok) {
                    const categories = await response.json();
                    const categorySelect = document.getElementById('category');
                    
                    categories.forEach(category => {
                        const option = document.createElement('option');
                        option.value = category.id;
                        option.textContent = category.name;
                        categorySelect.appendChild(option);
                    });
                }
            } catch (error) {
                console.error('Error loading categories:', error);
            }
        }
        
        // Load expenses
        async function loadExpenses() {
            try {
                const response = await fetch('/api/expenses', {
                    headers: {
                        'Authorization': 'Bearer ' + authToken,
                        'Accept': 'application/json'
                    }
                });
                
                if (response.ok) {
                    const data = await response.json();
                    displayExpenses(data.data);
                }
            } catch (error) {
                console.error('Error loading expenses:', error);
            }
        }
        
        // Load statistics
        async function loadStatistics() {
            try {
                const response = await fetch('/api/expenses-statistics', {
                    headers: {
                        'Authorization': 'Bearer ' + authToken,
                        'Accept': 'application/json'
                    }
                });
                
                if (response.ok) {
                    const stats = await response.json();
                    document.getElementById('totalExpenses').textContent = '$' + parseFloat(stats.total_expenses).toFixed(2);
                    document.getElementById('expenseCount').textContent = stats.expense_count;
                    document.getElementById('averageExpense').textContent = '$' + parseFloat(stats.average_expense).toFixed(2);
                }
            } catch (error) {
                console.error('Error loading statistics:', error);
            }
        }
        
        // Display expenses
        function displayExpenses(expenses) {
            const expensesList = document.getElementById('expensesList');
            
            if (expenses.length === 0) {
                expensesList.innerHTML = '<div class="loading">No expenses found. Add your first expense!</div>';
                return;
            }
            
            expensesList.innerHTML = expenses.map(expense => `
                <div class="expense-item">
                    <div class="expense-info">
                        <div class="expense-category">${expense.category.name}</div>
                        <div>${expense.description || 'No description'}</div>
                        <div class="expense-date">${new Date(expense.expense_date).toLocaleDateString()}</div>
                    </div>
                    <div class="expense-amount">$${parseFloat(expense.amount).toFixed(2)}</div>
                    <div class="expense-actions">
                        <button class="btn btn-danger" onclick="deleteExpense(${expense.id})">Delete</button>
                    </div>
                </div>
            `).join('');
        }
        
        // Add expense form submission
        document.getElementById('expenseForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const expenseData = {
                category_id: formData.get('category_id'),
                amount: formData.get('amount'),
                expense_date: formData.get('expense_date'),
                description: formData.get('description')
            };
            
            try {
                const response = await fetch('/api/expenses', {
                    method: 'POST',
                    headers: {
                        'Authorization': 'Bearer ' + authToken,
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify(expenseData)
                });
                
                const result = await response.json();
                
                if (response.ok) {
                    showAlert('Expense added successfully!', 'success');
                    this.reset();
                    document.getElementById('expense_date').value = new Date().toISOString().split('T')[0];
                    loadExpenses();
                    loadStatistics();
                } else {
                    showAlert(result.message || 'Error adding expense', 'error');
                }
            } catch (error) {
                console.error('Error adding expense:', error);
                showAlert('Error adding expense', 'error');
            }
        });
        
        // Delete expense
        async function deleteExpense(expenseId) {
            if (!confirm('Are you sure you want to delete this expense?')) {
                return;
            }
            
            try {
                const response = await fetch(`/api/expenses/${expenseId}`, {
                    method: 'DELETE',
                    headers: {
                        'Authorization': 'Bearer ' + authToken,
                        'Accept': 'application/json'
                    }
                });
                
                if (response.ok) {
                    showAlert('Expense deleted successfully!', 'success');
                    loadExpenses();
                    loadStatistics();
                } else {
                    showAlert('Error deleting expense', 'error');
                }
            } catch (error) {
                console.error('Error deleting expense:', error);
                showAlert('Error deleting expense', 'error');
            }
        }
        
        // Show alert
        function showAlert(message, type) {
            const alertContainer = document.getElementById('alertContainer');
            const alertDiv = document.createElement('div');
            alertDiv.className = `alert alert-${type}`;
            alertDiv.textContent = message;
            
            alertContainer.innerHTML = '';
            alertContainer.appendChild(alertDiv);
            
            setTimeout(() => {
                alertDiv.remove();
            }, 5000);
        }
        
        // Logout
        async function logout() {
            try {
                await fetch('/api/logout', {
                    method: 'POST',
                    headers: {
                        'Authorization': 'Bearer ' + authToken,
                        'Accept': 'application/json'
                    }
                });
            } catch (error) {
                console.error('Error logging out:', error);
            } finally {
                localStorage.removeItem('authToken');
                window.location.href = '/';
            }
        }
    </script>
</body>
</html>
