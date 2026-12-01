# GameCrash

GameCrash is a full-stack digital video game marketplace inspired by digital distribution platforms such as Steam. The application allows users to browse, purchase, and review video games while providing administrators with tools to manage the game catalog.

## Features

### Customer Features

- User registration and authentication
- Game catalog with cover images
- Search games by title
- Filter games by genre, developer, and price
- Individual game details pages
- Simulated game purchases
- Personal game library
- Purchase history and spending statistics
- Customer ratings and reviews
- Edit and delete personal reviews

### Administrator Features

- Role-based administrator authorization
- Marketplace statistics dashboard
- Add, edit, and delete games
- Add and edit developers
- Add and edit genres
- Manage game prices and descriptions
- Protection against deleting previously purchased games

## Technologies Used

| Technology | Purpose |
|---|---|
| HTML | Webpage structure |
| CSS | Website styling |
| JavaScript | Client-side functionality |
| PHP | Backend logic and REST APIs |
| MySQL | Relational database management |
| MAMP | Local development environment |
| phpMyAdmin | Database administration |
| VS Code | Source code development |
| Git and GitHub | Version control |

## Database Design

GameCrash uses seven relational database tables:

- users
- developers
- games
- genres
- game_genres
- purchases
- reviews

The database implements primary keys, foreign keys, unique constraints, one-to-many relationships, and many-to-many relationships.

The game_genres junction table establishes a many-to-many relationship between games and genres.

## CRUD Operations

GameCrash implements all four CRUD operations.

| Operation | HTTP Method | SQL Command | Example |
|---|---|---|---|
| Create | POST | INSERT | Add a game |
| Read | GET | SELECT | Retrieve the game catalog |
| Update | PUT | UPDATE | Edit a game |
| Delete | DELETE | DELETE | Remove an unowned game |

## Security

The application implements:

- Password hashing and verification
- PHP session-based authentication
- Role-based access control
- Prepared SQL statements
- Server-side input validation
- CSRF protection for protected state-changing operations
- Foreign key constraints to maintain database integrity

## Installation Instructions

### Requirements

- PHP 8 or later
- MySQL
- Apache web server
- MAMP, XAMPP, or an equivalent local development environment

### Setup

1. Clone or download this repository.
2. Place the GameCrash project folder inside your web server's document root.
3. Start Apache and MySQL.
4. Open phpMyAdmin.
5. Import the database/gamecrash.sql file into MySQL. If necessary, manually create a database named gamecrash before importing.
6. Copy config/db_connection.example.php to config/db_connection.php.
7. Update the database connection settings to match your local environment.
8. Open GameCrash through your local web server.

For the default MAMP configuration used during development:

http://localhost:8888/gamecrash/

For a typical XAMPP configuration:

http://localhost/gamecrash/

## Administrator Setup

Register a new account through the GameCrash website.

Using phpMyAdmin, execute the following SQL command with the registered account's email address:

```sql
UPDATE users
SET role = 'admin'
WHERE email = 'your-email@example.com';
```

Log out and log back in to access the administrator dashboard.

## Project Structure

- api/ — PHP REST API endpoints
- config/ — Database connection configuration
- includes/ — Shared authentication and navigation components
- css/ — Website stylesheets
- js/ — Client-side JavaScript
- images/ — Game cover images
- database/ — SQL database export
- docs/ — Project documentation and screenshots

## Disclaimer

GameCrash was developed as an educational database and web development project. All purchases are simulated, and no real payment processing occurs.

Video game names and artwork belong to their respective owners. GameCrash is not affiliated with Steam or any video game publisher.