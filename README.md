
CHARLES BALEMELA KALOKOZI
14320060/T.24
ICT-M 2


# Student Registration System

A comprehensive web-based student registration system built with PHP and MySQL. This application allows educational institutions to efficiently manage student registrations, including creating, reading, updating, and deleting student records.

## Features

- **Student Registration**: Register new students with complete information
- **View Students**: Display all registered students in a responsive table format
- **Edit Student Records**: Update existing student information
- **Delete Records**: Remove student records from the database
- **Auto-Generated Registration Numbers**: System automatically generates unique registration numbers in the format `ICT/YYYY/XXX`
- **Form Validation**: Client-side validation with comprehensive checks
- **Data Integrity**: Unique constraints on email and registration numbers
- **Responsive Design**: Mobile-friendly interface with gradient styling
- **Error Handling**: User-friendly error and success messages

## Technology Stack

- **Backend**: PHP (MySQLi)
- **Database**: MySQL/MariaDB
- **Frontend**: HTML5, CSS3, JavaScript
- **Server**: Apache (XAMPP)

## System Requirements

- PHP 5.6 or higher
- MySQL 5.7 or higher
- Apache Web Server
- XAMPP (or similar local development environment)

## Installation

### 1. Download the Application
Copy the application folder to your web server's document root:
```
C:\xampp\htdocs\STUDENT_REGISTRATION_SYSTEM\
```

### 2. Start Services
- Start XAMPP and enable Apache and MySQL services

### 3. Access the Application
Open your web browser and navigate to:
```
http://localhost/STUDENT_REGISTRATION_SYSTEM/student_registration_system.php
```

### 4. Database Setup
The application automatically creates the database and table on first run. No manual database configuration is required.

**Auto-Created Database**: `student_registration_db`
**Auto-Created Table**: `students`

## Database Schema

### Students Table

| Field | Type | Constraints | Description |
|-------|------|-------------|-------------|
| id | INT(11) | PRIMARY KEY, AUTO_INCREMENT | Unique student ID |
| reg_number | VARCHAR(50) | UNIQUE NOT NULL | Registration number (ICT/YYYY/XXX) |
| firstname | VARCHAR(100) | NOT NULL | Student's first name |
| middlename | VARCHAR(100) | DEFAULT NULL | Student's middle name |
| lastname | VARCHAR(100) | NOT NULL | Student's last name |
| gender | VARCHAR(20) | NOT NULL | Gender (Male/Female) |
| date_of_birth | DATE | NOT NULL | Date of birth |
| email | VARCHAR(100) | UNIQUE NOT NULL | Email address |
| phone | VARCHAR(20) | NOT NULL | Phone number |
| faculty | VARCHAR(100) | NOT NULL | Faculty name |
| programme | VARCHAR(100) | NOT NULL | Program of study |
| address | TEXT | - | Residential address |
| registration_date | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | Auto-generated registration date |

## Features in Detail

### Student Registration Form
The registration form collects the following information:
- **First Name** (Required)
- **Middle Name** (Optional)
- **Last Name** (Required)
- **Gender** (Required) - Male or Female
- **Date of Birth** (Required)
- **Email** (Required) - Must be unique
- **Phone Number** (Required) - 10 digits
- **Faculty** (Required)
- **Programme** (Required) - Multiple options available:
  - ICT with Management
  - ICT with Business
  - ICT with Systems
  - Computer Science
  - Information Technology
  - Software Engineering
- **Address** (Optional)

### Form Validation Rules

**Client-Side Validation:**
- All required fields must be filled
- Phone number must be at least 10 digits
- Valid email format required
- Student must be at least 16 years old
- Only numeric values allowed in phone field

**Server-Side Validation:**
- Email uniqueness check
- Registration number uniqueness check
- SQL injection prevention using `mysqli_real_escape_string()`

### Available Actions

1. **Register New Student**
   - Fill in the registration form
   - Click "REGISTER STUDENT" button
   - System generates unique registration number

2. **View Students**
   - All registered students displayed in a table
   - Shows registration number, full name, gender, programme, email, phone, and registration date

3. **Edit Student**
   - Click the "✏️ Edit" button in the Actions column
   - Form is populated with existing student data
   - Update information as needed
   - Click "UPDATE STUDENT" to save changes

