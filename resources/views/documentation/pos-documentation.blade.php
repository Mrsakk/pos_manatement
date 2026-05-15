<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>POS Management System - Complete Documentation</title>
    <style>
        @page {
            size: A4;
            margin: 2cm;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'DejaVu Sans', Arial, Helvetica, sans-serif;
            font-size: 11pt;
            line-height: 1.6;
            color: #2c3e50;
        }
        
        .page {
            page-break-after: always;
            min-height: 95vh;
            padding: 20px;
            position: relative;
        }
        
        .page:last-child {
            page-break-after: avoid;
        }
        
        .page-number {
            position: absolute;
            bottom: 10px;
            right: 20px;
            font-size: 10pt;
            color: #888;
        }
        
        .cover-page {
            text-align: center;
            padding: 100px 50px;
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            color: white;
            min-height: 100vh;
        }
        
        .cover-title {
            font-size: 38pt;
            font-weight: bold;
            margin-bottom: 15px;
            text-transform: uppercase;
            letter-spacing: 3px;
        }
        
        .cover-subtitle {
            font-size: 18pt;
            margin-bottom: 50px;
            font-weight: 300;
        }
        
        .cover-info {
            font-size: 12pt;
            margin-top: 60px;
        }
        
        .chapter-header {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            color: white;
            padding: 20px 30px;
            text-align: center;
            font-size: 16pt;
            font-weight: bold;
            margin-bottom: 30px;
        }
        
        .content {
            padding: 20px 30px;
        }
        
        h1 {
            font-size: 22pt;
            color: #1e3c72;
            margin: 25px 0 20px 0;
            border-bottom: 3px solid #1e3c72;
            padding-bottom: 8px;
        }
        
        h2 {
            font-size: 15pt;
            color: #2a5298;
            margin: 22px 0 15px 0;
            font-weight: 600;
        }
        
        h3 {
            font-size: 12pt;
            color: #1e3c72;
            margin: 18px 0 10px 0;
            font-weight: 600;
        }
        
        h4 {
            font-size: 11pt;
            color: #2a5298;
            margin: 15px 0 8px 0;
        }
        
        p {
            margin-bottom: 12px;
            text-align: justify;
        }
        
        ul, ol {
            margin: 10px 0 15px 25px;
        }
        
        li {
            margin-bottom: 6px;
        }
        
        .highlight-box {
            background: #e8f4fd;
            border-left: 5px solid #1e3c72;
            padding: 15px 20px;
            margin: 18px 0;
            border-radius: 0 8px 8px 0;
        }
        
        .info-box {
            background: #f0f9ff;
            border-left: 5px solid #0288d1;
            padding: 15px 20px;
            margin: 18px 0;
            border-radius: 0 8px 8px 0;
        }
        
        .warning-box {
            background: #fff8e1;
            border-left: 5px solid #ffa000;
            padding: 15px 20px;
            margin: 18px 0;
            border-radius: 0 8px 8px 0;
        }
        
        .success-box {
            background: #e8f5e9;
            border-left: 5px solid #43a047;
            padding: 15px 20px;
            margin: 18px 0;
            border-radius: 0 8px 8px 0;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 18px 0;
            font-size: 9pt;
        }
        
        th {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            color: white;
            padding: 10px 12px;
            text-align: left;
            font-weight: 600;
        }
        
        td {
            padding: 8px 12px;
            border-bottom: 1px solid #e0e0e0;
        }
        
        tr:nth-child(even) {
            background: #f8f9fa;
        }
        
        .code-block {
            background: #263238;
            color: #aed581;
            padding: 12px 16px;
            margin: 15px 0;
            border-radius: 6px;
            font-family: 'Courier New', monospace;
            font-size: 8pt;
            overflow-x: auto;
            line-height: 1.5;
        }
        
        .toc {
            background: #f8f9fa;
            padding: 25px;
            margin: 20px 0;
            border-radius: 8px;
        }
        
        .toc-item {
            padding: 8px 0;
            border-bottom: 1px dashed #ddd;
            font-size: 11pt;
        }
        
        .toc-item:last-child {
            border-bottom: none;
        }
        
        .stat-grid {
            display: table;
            width: 100%;
            margin: 20px 0;
        }
        
        .stat-box {
            width: 23%;
            margin: 1%;
            padding: 20px 15px;
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            color: white;
            border-radius: 10px;
            text-align: center;
            display: inline-block;
        }
        
        .stat-box .number {
            font-size: 26pt;
            font-weight: bold;
        }
        
        .stat-box .label {
            font-size: 10pt;
            opacity: 0.95;
        }
        
        .feature-grid {
            display: table;
            width: 100%;
            margin: 18px 0;
        }
        
        .feature-item {
            width: 48%;
            padding: 15px;
            margin: 1%;
            background: #f8f9fa;
            border-radius: 8px;
            border-left: 4px solid #1e3c72;
            display: inline-block;
            vertical-align: top;
        }
        
        .feature-item h4 {
            color: #1e3c72;
            margin-bottom: 8px;
        }
        
        .two-column {
            display: table;
            width: 100%;
        }
        
        .two-column > div {
            width: 48%;
            vertical-align: top;
            padding: 0 10px;
        }
        
        .flowchart {
            background: #f8f9fa;
            border: 2px solid #1e3c72;
            border-radius: 10px;
            padding: 25px;
            margin: 20px 0;
            text-align: center;
        }
        
        .flow-box {
            display: inline-block;
            padding: 12px 20px;
            border-radius: 8px;
            margin: 8px;
            font-weight: 600;
            font-size: 10pt;
        }
        
        .flow-admin { background: #1e3c72; color: white; }
        .flow-manager { background: #43a047; color: white; }
        .flow-cashier { background: #ffa000; color: white; }
        
        .arrow { font-size: 20px; color: #1e3c72; margin: 5px; }
        
        .db-table {
            display: inline-block;
            background: white;
            border: 2px solid #1e3c72;
            border-radius: 8px;
            padding: 12px;
            margin: 8px;
            min-width: 140px;
            vertical-align: top;
        }
        
        .db-title {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            color: white;
            padding: 6px 12px;
            border-radius: 4px;
            margin-bottom: 8px;
            font-weight: 600;
            font-size: 9pt;
        }
        
        .db-field {
            font-size: 8pt;
            padding: 3px 6px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }
        
        .step-box {
            background: #f8f9fa;
            padding: 15px;
            margin: 12px 0;
            border-radius: 8px;
            border-left: 4px solid #1e3c72;
        }
        
        .step-num {
            display: inline-block;
            width: 28px;
            height: 28px;
            background: #1e3c72;
            color: white;
            border-radius: 50%;
            text-align: center;
            line-height: 28px;
            font-weight: bold;
            margin-right: 12px;
            font-size: 12pt;
        }
        
        .section-divider {
            height: 2px;
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            margin: 25px 0;
        }
        
        .lesson-box {
            background: linear-gradient(135deg, #f5f7fa 0%, #e4e8ec 100%);
            border-radius: 10px;
            padding: 20px;
            margin: 18px 0;
            border: 1px solid #ddd;
        }
        
        .key-point {
            background: #fff3e0;
            border-left: 4px solid #ff9800;
            padding: 10px 15px;
            margin: 10px 0;
            border-radius: 0 6px 6px 0;
        }
        
        .footer {
            text-align: center;
            padding: 30px;
            color: #666;
            font-size: 10pt;
        }
    </style>
</head>
<body>
    <!-- Page 1: Cover -->
    <div class="page">
        <div class="cover-page">
            <div style="font-size: 60px; margin-bottom: 20px;">&#128722;</div>
            <div class="cover-title">POS Management System</div>
            <div class="cover-subtitle">Complete Technical Documentation</div>
            <div style="font-size: 14pt; margin-top: 30px;">
                Laravel 13 &bull; Bootstrap 5 &bull; MySQL &bull; JavaScript
            </div>
            <div class="cover-info">
                <p><strong>Generated:</strong> {{ $generatedDate }}</p>
                <p><strong>Version:</strong> 1.0.0</p>
            </div>
        </div>
        <div class="page-number">1</div>
    </div>
    
    <!-- Page 2: Table of Contents -->
    <div class="page">
        <div class="chapter-header">Table of Contents</div>
        <div class="content">
            <h1>Contents</h1>
            <div class="toc">
                <div class="toc-item">1. Executive Summary</div>
                <div class="toc-item">2. Project Overview & Business Benefits</div>
                <div class="toc-item">3. Technology Stack & System Requirements</div>
                <div class="toc-item">4. Database Architecture</div>
                <div class="toc-item">5. User Roles & Access Control</div>
                <div class="toc-item">6. Core Features Overview</div>
                <div class="toc-item">7. Controllers & Models</div>
                <div class="toc-item">8. Routes & API Endpoints</div>
                <div class="toc-item">9. Installation Guide</div>
                <div class="toc-item">10. User Guide</div>
                <div class="toc-item">11. Learning Module: Laravel Basics</div>
                <div class="toc-item">12. Learning Module: Database & Migrations</div>
                <div class="toc-item">13. Learning Module: Models & Relationships</div>
                <div class="toc-item">14. Learning Module: Controllers</div>
                <div class="toc-item">15. Learning Module: Frontend & Blade</div>
                <div class="toc-item">16. Learning Module: POS Implementation</div>
                <div class="toc-item">17. Learning Module: Reports & Analytics</div>
                <div class="toc-item">18. Learning Module: Security</div>
                <div class="toc-item">19. Best Practices & Deployment</div>
            </div>
        </div>
        <div class="page-number">2</div>
    </div>
    
    <!-- Page 3: Executive Summary -->
    <div class="page">
        <div class="chapter-header">Chapter 1: Executive Summary</div>
        <div class="content">
            <h1>1. Executive Summary</h1>
            
            <p>The <strong>POS (Point of Sale) Management System</strong> is a comprehensive, full-stack web application built with modern technologies to revolutionize retail and service business operations. This system provides an elegant solution for managing daily sales, inventory, customers, and reporting.</p>
            
            <h2>1.1 Project Vision</h2>
            <div class="highlight-box">
                Our vision is to create an intuitive, powerful, and scalable solution that empowers business owners to focus on serving customers while leaving the complexities of inventory management, sales tracking, and reporting to automation.
            </div>
            
            <h2>1.2 Current System Statistics</h2>
            <div class="stat-grid">
                <div class="stat-box">
                    <div class="number">{{ $categories->count() }}</div>
                    <div class="label">Categories</div>
                </div>
                <div class="stat-box">
                    <div class="number">{{ $productsCount }}</div>
                    <div class="label">Products</div>
                </div>
                <div class="stat-box">
                    <div class="number">{{ $customersCount }}</div>
                    <div class="label">Customers</div>
                </div>
                <div class="stat-box">
                    <div class="number">{{ $ordersCount }}</div>
                    <div class="label">Orders</div>
                </div>
            </div>
            
            <h2>1.3 Key Highlights</h2>
            <div class="two-column">
                <div>
                    <h4>Modern Technology</h4>
                    <ul>
                        <li>Laravel 13 - Elegant PHP framework</li>
                        <li>Bootstrap 5 - Responsive UI</li>
                        <li>MySQL - Robust database</li>
                        <li>JavaScript - Interactive features</li>
                    </ul>
                </div>
                <div>
                    <h4>Business Intelligence</h4>
                    <ul>
                        <li>Real-time dashboards</li>
                        <li>Daily & monthly reports</li>
                        <li>Product analytics</li>
                        <li>Customer insights</li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="page-number">3</div>
    </div>
    
    <!-- Page 4: Project Overview -->
    <div class="page">
        <div class="chapter-header">Chapter 2: Project Overview</div>
        <div class="content">
            <h1>2. Project Overview & Business Benefits</h1>
            
            <h2>2.1 Why This System Matters</h2>
            <p>Traditional retail operations rely on manual processes - paper receipts, spreadsheets, and mental calculations. Modern business demands automation for efficiency, accuracy, and growth. The POS Management System addresses these needs through intelligent automation.</p>
            
            <h2>2.2 Business Benefits</h2>
            
            <div class="feature-grid">
                <div class="feature-item">
                    <h4>Faster Transactions</h4>
                    <p>Process sales quickly with an intuitive interface, reducing customer wait time significantly.</p>
                </div>
                <div class="feature-item">
                    <h4>Real-time Inventory</h4>
                    <p>Track stock levels automatically as sales are made. Never run out of popular items.</p>
                </div>
                <div class="feature-item">
                    <h4>Multiple Payment Methods</h4>
                    <p>Accept Cash, Card, and Bank Transfer payments seamlessly.</p>
                </div>
                <div class="feature-item">
                    <h4>Customer Management</h4>
                    <p>Maintain customer database with purchase history for personalized service.</p>
                </div>
            </div>
            
            <h2>2.3 Technical Benefits</h2>
            <ul>
                <li>Modern, responsive design works on all devices</li>
                <li>Dark mode support for reduced eye strain</li>
                <li>Secure against common vulnerabilities</li>
                <li>Scalable architecture for business growth</li>
                <li>Role-based access control for team management</li>
            </ul>
            
            <h2>2.4 Educational Value</h2>
            <div class="info-box">
                This project demonstrates modern web development including MVC architecture, database design, RESTful routing, authentication, and responsive design - perfect for learning Laravel and web development.
            </div>
        </div>
        <div class="page-number">4</div>
    </div>
    
    <!-- Page 5: System Requirements -->
    <div class="page">
        <div class="chapter-header">Chapter 3: Technology Stack</div>
        <div class="content">
            <h1>3. Technology Stack & Requirements</h1>
            
            <h2>3.1 Server Requirements</h2>
            <table>
                <tr><th>Component</th><th>Minimum</th><th>Recommended</th></tr>
                <tr><td>PHP</td><td>8.1</td><td>8.3+</td></tr>
                <tr><td>MySQL</td><td>5.7</td><td>8.0+</td></tr>
                <tr><td>RAM</td><td>512 MB</td><td>2 GB+</td></tr>
                <tr><td>Web Server</td><td>Apache/Nginx</td><td>Apache/Nginx</td></tr>
            </table>
            
            <h2>3.2 Technology Stack</h2>
            <ul>
                <li><strong>Laravel 13:</strong> PHP framework with elegant syntax</li>
                <li><strong>Bootstrap 5:</strong> CSS framework for responsive design</li>
                <li><strong>MySQL:</strong> Relational database management</li>
                <li><strong>JavaScript:</strong> Interactive frontend functionality</li>
            </ul>
            
            <h2>3.3 Required PHP Extensions</h2>
            <ul>
                <li>BCMath, Ctype, Fileinfo, JSON</li>
                <li>Mbstring, OpenSSL, PDO, Tokenizer</li>
                <li>cURL, DOM, XML, Zip</li>
            </ul>
            
            <div class="success-box">
                <strong>Browser Support:</strong> Works on Chrome, Firefox, Safari, Edge, and Opera. Minimum resolution: 1024x768.
            </div>
        </div>
        <div class="page-number">5</div>
    </div>
    
    <!-- Page 6: Database -->
    <div class="page">
        <div class="chapter-header">Chapter 4: Database Architecture</div>
        <div class="content">
            <h1>4. Database Architecture</h1>
            
            <h2>4.1 Database Overview</h2>
            <p>Our database follows normalization principles to ensure data integrity while maintaining optimal query performance.</p>
            
            <h2>4.2 Database Schema</h2>
            
            <div style="text-align: center; margin: 20px 0;">
                <div class="db-table">
                    <div class="db-title">users</div>
                    <div class="db-field">id (PK)</div>
                    <div class="db-field">name</div>
                    <div class="db-field">email</div>
                    <div class="db-field">password</div>
                    <div class="db-field">role_id (FK)</div>
                    <div class="db-field">profile_image</div>
                </div>
                <span class="arrow">&#8594;</span>
                <div class="db-table">
                    <div class="db-title">roles</div>
                    <div class="db-field">id (PK)</div>
                    <div class="db-field">name</div>
                </div>
                <span class="arrow">&#8594;</span>
                <div class="db-table">
                    <div class="db-title">orders</div>
                    <div class="db-field">id (PK)</div>
                    <div class="db-field">order_number</div>
                    <div class="db-field">user_id (FK)</div>
                    <div class="db-field">customer_id (FK)</div>
                    <div class="db-field">total</div>
                    <div class="db-field">payment_method</div>
                </div>
            </div>
            
            <div style="text-align: center; margin: 20px 0;">
                <div class="db-table">
                    <div class="db-title">products</div>
                    <div class="db-field">id (PK)</div>
                    <div class="db-field">product_code</div>
                    <div class="db-field">name</div>
                    <div class="db-field">category_id (FK)</div>
                    <div class="db-field">price</div>
                    <div class="db-field">stock_quantity</div>
                </div>
                <span class="arrow">&#8596;</span>
                <div class="db-table">
                    <div class="db-title">order_details</div>
                    <div class="db-field">id (PK)</div>
                    <div class="db-field">order_id (FK)</div>
                    <div class="db-field">product_id (FK)</div>
                    <div class="db-field">quantity</div>
                    <div class="db-field">subtotal</div>
                </div>
                <span class="arrow">&#8596;</span>
                <div class="db-table">
                    <div class="db-title">categories</div>
                    <div class="db-field">id (PK)</div>
                    <div class="db-field">name</div>
                    <div class="db-field">description</div>
                </div>
            </div>
            
            <h2>4.3 Key Tables</h2>
            <table>
                <tr><th>Table</th><th>Purpose</th></tr>
                <tr><td>users</td><td>System users (admins, managers, cashiers)</td></tr>
                <tr><td>roles</td><td>User roles (Admin, Manager, Cashier)</td></tr>
                <tr><td>products</td><td>Product catalog with pricing and stock</td></tr>
                <tr><td>categories</td><td>Product categorization</td></tr>
                <tr><td>customers</td><td>Customer information and contact details</td></tr>
                <tr><td>orders</td><td>Sales transactions</td></tr>
                <tr><td>order_details</td><td>Individual items in each order</td></tr>
                <tr><td>settings</td><td>System configuration</td></tr>
            </table>
        </div>
        <div class="page-number">6</div>
    </div>
    
    <!-- Page 7: User Roles -->
    <div class="page">
        <div class="chapter-header">Chapter 5: User Roles & Access</div>
        <div class="content">
            <h1>5. User Roles & Access Control</h1>
            
            <h2>5.1 Role Hierarchy</h2>
            
            <div class="flowchart">
                <div class="flow-box flow-admin">Administrator</div>
                <div style="font-size: 20px; color: #1e3c72;">&#8595;</div>
                <div class="flow-box flow-manager">Manager</div>
                <div style="font-size: 20px; color: #1e3c72;">&#8595;</div>
                <div class="flow-box flow-cashier">Cashier</div>
            </div>
            
            <h2>5.2 Role Permissions</h2>
            
            <h3>Administrator</h3>
            <ul>
                <li>Full system access and configuration</li>
                <li>User account management</li>
                <li>All reports and analytics</li>
                <li>System backup and settings</li>
                <li>Product, category, customer management</li>
            </ul>
            
            <h3>Manager</h3>
            <ul>
                <li>Daily sales monitoring</li>
                <li>Product and category management</li>
                <li>Customer data management</li>
                <li>Order management</li>
                <li>Reports generation</li>
            </ul>
            
            <h3>Cashier</h3>
            <ul>
                <li>Process sales transactions</li>
                <li>Product search and selection</li>
                <li>Payment processing</li>
                <li>View own transaction history</li>
            </ul>
            
            <h2>5.3 Access Control Matrix</h2>
            <table>
                <tr><th>Feature</th><th>Admin</th><th>Manager</th><th>Cashier</th></tr>
                <tr><td>Dashboard</td><td>&#10004;</td><td>&#10004;</td><td>&#10004;</td></tr>
                <tr><td>POS Terminal</td><td>&#10004;</td><td>&#10004;</td><td>&#10004;</td></tr>
                <tr><td>Products</td><td>&#10004;</td><td>&#10004;</td><td>&#10004;</td></tr>
                <tr><td>Categories</td><td>&#10004;</td><td>&#10004;</td><td>-</td></tr>
                <tr><td>Customers</td><td>&#10004;</td><td>&#10004;</td><td>View</td></tr>
                <tr><td>Orders</td><td>&#10004;</td><td>&#10004;</td><td>Own</td></tr>
                <tr><td>Reports</td><td>&#10004;</td><td>&#10004;</td><td>Limited</td></tr>
                <tr><td>User Management</td><td>&#10004;</td><td>-</td><td>-</td></tr>
                <tr><td>Settings</td><td>&#10004;</td><td>Limited</td><td>Profile</td></tr>
            </table>
        </div>
        <div class="page-number">7</div>
    </div>
    
    <!-- Page 8: Core Features -->
    <div class="page">
        <div class="chapter-header">Chapter 6: Core Features</div>
        <div class="content">
            <h1>6. Core Features</h1>
            
            <h2>6.1 Dashboard</h2>
            <p>The command center providing real-time business insights:</p>
            <ul>
                <li>Today's sales total and order count</li>
                <li>Product catalog overview</li>
                <li>Customer metrics</li>
                <li>Recent transactions list</li>
                <li>30-day sales trend chart</li>
            </ul>
            
            <h2>6.2 Point of Sale (POS)</h2>
            <p>The heart of the system - fast, efficient sales processing:</p>
            <ul>
                <li>Category-based product navigation</li>
                <li>Instant product search</li>
                <li>One-click add to cart</li>
                <li>Real-time cart management</li>
                <li>Customer selection (optional)</li>
                <li>Multiple payment methods (Cash, Card, Transfer)</li>
                <li>Automatic change calculation</li>
            </ul>
            
            <h2>6.3 Product Management</h2>
            <div class="info-box">
                Complete CRUD operations for your product catalog with image upload, stock tracking, and search functionality.
            </div>
            
            <h2>6.4 Category Management</h2>
            <p>Organize products into logical categories for easier browsing and management.</p>
            
            <h2>6.5 Customer Management</h2>
            <p>Build customer relationships with comprehensive data tracking:</p>
            <ul>
                <li>Unique customer codes</li>
                <li>Contact information storage</li>
                <li>Purchase history tracking</li>
                <li>Spending analytics</li>
            </ul>
        </div>
        <div class="page-number">8</div>
    </div>
    
    <!-- Page 9: More Features -->
    <div class="page">
        <div class="content">
            <h2>6.6 Order Management</h2>
            <ul>
                <li>Order listing with filters</li>
                <li>Date range filtering</li>
                <li>Order detail viewing</li>
                <li>Cancellation with stock restoration</li>
            </ul>
            
            <h2>6.7 Reporting & Analytics</h2>
            
            <h3>Daily Reports</h3>
            <ul>
                <li>Sales summary and totals</li>
                <li>Transaction details</li>
                <li>Top-selling products</li>
                <li>Payment method breakdown</li>
            </ul>
            
            <h3>Monthly Reports</h3>
            <ul>
                <li>Monthly revenue analysis</li>
                <li>Daily breakdown</li>
                <li>Category performance</li>
                <li>Trend comparisons</li>
            </ul>
            
            <h2>6.8 Settings</h2>
            <div class="two-column">
                <div>
                    <h4>General</h4>
                    <p>Store name, currency, timezone</p>
                </div>
                <div>
                    <h4>Appearance</h4>
                    <p>Light/Dark theme, colors</p>
                </div>
            </div>
            <div class="two-column">
                <div>
                    <h4>Notifications</h4>
                    <p>Alerts and sounds</p>
                </div>
                <div>
                    <h4>Security</h4>
                    <p>Password policy, sessions</p>
                </div>
            </div>
        </div>
        <div class="page-number">9</div>
    </div>
    
    <!-- Page 10: Controllers & Models -->
    <div class="page">
        <div class="chapter-header">Chapter 7: Controllers & Models</div>
        <div class="content">
            <h1>7. Controllers & Models</h1>
            
            <h2>7.1 Controllers</h2>
            <table>
                <tr><th>Controller</th><th>Purpose</th></tr>
                <tr><td>AuthController</td><td>Login, logout, authentication</td></tr>
                <tr><td>DashboardController</td><td>Dashboard statistics</td></tr>
                <tr><td>PosController</td><td>Point of sale operations</td></tr>
                <tr><td>ProductController</td><td>Product CRUD operations</td></tr>
                <tr><td>CategoryController</td><td>Category management</td></tr>
                <tr><td>CustomerController</td><td>Customer management</td></tr>
                <tr><td>OrderController</td><td>Order management</td></tr>
                <tr><td>ReportController</td><td>Reports generation</td></tr>
                <tr><td>ProfileController</td><td>User profile management</td></tr>
                <tr><td>SettingsController</td><td>System settings</td></tr>
            </table>
            
            <h2>7.2 Models</h2>
            <table>
                <tr><th>Model</th><th>Relationships</th></tr>
                <tr><td>User</td><td>belongsTo Role, hasMany Orders</td></tr>
                <tr><td>Product</td><td>belongsTo Category, hasMany OrderDetails</td></tr>
                <tr><td>Category</td><td>hasMany Products</td></tr>
                <tr><td>Customer</td><td>hasMany Orders</td></tr>
                <tr><td>Order</td><td>belongsTo User, Customer; hasMany Details</td></tr>
                <tr><td>OrderDetail</td><td>belongsTo Order, Product</td></tr>
            </table>
            
            <h2>7.3 Key Business Logic</h2>
            <div class="code-block">
// Product stock reduction
public function reduceStock(int $quantity): bool {
    if ($this->stock_quantity >= $quantity) {
        $this->decrement('stock_quantity', $quantity);
        return true;
    }
    return false;
}

// Order number generation
public static function generateOrderNumber() {
    return 'ORD-' . date('Ymd') . '-' . str_pad(
        static::whereDate('created_at', today())->count() + 1,
        4, '0', STR_PAD_LEFT
    );
}
            </div>
        </div>
        <div class="page-number">10</div>
    </div>
    
    <!-- Page 11: Routes -->
    <div class="page">
        <div class="chapter-header">Chapter 8: Routes</div>
        <div class="content">
            <h1>8. Routes & API Endpoints</h1>
            
            <h2>8.1 Authentication Routes</h2>
            <table>
                <tr><th>Method</th><th>URI</th><th>Controller</th></tr>
                <tr><td>GET</td><td>/login</td><td>AuthController@showLoginForm</td></tr>
                <tr><td>POST</td><td>/login</td><td>AuthController@login</td></tr>
                <tr><td>POST</td><td>/logout</td><td>AuthController@logout</td></tr>
            </table>
            
            <h2>8.2 Main Routes</h2>
            <table>
                <tr><th>Method</th><th>URI</th><th>Controller</th></tr>
                <tr><td>GET</td><td>/dashboard</td><td>DashboardController</td></tr>
                <tr><td>GET</td><td>/pos</td><td>PosController</td></tr>
                <tr><td>POST</td><td>/pos/process</td><td>PosController@processSale</td></tr>
                <tr><td>GET</td><td>/products</td><td>ProductController</td></tr>
                <tr><td>GET</td><td>/categories</td><td>CategoryController</td></tr>
                <tr><td>GET</td><td>/customers</td><td>CustomerController</td></tr>
                <tr><td>GET</td><td>/orders</td><td>OrderController</td></tr>
                <tr><td>GET</td><td>/reports/daily</td><td>ReportController</td></tr>
                <tr><td>GET</td><td>/reports/monthly</td><td>ReportController</td></tr>
                <tr><td>GET</td><td>/settings</td><td>SettingsController</td></tr>
            </table>
            
            <h2>8.3 Middleware</h2>
            <div class="highlight-box">
                All routes are protected by <code>auth</code> middleware, ensuring only logged-in users can access the system.
            </div>
        </div>
        <div class="page-number">11</div>
    </div>
    
    <!-- Page 12: Installation -->
    <div class="page">
        <div class="chapter-header">Chapter 9: Installation</div>
        <div class="content">
            <h1>9. Installation Guide</h1>
            
            <h2>9.1 Prerequisites</h2>
            <ul>
                <li>PHP 8.1 or higher</li>
                <li>Composer</li>
                <li>MySQL 5.7+</li>
                <li>Web server (Apache/Nginx)</li>
            </ul>
            
            <h2>9.2 Installation Steps</h2>
            
            <div class="step-box">
                <span class="step-num">1</span>
                <strong>Clone Project</strong>
                <div class="code-block">git clone &lt;url&gt; pos-management
cd pos-management</div>
            </div>
            
            <div class="step-box">
                <span class="step-num">2</span>
                <strong>Install Dependencies</strong>
                <div class="code-block">composer install</div>
            </div>
            
            <div class="step-box">
                <span class="step-num">3</span>
                <strong>Setup Environment</strong>
                <div class="code-block">cp .env.example .env
php artisan key:generate</div>
            </div>
            
            <div class="step-box">
                <span class="step-num">4</span>
                <strong>Configure Database</strong>
                <div class="code-block">DB_CONNECTION=mysql
DB_DATABASE=pos_management
DB_USERNAME=root
DB_PASSWORD=your_password</div>
            </div>
            
            <div class="step-box">
                <span class="step-num">5</span>
                <strong>Run Migrations</strong>
                <div class="code-block">php artisan migrate</div>
            </div>
            
            <div class="step-box">
                <span class="step-num">6</span>
                <strong>Start Server</strong>
                <div class="code-block">php artisan serve</div>
            </div>
            
            <div class="success-box">
                <strong>Default Login:</strong> Email: admin@example.com | Password: password
            </div>
        </div>
        <div class="page-number">12</div>
    </div>
    
    <!-- Page 13: User Guide -->
    <div class="page">
        <div class="chapter-header">Chapter 10: User Guide</div>
        <div class="content">
            <h1>10. User Guide</h1>
            
            <h2>10.1 Processing a Sale</h2>
            <ol>
                <li>Navigate to POS from sidebar</li>
                <li>Select products by category or search</li>
                <li>Click products to add to cart</li>
                <li>Adjust quantities as needed</li>
                <li>Select customer (optional)</li>
                <li>Choose payment method</li>
                <li>Enter amount tendered</li>
                <li>Click Complete Sale</li>
            </ol>
            
            <h2>10.2 Managing Products</h2>
            <ol>
                <li>Go to Products</li>
                <li>Click Add New Product</li>
                <li>Enter product details</li>
                <li>Upload image (optional)</li>
                <li>Click Save Product</li>
            </ol>
            
            <h2>10.3 Managing Customers</h2>
            <ol>
                <li>Go to Customers</li>
                <li>Click Add New Customer</li>
                <li>Fill in customer information</li>
                <li>System auto-generates customer code</li>
                <li>Click Save Customer</li>
            </ol>
            
            <h2>10.4 Viewing Reports</h2>
            <ul>
                <li><strong>Daily:</strong> Reports > Daily - Select date</li>
                <li><strong>Monthly:</strong> Reports > Monthly - Select month</li>
            </ul>
        </div>
        <div class="page-number">13</div>
    </div>
    
    <!-- Page 14-19: Learning Modules -->
    <div class="page">
        <div class="chapter-header">Chapter 11: Laravel Basics</div>
        <div class="content">
            <h1>11. Learning Module: Laravel Basics</h1>
            
            <h2>11.1 What is Laravel?</h2>
            <p>Laravel is a free, open-source PHP framework designed for web application development following the MVC (Model-View-Controller) architectural pattern. It provides elegance and power for building modern web applications.</p>
            
            <h2>11.2 MVC Architecture</h2>
            <div class="two-column">
                <div>
                    <h4>Model</h4>
                    <p>Represents data and business logic using Eloquent ORM.</p>
                </div>
                <div>
                    <h4>View</h4>
                    <p>Presentation layer using Blade templating.</p>
                </div>
            </div>
            <div class="two-column">
                <div>
                    <h4>Controller</h4>
                    <p>Handles requests and returns responses.</p>
                </div>
                <div>
                    <h4>Routing</h4>
                    <p>Maps URLs to controller methods.</p>
                </div>
            </div>
            
            <h2>11.3 Project Structure</h2>
            <table>
                <tr><th>Directory</th><th>Purpose</th></tr>
                <tr><td>/app</td><td>Application source code</td></tr>
                <tr><td>/config</td><td>Configuration files</td></tr>
                <tr><td>/database</td><td>Migrations, seeders</td></tr>
                <tr><td>/resources</td><td>Views, assets</td></tr>
                <tr><td>/routes</td><td>Route definitions</td></tr>
                <tr><td>/vendor</td><td>Dependencies</td></tr>
            </table>
            
            <div class="key-point">
                <strong>Best Practice:</strong> Keep controllers thin - delegate business logic to models or service classes.
            </div>
        </div>
        <div class="page-number">14</div>
    </div>
    
    <div class="page">
        <div class="chapter-header">Chapter 12: Database & Migrations</div>
        <div class="content">
            <h1>12. Learning Module: Database</h1>
            
            <h2>12.1 Database Migrations</h2>
            <p>Migrations are Laravel's version control for databases. They allow you to modify your database schema over time.</p>
            
            <h2>12.2 Creating Migrations</h2>
            <div class="code-block">
php artisan make:migration create_products_table
            </div>
            
            <h2>12.3 Migration Example</h2>
            <div class="code-block">
Schema::create('products', function (Blueprint $table) {
    $table->id();
    $table->string('product_code')->unique();
    $table->string('name');
    $table->foreignId('category_id')
          ->constrained()
          ->onDelete('cascade');
    $table->decimal('price', 10, 2);
    $table->integer('stock_quantity')->default(0);
    $table->string('image')->nullable();
    $table->text('description')->nullable();
    $table->timestamps();
});
            </div>
            
            <h2>12.4 Common Column Types</h2>
            <table>
                <tr><th>Method</th><th>SQL Type</th></tr>
                <tr><td>$table->id()</td><td>BIGINT AUTO_INCREMENT</td></tr>
                <tr><td>$table->string('name')</td><td>VARCHAR</td></tr>
                <tr><td>$table->text('content')</td><td>TEXT</td></tr>
                <tr><td>$table->decimal('price', 10, 2)</td><td>DECIMAL</td></tr>
                <tr><td>$table->foreignId('user_id')</td><td>BIGINT UNSIGNED</td></tr>
            </table>
            
            <h2>12.5 Running Migrations</h2>
            <div class="code-block">
php artisan migrate              # Run migrations
php artisan migrate:rollback    # Rollback last
php artisan migrate:fresh        # Drop and recreate
            </div>
        </div>
        <div class="page-number">15</div>
    </div>
    
    <div class="page">
        <div class="chapter-header">Chapter 13: Models & Relationships</div>
        <div class="content">
            <h1>13. Learning Module: Models</h1>
            
            <h2>13.1 Eloquent ORM</h2>
            <p>Laravel's Eloquent ORM provides an elegant ActiveRecord implementation for database interactions.</p>
            
            <h2>13.2 Creating Models</h2>
            <div class="code-block">
php artisan make:model Product
            </div>
            
            <h2>13.3 Model with Relationships</h2>
            <div class="code-block">
class Product extends Model
{
    protected $fillable = [
        'product_code', 'name', 'category_id',
        'price', 'stock_quantity', 'image'
    ];
    
    public function category() {
        return $this->belongsTo(Category::class);
    }
    
    public function orderDetails() {
        return $this->hasMany(OrderDetail::class);
    }
}
            </div>
            
            <h2>13.4 Relationship Types</h2>
            <ul>
                <li><strong>belongsTo:</strong> One-to-One (inverse)</li>
                <li><strong>hasMany:</strong> One-to-Many</li>
                <li><strong>hasOne:</strong> One-to-One</li>
                <li><strong>belongsToMany:</strong> Many-to-Many</li>
            </ul>
            
            <h2>13.5 Query Scopes</h2>
            <div class="code-block">
// In Product model
public function scopeActive($query) {
    return $query->where('is_active', true);
}

// Usage
$activeProducts = Product::active()->get();
            </div>
        </div>
        <div class="page-number">16</div>
    </div>
    
    <div class="page">
        <div class="chapter-header">Chapter 14: Controllers</div>
        <div class="content">
            <h1>14. Learning Module: Controllers</h1>
            
            <h2>14.1 Controller Responsibilities</h2>
            <p>Controllers handle incoming HTTP requests, coordinate with models, and return responses.</p>
            
            <h2>14.2 CRUD Controller Example</h2>
            <div class="code-block">
class ProductController extends Controller
{
    public function index(Request $request) {
        $query = Product::with('category');
        if ($request->search) {
            $query->where('name', 'like', "%{$request->search}%");
        }
        return view('products.index', [
            'products' => $query->paginate(10)
        ]);
    }
    
    public function store(Request $request) {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
        ]);
        Product::create($validated);
        return redirect()->route('products.index');
    }
}
            </div>
            
            <h2>14.3 Transaction Handling</h2>
            <div class="highlight-box">
                Always use database transactions for operations that modify multiple tables:
            </div>
            <div class="code-block">
DB::transaction(function () use ($validated) {
    $order = Order::create([...]);
    foreach ($items as $item) {
        OrderDetail::create([...]);
        $product->reduceStock($item['quantity']);
    }
});
            </div>
        </div>
        <div class="page-number">17</div>
    </div>
    
    <div class="page">
        <div class="chapter-header">Chapter 15: Frontend & Blade</div>
        <div class="content">
            <h1>15. Learning Module: Blade Templates</h1>
            
            <h2>15.1 Blade Templating</h2>
            <p>Blade is Laravel's powerful templating engine that allows plain PHP in templates.</p>
            
            <h2>15.2 Common Directives</h2>
            <table>
                <tr><th>Directive</th><th>Description</th></tr>
                <tr><td>@@if / @@endif</td><td>Conditional</td></tr>
                <tr><td>@@foreach / @@endforeach</td><td>Loop</td></tr>
                <tr><td>@@include</td><td>Include partial</td></tr>
                <tr><td>@@yield</td><td>Section placeholder</td></tr>
                <tr><td>@@extends</td><td>Inherit layout</td></tr>
            </table>
            
            <h2>15.3 Template Example</h2>
            <p>Example of extending a layout and displaying products. Use these directives:</p>
            <ul>
                <li>Use @-extends to inherit layout</li>
                <li>Use @-section for main content</li>
                <li>Use @-foreach to loop through data</li>
                <li>Use double braces to display variables</li>
            </ul>
            
            <h2>15.4 Components</h2>
            <p>Components allow creating reusable UI elements with props and slots.</p>
        </div>
        <div class="page-number">18</div>
    </div>
    
    <div class="page">
        <div class="chapter-header">Chapter 16-18: Advanced Topics</div>
        <div class="content">
            <h1>16. Learning Module: POS Implementation</h1>
            
            <h2>16.1 POS Interface Design</h2>
            <p>The POS must be fast and intuitive:</p>
            <ul>
                <li>Large, easy-to-tap buttons</li>
                <li>Category-based navigation</li>
                <li>Instant search</li>
                <li>Real-time cart updates</li>
            </ul>
            
            <h1 style="margin-top: 30px;">17. Learning Module: Reports</h1>
            
            <h2>17.1 Report Queries</h2>
            <div class="code-block">
// Daily sales
$orders = Order::whereDate('created_at', $date)
    ->where('status', 'completed')
    ->with('details.product')
    ->get();

// Aggregation
$total = $orders->sum('total');
$count = $orders->count();
            </div>
            
            <h1 style="margin-top: 30px;">18. Learning Module: Security</h1>
            
            <h2>18.1 Security Features</h2>
            <ul>
                <li><strong>Password Hashing:</strong> Uses bcrypt via Hash::make()</li>
                <li><strong>CSRF Protection:</strong> @@csrf token in forms</li>
                <li><strong>SQL Injection:</strong> Parameterized queries (Eloquent)</li>
                <li><strong>XSS Prevention:</strong> Automatic output escaping</li>
            </ul>
            
            <h2>18.2 Role-Based Access</h2>
            <div class="code-block">
Route::get('/admin', function() {
})->middleware('role:admin');
            </div>
        </div>
        <div class="page-number">19</div>
    </div>
    
    <div class="page">
        <div class="chapter-header">Chapter 19: Best Practices</div>
        <div class="content">
            <h1>19. Best Practices & Deployment</h1>
            
            <h2>19.1 Code Organization</h2>
            <ul>
                <li>Single Responsibility Principle</li>
                <li>Use service classes for complex logic</li>
                <li>Validate all user input</li>
                <li>Use dependency injection</li>
            </ul>
            
            <h2>19.2 Performance</h2>
            <ul>
                <li>Use eager loading (with()) to avoid N+1</li>
                <li>Index frequently queried columns</li>
                <li>Cache expensive queries</li>
                <li>Paginate large datasets</li>
            </ul>
            
            <h2>19.3 Production Deployment</h2>
            <div class="step-box">
                <span class="step-num">1</span>
                <strong>Environment</strong>
                <p>Set APP_ENV=production, APP_DEBUG=false</p>
            </div>
            <div class="step-box">
                <span class="step-num">2</span>
                <strong>Optimize</strong>
                <div class="code-block">
php artisan config:cache
php artisan route:cache
php artisan view:cache
                </div>
            </div>
            <div class="step-box">
                <span class="step-num">3</span>
                <strong>Permissions</strong>
                <p>Set proper file permissions for storage/ and bootstrap/cache/</p>
            </div>
            
            <h2>19.4 Backup Strategy</h2>
            <div class="success-box">
                <strong>Recommended:</strong> Daily automated backups, weekly full backups, monthly off-site rotation.
            </div>
            
            <div class="section-divider"></div>
            
            <h1>Conclusion</h1>
            <p>Congratulations on completing this comprehensive journey through the POS Management System! This documentation covered everything from project setup to deployment, providing knowledge to build, maintain, and extend this system.</p>
            
            <div class="highlight-box">
                <strong>Next Steps:</strong> Customize the system, add barcode scanning, implement multi-store support, or integrate with accounting software.
            </div>
        </div>
        <div class="page-number">20</div>
    </div>
    
    <!-- Footer Page -->
    <div class="page">
        <div class="footer">
            <div style="font-size: 40px; color: #1e3c72; margin-bottom: 20px;">&#128722;</div>
            <h2 style="color: #1e3c72;">POS Management System</h2>
            <p style="font-size: 12pt;">Complete Technical Documentation</p>
            <div style="margin: 30px 0;">
                <p><strong>Generated:</strong> {{ $generatedDate }}</p>
                <p><strong>Version:</strong> 1.0.0</p>
            </div>
            <p>&copy; {{ date('Y') }} All Rights Reserved</p>
        </div>
        <div class="page-number">21</div>
    </div>
</body>
</html>