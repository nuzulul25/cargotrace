ðŸš¢ CargoTrace â€“ Global Shipment Management and Tracking System

## 1. Project Overview

CargoTrace is a web-based shipment management and tracking system developed using the Laravel framework. The application is designed to help manage shipment information, monitor shipment progress, record delivery issues, and provide estimated arrival information.

The system focuses on global shipment management, where shipments can be tracked between ports in different parts of the world. It provides a centralized platform for administrators, logistics operators, and customers to manage and monitor shipment activities.

CargoTrace was developed as a Final Project by applying the Laravel concepts and technical skills introduced in the Integrated Laravel Project for Web Programming 2. The concepts of relational databases, authentication, authorization, validation, business logic, and application testing are transferred into a logistics management system.

Instead of managing inventory and sales transactions, this project applies those concepts to shipment management, tracking events, shipment exceptions, estimated time of arrival (ETA), and API integration.

**Project Name:** CargoTrace  
**Project Type:** Global Shipment Management and Tracking System  
**Framework:** Laravel  
**Database:** MySQL / MariaDB  
**Programming Language:** PHP  
**Website:** EthioDeploy (deployment URL to be announced)

## 2. Project Objectives

The main objectives of CargoTrace are:

- To manage shipment information in one centralized system.
- To provide shipment tracking history and current shipment status.
- To help users monitor shipment progress between international ports.
- To record and manage problems that occur during the shipping process.
- To provide estimated arrival information for shipments.
- To apply role-based access control for different types of users.
- To provide an API for accessing shipment and tracking information.

## 3. System Requirements

The following software and tools are required to run this project locally:

| Requirement | Version / Description |
|---|---|
| PHP | 8.4 or compatible version |
| Laravel | 13.x |
| Composer | Latest stable version |
| MySQL / MariaDB | Database server |
| Node.js | LTS version recommended |
| NPM | Included with Node.js |
| Web Browser | Chrome, Firefox, or Edge |
| Git | For cloning the repository |

Make sure that PHP extensions required by Laravel and the database driver are enabled.

## 4. Installation

Follow these steps to install and run CargoTrace on a local computer.

### Step 1: Clone the Repository

```bash
git clone <repository-url>
```

Move into the project directory:

```bash
cd cargotrace
```

Replace `<repository-url>` with the actual Git repository URL.

### Step 2: Install PHP Dependencies

```bash
composer install
```

This command installs the PHP packages required by the application.

### Step 3: Configure the Environment File

Copy the example environment file:

```bash
cp .env.example .env
```

For Windows Command Prompt, you can use:

```cmd
copy .env.example .env
```

### Step 4: Generate the Application Key

```bash
php artisan key:generate
```

### Step 5: Configure the Database

Create a database named `cargotrace` using MySQL or MariaDB.

Open the `.env` file and adjust the database configuration:

```env
APP_NAME=CargoTrace
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=cargotrace
DB_USERNAME=root
DB_PASSWORD=
```

Change the database username and password according to your local database configuration.

### Step 6: Run Database Migrations

Run the migration command to create the required database tables:

```bash
php artisan migrate
```

If the project seeders are configured, run:

```bash
php artisan db:seed
```

The database structure is managed through Laravel migrations.

### Step 7: Install Frontend Dependencies

```bash
npm install
```

Build the frontend assets:

```bash
npm run build
```

### Step 8: Start the Laravel Development Server

```bash
php artisan serve
```

Open the application in your browser:

```text
http://127.0.0.1:8000
```

The application should now be accessible locally.

## 5. Environment Setup

CargoTrace uses the `.env` file to store environment-specific configuration, including database credentials and application settings.

Important environment variables include:

- `APP_NAME`: Application name.
- `APP_ENV`: Application environment.
- `APP_KEY`: Laravel application encryption key.
- `APP_DEBUG`: Debug mode configuration.
- `APP_URL`: Application URL.
- `DB_CONNECTION`: Database driver.
- `DB_HOST`: Database host.
- `DB_PORT`: Database port.
- `DB_DATABASE`: Database name.
- `DB_USERNAME`: Database username.
- `DB_PASSWORD`: Database password.

**Security Note:** Never upload the actual `.env` file, database passwords, API tokens, or other private credentials to a public Git repository. Only include `.env.example`.

## 6. User Roles and Access Control

CargoTrace implements role-based access control to separate user permissions.

### Admin

The Admin role has access to the main system management features, including:

- Accessing the dashboard.
- Managing shipment information.
- Managing courier or shipping carrier data.
- Managing shipment tracking records.
- Managing shipment exceptions.
- Viewing reports.
- Viewing audit logs.
- Managing system notifications.

### Operator

The Operator role is responsible for operational shipment activities, including:

