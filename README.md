# Ekash Microfinance Management System

This is a professional, full-featured Microfinance Management System built on the Laravel framework. It is designed to provide a comprehensive suite of tools for managing members, loans, repayments, and financial reporting.

## Core Features

The system is built around a series of core modules that provide a robust and intuitive user experience for administrators.

### 1. Member Management Hub
- **Dedicated Member Table:** A separate `members` table stores all client information, distinct from the `users` table used for application logins.
- **Full CRUD Functionality:** A professional interface for Creating, Reading, Updating, and Deleting members.
- **Integrated Search:** Instantly find members by Name, Check Number, or Phone Number.
- **360-Degree Member View:** A dedicated profile page for each member shows their complete loan history and all associated financial activities.

### 2. Loan Management Dashboard
- **"Excel-Like" Financial Hub:** A powerful dashboard providing a deep overview of the entire loan portfolio.
- **High-Level KPI Cards:** Key metrics like Total Principal Lent, Total Amount Repaid, and Outstanding Principal are displayed prominently.
- **Detailed Data Grid:** A comprehensive table shows the Principal, Amount Repaid, and Remaining Balance for every loan.
- **Quick Status Filters:** Instantly filter the loan book to view only `Active`, `Paid`, or `Overdue` loans.

### 3. Business Intelligence (BI) Dashboard
- **High-Level Owner's Insights:** A dedicated BI dashboard provides professional insights into the business's performance.
- **Interactive Time-Based Filtering:** Filter the entire dashboard to view data for `Daily`, `Weekly`, `Monthly`, or `All Time` periods.
- **Graphical Data Visualizations:**
    - **Growth Chart:** A bar chart comparing "Money Lent vs. Money Collected" to visualize cash flow.
    - **Portfolio Health Chart:** A doughnut chart showing the breakdown of loans by status (`Active`, `Paid`, `Overdue`).

### 4. Security & Roles
- **Owner vs. Staff Roles:** The system implements a role-based security model to distinguish between the system `owner` and `staff`.
- **Admin Middleware:** Sensitive actions, such as deleting members or loans, are protected by an `IsOwner` middleware, ensuring data integrity.

### 5. Professional UI/UX
- **Modern & Consistent UI:** The entire application is built with Tailwind CSS and Blade components, ensuring a consistent, professional, and responsive user interface across all modules.
- **Localized Currency:** All financial data is displayed in **TZS**.

## Getting Started

1.  **Run Migrations:** `php artisan migrate`
2.  **Create an "Owner" Account:** Register a user and manually change their `role` in the `users` table from `staff` to `owner`.
3.  **Run the Servers:**
    -   `php artisan serve`
    -   `npm run dev`
