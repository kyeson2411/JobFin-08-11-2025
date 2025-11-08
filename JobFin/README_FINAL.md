# JobFinder - Job Matching System

A web-based job portal system designed for Polomolok, South Cotabato and surrounding areas. This platform connects local job seekers with employers in the region.

## Features

### For Job Seekers
- Create detailed applicant profile with skills and experience
- Smart job matching based on skills and qualifications
- Browse and search job listings
- Filter jobs by category, location, and experience level
- Apply for jobs with resume upload
- Save jobs for later viewing
- Track application status
- Receive notifications on application updates

### For Employers
- Post and manage job listings
- Define required skills and qualifications
- Review applicant profiles and applications
- Manage application status workflow
- View matched candidates based on job requirements

## Technology Stack

- **Backend**: PHP 7.4+
- **Database**: MySQL 5.7+
- **Frontend**: HTML5, CSS3, JavaScript
- **CSS Framework**: TailwindCSS
- **Icons**: Font Awesome 6
- **Server**: Apache (XAMPP)

## Installation

### Requirements
- XAMPP (or similar Apache + MySQL + PHP environment)
- Web browser
- Minimum PHP 7.4
- MySQL 5.7 or higher

### Setup Steps

1. **Clone or extract the project**
   ```
   Place the JobFin folder in: C:\xampp\htdocs\
   ```

2. **Start XAMPP**
   - Start Apache
   - Start MySQL

3. **Create Database**
   - Open phpMyAdmin (http://localhost/phpmyadmin)
   - Import `database/schema_final.sql`
   - Import `database/sample_data_final.sql`

4. **Configure Application**
   - Open `config/config.php`
   - Update database credentials if needed:
     ```php
     define('DB_HOST', 'localhost');
     define('DB_USER', 'root');
     define('DB_PASS', '');
     define('DB_NAME', 'jobfinder');
     ```

5. **Access Application**
   - Homepage: http://localhost/JobFin/
   - Register as Job Seeker or Employer
   - Start using the system

## Default Test Accounts

### Job Seekers
- Email: `jobseeker1@email.com`
- Email: `jobseeker2@email.com`
- Email: `jobseeker3@email.com`
- Password: `password` (for all)

### Employers
- Email: `polomoloktech@company.com`
- Email: `socotbiz@company.com`
- Password: `password` (for all)

## Database Structure

The system uses the following main tables:
- `users` - User authentication
- `applicant_profiles` - Job seeker information
- `employer_profiles` - Company information
- `jobs` - Job postings
- `applications` - Job applications
- `skills` - Available skills
- `categories` - Job categories
- `notifications` - User notifications

## Key Features Explained

### Smart Job Matching
The system matches jobs with applicants based on:
- Required skills vs applicant skills
- Experience level requirements
- Location preferences
- Skill proficiency levels

### Application Workflow
Applications follow this status flow:
```
Pending → Reviewed → Shortlisted → Interview → Accepted/Rejected
```

### Resume Requirement
All job applications require a resume. Applicants can:
- Upload resume to profile (reusable)
- Upload specific resume per application

### Notification System
Users receive notifications for:
- New applications (employers)
- Application status changes (applicants)
- Interview invitations

## Project Structure

```
JobFin/
├── api/                    # API endpoints
├── applicant/              # Job seeker pages
├── auth/                   # Authentication pages
├── config/                 # Configuration files
├── database/               # SQL files
├── employer/               # Employer pages
├── includes/               # Shared components
├── uploads/                # User uploaded files
└── index.php              # Landing page
```

## Local Business Context

This system is designed for the Polomolok, South Cotabato area and includes:
- Local companies (Polomolok Tech Solutions, SoCot Business Hub, etc.)
- Regional job opportunities
- South Cotabato-specific locations
- Realistic salary ranges for the region

## Security Features

- Password hashing using PHP's password_hash()
- SQL injection prevention using prepared statements
- Input sanitization
- Session management
- File upload validation
- Access control for different user types

## Browser Compatibility

- Chrome (recommended)
- Firefox
- Edge
- Safari

## Troubleshooting

### Database Connection Error
- Check XAMPP MySQL is running
- Verify database credentials in `config/config.php`
- Ensure database exists

### File Upload Issues
- Check `uploads/` folder has write permissions
- Verify PHP upload settings in php.ini

### Blank Pages
- Check Apache error logs
- Enable PHP error display in development
- Verify all required files are present

## Credits

Developed as a final requirement project for academic purposes.
Location: Polomolok, South Cotabato, Philippines

## License

This project is for educational purposes.
