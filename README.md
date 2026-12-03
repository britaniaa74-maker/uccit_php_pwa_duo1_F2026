

\# UCC IT Department Portal – Phase 2



\## Duo 1 – Fall 2026



\### Team Members



\- Britania Dunkley – 20241464

\- Jonovi Gayle – 20234624



\## Project Overview



The UCC IT Department Portal is a mobile-friendly Progressive Web Application (PWA) developed using Laravel, PHP, MySQL, Blade, CSS and JavaScript.



The application provides students with access to course information, staff contacts, admission requirements, social media and departmental support. It also provides an administration portal for managing departmental information.



\## Application Features



\### Public Portal



\- Responsive home page

\- Course catalogue with search functionality

\- Individual course details

\- Staff directory with photographs

\- Admission requirements

\- Social media page

\- Contact the HOD form

\- Floating email button



\### Administration Portal



\- Administrator login and logout

\- Administration dashboard

\- Add, edit and delete courses

\- Course credits dropdown

\- Add, edit and delete staff members

\- Staff photograph uploads

\- Server-side form validation

\- Custom deletion confirmation popups

\- View submitted contact messages



\### Progressive Web Application (PWA)



\- Web application manifest

\- Service worker registration

\- Installable application

\- Custom offline page

\- Mobile-responsive interface



\### JSON API



Course information is available in JSON format at:



http://localhost:8000/api/courses



\## Installation and Setup



\### Requirements



\- PHP

\- Composer

\- MySQL

\- XAMPP

\- Node.js and npm

\- Git



\### Installation Instructions



1\. Clone the GitHub repository.

2\. Start Apache and MySQL in XAMPP.

3\. Create a database named `uccit\_pwa`.

4\. Run the following commands:



```bash

composer install

copy .env.example .env

```



5\. Configure the database connection in the `.env` file:



```env

DB\_CONNECTION=mysql

DB\_HOST=127.0.0.1

DB\_PORT=3306

DB\_DATABASE=uccit\_pwa

DB\_USERNAME=root

DB\_PASSWORD=

```



6\. Run the following commands:



```bash

php artisan key:generate

php artisan migrate --seed

php artisan storage:link

npm install

npm run build

php artisan erag:update-manifest

php artisan serve

```



7\. Access the application at:



http://localhost:8000



\## Administrator Login



\- Email: admin@itportal.com

\- Password: Admin@12345



These credentials are provided for academic demonstration purposes only.



\## Team Contributions



| Team Member | Student ID | Contribution |

|---|---|---|

| Britania Dunkley | 20241464 | 50% |

| Jonovi Gayle | 20234624 | 50% |

| Total | | 100% |



\### Britania Dunkley – 50%



\- Laravel installation and project configuration.

\- Administrator authentication and dashboard.

\- Course and staff management functionality.

\- Server-side form validation.

\- Custom deletion confirmation popups.

\- PWA configuration and installation.

\- Service worker and offline page testing.

\- Application screenshots.



\### Jonovi Gayle – 50%



\- Database structure, migrations and seeders.

\- Public portal page development.

\- Course catalogue and course details.

\- Staff directory implementation.

\- Admissions and social media pages.

\- Contact form and message management.

\- JSON API implementation.

\- Responsive interface testing.



\### Shared Responsibilities



\- Project planning and coordination.

\- Application testing and debugging.

\- GitHub collaboration.

\- Documentation and final submission preparation.



\## AI Use Statement



ChatGPT was used to generate ideas, explain Laravel and PWA concepts, and assist with drafting and debugging PHP, Blade, JavaScript and configuration files.



AI was also used to assist with project task planning and provide feedback on the language and organization of the README.



\## AI Prompt Log



| Prompt Summary | Purpose |

|---|---|

| Explain Laravel project configuration | Understanding Laravel concepts |

| Debug form validation | Error handling |

| Create a course credits dropdown | Interface improvement |

| Explain service worker configuration | Understanding PWA concepts |

| Troubleshoot offline functionality | PWA debugging |

| Provide feedback on README documentation | Documentation improvement |



\## Application Screenshots



The accompanying screenshots demonstrate:



\- Mobile home page

\- Course catalogue

\- Individual course details

\- Staff directory

\- Admissions page

\- Contact the HOD page

\- Social media page

\- Admin course management

\- PWA manifest

\- Activated service worker

\- Installed PWA

\- Custom offline page



\## Certification



“I CERTIFY THAT I HAVE NOT GIVEN OR

RECEIVED ANY UNAUTHORIZED ASSISTANCE ON THIS ASSIGNMENT”.



Name: Britania Dunkley



Student ID: 20241464



Signature: B. Dunkley



Date: December 2, 2026



Name: Jonovi Gayle



Student ID: 20234624



Signature: J Gayle



Date: December 2, 2026



