# Customer Transaction Tracking Module

This module allows you to track customer transactions, payments, and balances in your Perfect Auto Solution system.

## Features

- **Customer Management**: Add, edit, and manage customer information
- **Transaction Tracking**: Record payments (credits) and charges (debits) for each customer
- **Balance Calculation**: Automatic calculation of customer balances
- **Transaction History**: View complete transaction history for each customer
- **Search & Filter**: Search customers by name, mobile number, or email
- **Pagination**: Navigate through large lists of customers and transactions

## Database Setup

1. Run the SQL commands in `database_tables.sql` to create the necessary tables:
   - `customers` table for customer information
   - `transactions` table for transaction records
   - Foreign key relationships between tables

2. The script will also add sample data to get you started.

## Module Structure

### Models
- `Customer_model.php`: Handles customer data operations
- `Transaction_model.php`: Manages transaction records and calculations

### Controller
- `Customers.php`: Main controller for customer management

### Views
- `customers/index.php`: Main customers list with search and filters
- `customers/create.php`: Add new customer form
- `customers/edit.php`: Edit customer information
- `customers/view.php`: Customer details with transaction history
- `customers/add_payment.php`: Add payment form
- `customers/add_charge.php`: Add charge form

## Usage

### Accessing the Module
1. Log in to your Perfect Auto Solution system
2. Click on "Customers" in the left sidebar menu
3. You'll see the main customers page with a list of all customers

### Adding a New Customer
1. Click the "Add Customer" button
2. Fill in the required information:
   - Customer Name (required)
   - Mobile Number (required, must be unique)
   - Email Address (optional)
   - Address (optional)
3. Click "Create Customer"

### Managing Customer Transactions
1. Click on the "View" icon next to any customer
2. You'll see the customer's details and transaction history
3. Use the action buttons to:
   - **Add Payment**: Record money received from the customer
   - **Add Charge**: Record services provided to the customer
   - **Edit**: Modify customer information

### Understanding Balances
- **Positive Balance**: Customer owes money (red color)
- **Negative Balance**: Customer has credit (green color)
- **Zero Balance**: Customer account is settled

### Transaction Types
- **Credit**: Money received from customer (payments)
- **Debit**: Money owed to customer (charges for services)

## Key Features

### Customer Search
- Search by customer name, mobile number, or email
- Real-time filtering of results

### Financial Summary
- Total credit and debit amounts
- Current balance calculation
- Transaction count
- Vehicle count

### Transaction History
- Chronological list of all transactions
- Running balance calculation
- Transaction details including related vehicles

### Export Capabilities
- The module integrates with existing export functionality
- Export customer data and transaction history

## Database Schema

### Customers Table
```sql
- id (Primary Key)
- customer_name
- mobile_number (Unique)
- email
- address
- status (active/inactive)
- created_at
- updated_at
```

### Transactions Table
```sql
- id (Primary Key)
- customer_id (Foreign Key)
- vehicle_id (Foreign Key, optional)
- type (credit/debit)
- amount
- description
- payment_method
- created_at
- updated_at
```

## Integration with Existing System

The customer module integrates seamlessly with your existing vehicle management system:
- Transactions can be linked to specific vehicles
- Customer information is used in vehicle records
- Reports can include customer transaction data

## Security Features

- Input validation and sanitization
- SQL injection prevention
- XSS protection
- Proper access control through session management

## Future Enhancements

Potential improvements for the module:
- Customer categories/tags
- Payment reminders
- Customer statements/ledgers
- Bulk operations
- Advanced reporting
- Customer communication history
- Loyalty programs

## Support

For any issues or questions about the customer transaction tracking module, please refer to the main system documentation or contact your system administrator. 