- Viewing shipment information.
- Creating and updating shipment records.
- Updating shipment statuses.
- Adding tracking events.
- Recording shipment exceptions.
- Monitoring shipment progress.

### Customer

The Customer role is intended for users who need to monitor their own shipments.

Customer permissions include:

- Viewing their own shipment information.
- Checking shipment status.
- Viewing tracking history.
- Monitoring estimated arrival information.

Customers can only access shipment records associated with their own accounts.

Access restrictions are implemented on the server side through authentication and role middleware.

## 7. Main Features

### 7.1 Authentication

CargoTrace provides a login system to ensure that only authenticated users can access protected application features.

The authentication system supports different user roles and protects application routes.

### 7.2 Dashboard

The dashboard provides an overview of shipment activities and important information from the system.

It helps administrators and operators monitor shipment data from one page.

### 7.3 Shipment Management

This module is used to manage shipment information, including:

- Shipment number.
- Customer information.
- Carrier information.
- Origin and destination ports.
- Cargo type.
- Cargo weight and volume.
- Expected departure date.
- Expected arrival date.
- Estimated arrival date.
- Current shipment status.

### 7.4 Shipment Tracking

The tracking module records shipment progress through tracking events.

Each tracking event contains information such as:

- Shipment status.
- Event timestamp.
- Port or location information.
- Latitude and longitude, when available.
- Event description.
- User who recorded the event.

The shipment status follows this workflow:

```text
CREATED
   |
   v
BOOKED
   |
   v
PICKED_UP
   |
   v
IN_TRANSIT
   |
   v
DELIVERED
```

Tracking history helps users understand the progress of a shipment over time.

### 7.5 Shipment Exceptions

This feature is used to record problems that may occur during the shipping process.

The supported exception types include:

- `CUSTOMS_HOLD`
- `WEATHER_DELAY`
- `PORT_CONGESTION`
- `DAMAGED`
- `MISROUTED`
- `DOCUMENTATION_ISSUE`

Each exception also has a severity level:

- `LOW`
- `MEDIUM`
- `HIGH`

Exception status can be recorded as:

- `OPEN`
- `INVESTIGATING`
- `RESOLVED`

This feature helps administrators and operators monitor shipping problems and their resolution status.

### 7.6 Estimated Time of Arrival (ETA)

CargoTrace provides estimated arrival information by comparing the estimated arrival time with the expected arrival time.

The system also identifies possible delays based on the difference between those dates.

The delay severity is categorized as:

- Low: 0â€“6 hours.
- Medium: More than 6â€“24 hours.
- High: More than 24 hours.

This information helps users monitor shipments that may arrive later than expected.

### 7.7 Courier / Carrier Management

This module stores shipping carrier information, including carrier code, company name, contact number, and status.

It helps organize carrier information used in shipment records.

### 7.8 Notifications

The notification module provides information related to shipment activities and system updates.

Users can access their notifications and mark them as read.

### 7.9 Reports and Audit Logs

The report module provides shipment-related information for monitoring and reviewing system activities.

Audit logs record important actions performed in the application, helping administrators review changes made to system data.

### 7.10 REST API

CargoTrace provides API endpoints for authentication, shipment data, and shipment tracking.

The API uses Laravel Sanctum for token-based authentication on protected endpoints.

The API supports:

- User registration.
- User login.
- User logout.
- Retrieving authenticated user information.
- Retrieving shipment lists.
- Retrieving shipment details.
- Retrieving shipment tracking history.
- Adding tracking events for authorized users.

## 8. API Endpoints

The following endpoints are available in the CargoTrace API.

| Method | Endpoint | Description | Access |
|---|---|---|---|
| POST | `/api/auth/register` | Register a new account | Public |
| POST | `/api/auth/login` | Authenticate a user | Public |
| POST | `/api/auth/logout` | Log out the authenticated user | Protected |
| GET | `/api/auth/user` | Get authenticated user information | Protected |
| GET | `/api/shipments` | Get shipment list | Protected |
| GET | `/api/shipments/{shipment}` | Get shipment details | Protected |
| POST | `/api/shipments` | Create a shipment | Admin / Operator |
| PUT | `/api/shipments/{shipment}` | Update shipment data | Admin / Operator |
| DELETE | `/api/shipments/{shipment}` | Delete a shipment | Admin / Operator |
| GET | `/api/shipments/{shipment}/tracking` | Get shipment tracking history | Protected |
| POST | `/api/shipments/{shipment}/tracking` | Add a tracking event | Protected, according to authorization rules |

### API Authentication

Protected API endpoints require a valid Sanctum token.

Include the following headers in requests:

```http
Accept: application/json
Content-Type: application/json
Authorization: Bearer YOUR_ACCESS_TOKEN
```