4. **Delete Student**
   - Click the "🗑️ Delete" button in the Actions column
   - Confirm deletion in the popup dialog
   - Student record is permanently removed

## File Structure

```
STUDENT_REGISTRATION_SYSTEM/
│
└── student_registration_system.php
    ├── PHP Backend Logic
    │   ├── Database Connection
    │   ├── Database & Table Creation
    │   ├── Form Submission Handling
    │   ├── CRUD Operations
    │   └── Data Retrieval
    │
    └── HTML/CSS/JavaScript Frontend
        ├── Responsive Layout
        ├── Form Validation
        ├── Student Table Display
        └── User Interaction
```

## Usage Guide

### Registering a New Student

1. Navigate to the "Register" section on the page
2. Fill in all required fields (marked with *)
3. Select appropriate options from dropdown menus
4. Click "REGISTER STUDENT"
5. On success, you'll see a message with the generated registration number

### Viewing All Students

1. Scroll to the "Registered Students" section
2. View the complete list of all registered students
3. Student information is sorted by registration date (newest first)

### Editing a Student Record

1. In the "Registered Students" table, find the student
2. Click the "✏️ Edit" button
3. The registration form will populate with the student's current information
4. Make your changes
5. Click "UPDATE STUDENT"
6. Click "❌ Cancel Edit" to discard changes

### Deleting a Student Record

1. In the "Registered Students" table, find the student
2. Click the "🗑️ Delete" button
3. Confirm the deletion in the popup dialog
4. The student record will be permanently removed

## Security Considerations

1. **SQL Injection Prevention**: Uses `mysqli_real_escape_string()` for input sanitization
2. **Output Escaping**: Uses `htmlspecialchars()` to prevent XSS attacks
3. **Input Validation**: Both client-side and server-side validation
4. **Unique Constraints**: Database prevents duplicate emails and registration numbers

⚠️ **Note**: For production use, consider implementing:
- Prepared statements with parameterized queries
- User authentication and authorization
- Password-protected admin access
- HTTPS/SSL encryption
- Advanced error logging

## Browser Compatibility

- Chrome (Latest)
- Firefox (Latest)
- Safari (Latest)
- Edge (Latest)
- Mobile browsers (iOS Safari, Chrome Mobile)

## Responsive Design

The application features responsive design with breakpoints for:
- Desktop (1400px max-width)
- Tablet (768px)
- Mobile devices

UI automatically adjusts for smaller screens with:
- Stacked form columns
- Resized header text
- Optimized table display with horizontal scrolling

## Color Scheme

- **Primary Gradient**: #667eea to #764ba2 (Purple gradient)
- **Success Messages**: Green (#d4edda)
- **Error Messages**: Red (#f8d7da)
- **Background**: White with purple gradient overlay

## Troubleshooting

### Database Connection Failed
- Ensure MySQL service is running in XAMPP
- Verify database credentials in the PHP file
- Check if the server is accessible

### Duplicate Registration Number
- The system automatically handles this by generating a new number
- This is a rare occurrence due to random number generation

### Form Validation Errors
- Ensure all required fields are completed
- Check phone number format (10+ digits)
- Verify email format is correct
- Confirm student is at least 16 years old

### Table Not Displaying
- Refresh the page
- Clear browser cache
- Verify MySQL connection is active

## Performance Tips

1. Indexes are automatically created on primary keys
2. Database uses InnoDB engine for better performance
3. UTF-8 encoding ensures compatibility with international characters
4. Timestamps use server-side auto-generation for accuracy

## Future Enhancements

- User authentication and login system
- Role-based access control (Admin/Staff)
- Advanced reporting and analytics
- Batch import/export functionality
- Email notifications for registrations
- Student ID card generation
- Attendance tracking
- Grade management
- Payment processing integration

## Support & Maintenance

For issues or questions:
1. Check the troubleshooting section
2. Verify all system requirements are met
3. Review database connection settings
4. Check server error logs

## License

This project is provided as-is for educational purposes.

## Version

**Version**: 1.0
**Last Updated**: 2026

---

**Developed with PHP & MySQL** | Student Registration System
