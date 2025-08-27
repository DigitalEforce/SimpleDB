# SimpleDB - Lightweight PHP Database Library

![PHP](https://img.shields.io/badge/PHP-7.4%2B-blue) ![MySQL](https://img.shields.io/badge/MySQL-5.7%2B-orange) ![License](https://img.shields.io/badge/License-MIT-green)

Welcome to **SimpleDB**, a lightweight and intuitive PHP database abstraction library inspired by ezSQL. It simplifies database operations with MySQL, offering features like prepared statements, query caching, and easy result fetching. Perfect for developers who want a simple yet powerful tool for database interactions.

## Features

- **Easy Database Connection**: Connect to MySQL with minimal setup.
- **Prepared Statements**: Secure queries with parameterized inputs.
- **Query Caching**: Improve performance by caching query results.
- **Flexible Result Fetching**: Retrieve results as objects or arrays.
- **Error Handling**: Built-in error tracking for debugging.
- **Lightweight**: Minimal overhead, ideal for small to medium projects.

## Installation

1. **Download**: Clone or download the repository from [GitHub](https://github.com/DigitalEforce/SimpleDB).
2. **Include**: Add `SimpleDB.php` to your project:
   ```php
   require_once 'SimpleDB.php';
   ```
3. **Usage**: Initialize and start querying (see examples below).

## Requirements

- PHP 7.4 or higher
- MySQL 5.7 or higher
- MySQLi extension enabled

## Quick Start

```php
require_once 'SimpleDB.php';

// Initialize SimpleDB
$db = new SimpleDB('localhost', 'username', 'password', 'database');

// Run a simple query
$result = $db->query('SELECT * FROM users');

// Fetch results as objects
$users = $db->fetchObjects($result);
foreach ($users as $user) {
    echo $user->name . '<br>';
}

// Use prepared statements
$result = $db->preparedQuery('SELECT * FROM users WHERE id = ?', [1]);
$user = $db->fetchObjects($result)[0];
echo $user->name;
```

## Usage Examples

### Connecting to a Database

```php
$db = new SimpleDB('localhost', 'username', 'password', 'database', true);
if (!$db->connect()) {
    echo 'Connection failed: ' . $db->getLastError();
}
```

### Executing Queries

```php
// Simple SELECT query
$result = $db->query('SELECT * FROM posts WHERE published = 1');
$posts = $db->fetchArrays($result);

// Prepared statement for INSERT
$db->preparedQuery('INSERT INTO posts (title, content) VALUES (?, ?)', ['New Post', 'Content here']);
```

### Enabling Query Caching

```php
$db->enableCache(true);
$result = $db->query('SELECT * FROM categories', true); // Cache this query
```

### Escaping Strings

```php
$safe_string = $db->escape($_POST['user_input']);
$result = $db->query("SELECT * FROM users WHERE name = '$safe_string'");
```

## Methods

- `connect()`: Establishes a database connection.
- `query($query, $cache)`: Executes a SQL query, optionally caching results.
- `preparedQuery($query, $params)`: Executes a prepared statement with parameters.
- `fetchObjects($result)`: Fetches query results as an array of objects.
- `fetchArrays($result)`: Fetches query results as an array of associative arrays.
- `escape($string)`: Escapes a string for safe SQL queries.
- `enableCache($enable)`: Enables or disables query caching.
- `getLastQuery()`: Returns the last executed query.
- `getLastError()`: Returns the last error message.
- `getQueryCount()`: Returns the total number of queries executed.
- `disconnect()`: Closes the database connection.

## Contributing

Contributions are welcome! Please:

1. Fork the repository.
2. Create a new branch (`git checkout -b feature-name`).
3. Commit your changes (`git commit -m 'Add feature'`).
4. Push to the branch (`git push origin feature-name`).
5. Open a pull request.

## Issues

Found a bug? Have a feature request? Open an issue on [GitHub](https://github.com/DigitalEforce/SimpleDB/issues).

## License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## Author

Created by [Naveed-ur-Rehman](https://github.com/DigitalEforce). Follow me on [Facebook](https://facebook.com/navpak) for updates!

---

⭐ **Star this repository** if you find SimpleDB useful! 🚀