Replace `YOUR_ACCESS_TOKEN` with the token received after a successful login.

### Example Login Request

```http
POST /api/auth/login
```

Example JSON body:

```json
{
    "email": "your-email@example.com",
    "password": "your-password"
}
```

Use an account configured in your local application or an authorized demo account.

## 9. Database Structure

CargoTrace uses a relational database to organize shipment information and maintain relationships between different records.

The main database tables include:

| Table | Description |
|---|---|
| users | Stores user accounts and roles |
| shipments | Stores shipment information |
| carriers | Stores shipping carrier information |
| locations | Stores port and location information |
| tracking_events | Stores shipment tracking history |
| shipment_exceptions | Stores shipment problems and exceptions |
| shipment_items | Stores shipment item details |
| notifications | Stores user notifications |
| audit_logs | Stores records of important system activities |

The database relationships are managed using Laravel Eloquent ORM, migrations, and foreign keys.

### Entity Relationship Diagram (ERD)

The ERD illustrates the relationships between the main tables in the CargoTrace database.

Add the final ERD image to the repository and update the image path below.

```markdown
![CargoTrace ERD](docs/images/cargotrace-erd.png)
```

## 10. Application Architecture

CargoTrace follows the Laravel MVC architecture and separates application responsibilities into different components.

The general application flow is:

```text
User / Browser
      |
      v
     Route
      |
      v
  Middleware
      |
      v
  Controller
      |
      v
 Form Request /
  Validation
      |
      v
Service / Business Logic
      |
      v
 Eloquent Model
      |
      v
 MySQL Database
      |
      v
 Blade Response / API JSON
```

The main responsibilities are:

- **Routes:** Define application URLs and API endpoints.
- **Middleware:** Protect routes and check user permissions.
- **Controllers:** Handle incoming requests and coordinate application processes.
- **Form Requests and Validation:** Validate user input before processing data.
- **Services:** Handle important business logic.
- **Models:** Represent database tables and define Eloquent relationships.
- **Database:** Store application data.
- **Blade:** Display web application pages.
- **API:** Return data in JSON format for API clients.

## 11. Testing

The following scenarios can be used to evaluate the main CargoTrace features:

| No. | Test Scenario | Expected Result |
|---|---|---|
| 1 | User logs in with valid credentials | User can access the application |
| 2 | User enters an incorrect password | Login is rejected |
| 3 | Customer opens another customer's shipment | Access is restricted |
| 4 | Admin or Operator creates shipment data | Shipment is saved |
| 5 | Authorized user updates shipment status | Shipment status is updated |
| 6 | Authorized user adds a tracking event | Tracking history is recorded |
| 7 | User views shipment tracking | Tracking history is displayed |
| 8 | User records a shipment exception | Exception information is saved |
| 9 | User accesses a protected API without a token | Access is rejected |
| 10 | User accesses a protected API with a valid token | Authorized response is returned |

Actual test results should be documented separately with screenshots or other supporting evidence.

## 12. Deployment

CargoTrace is also available as a hosted web application.

**Live Application:**

EthioDeploy (deployment URL to be announced)

The hosted version can be accessed through a web browser.

The local installation instructions in this README are provided for development and testing purposes.

## 13. Known Limitations

Some limitations and considerations of the current system include:

- Shipment tracking records depend on information entered into the application.
- Real-time vessel position or automatic AIS integration is not documented as part of the current implementation.
- ETA information is based on the available expected and estimated arrival data.
- API access requires valid authentication for protected endpoints.
- Some shipment information depends on the accuracy of data entered by administrators or operators.

## 14. Project Background

The development of CargoTrace is based on the learning outcomes of the Integrated Laravel Project in Web Programming 2.

The UTS project introduced the development of an Inventory and Sales Management System. Through that project, students learned how to implement relational databases, authentication, role-based authorization, validation, Laravel MVC, Eloquent relationships, and business logic.

Those technical skills were then transferred into CargoTrace as a different final project scenario.

The relationship between the learning process and the final project can be summarized as follows:

| Integrated Laravel Project (UTS) | CargoTrace (Final Project) |
|---|---|
| Product management | Shipment management |
| Supplier management | Carrier management |
| Purchase transactions | Shipment creation and management |
| Sales transactions | Shipment status and tracking activities |
| Transaction validation | Shipment and tracking validation |
| User authentication | User authentication |
| Role-based access | Admin, Operator, and Customer roles |
| Relational database | Shipment-related database relationships |
| Business logic | Shipment lifecycle and ETA calculation |
| Application testing | Shipment, tracking, access, and API testing |

This project demonstrates how the Laravel concepts learned in the UTS project can be applied to a different business problem.

