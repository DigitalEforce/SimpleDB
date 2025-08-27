<?php
/**
 * SimpleDB - A lightweight PHP database abstraction class inspired by ezSQL
 *
 * Provides an easy-to-use interface for MySQL database operations with support for
 * prepared statements, query caching, and error handling.
 *
 * @author Naveed-ur-Rehman
 * @version 1.0
 * @link https://github.com/DigitalEforce/SimpleDB
 */
class SimpleDB {
    private $connection;
    private $host;
    private $username;
    private $password;
    private $database;
    private $last_query;
    private $last_error;
    private $query_count = 0;
    private $cache_enabled = false;
    private $cache = [];

    /**
     * Constructor to initialize database connection
     *
     * @param string $host Database host
     * @param string $username Database username
     * @param string $password Database password
     * @param string $database Database name
     * @param bool $connect Whether to connect immediately
     */
    public function __construct($host, $username, $password, $database, $connect = true) {
        $this->host = $host;
        $this->username = $username;
        $this->password = $password;
        $this->database = $database;

        if ($connect) {
            $this->connect();
        }
    }

    /**
     * Establishes a connection to the database
     *
     * @return bool True on success, false on failure
     */
    public function connect() {
        try {
            $this->connection = new mysqli($this->host, $this->username, $this->password, $this->database);
            if ($this->connection->connect_error) {
                $this->last_error = $this->connection->connect_error;
                return false;
            }
            return true;
        } catch (Exception $e) {
            $this->last_error = $e->getMessage();
            return false;
        }
    }

    /**
     * Executes a SQL query and returns results
     *
     * @param string $query SQL query to execute
     * @param bool $cache Whether to cache the query result
     * @return mixed Query result or false on failure
     */
    public function query($query, $cache = false) {
        $this->last_query = $query;
        $this->query_count++;

        // Check cache if enabled
        if ($this->cache_enabled && $cache && isset($this->cache[$query])) {
            return $this->cache[$query];
        }

        try {
            $result = $this->connection->query($query);
            if ($result === false) {
                $this->last_error = $this->connection->error;
                return false;
            }

            // Cache results if enabled
            if ($this->cache_enabled && $cache) {
                $this->cache[$query] = $result;
            }

            return $result;
        } catch (Exception $e) {
            $this->last_error = $e->getMessage();
            return false;
        }
    }

    /**
     * Executes a prepared statement with parameters
     *
     * @param string $query SQL query with placeholders
     * @param array $params Parameters to bind
     * @return mixed Query result or false on failure
     */
    public function preparedQuery($query, $params = []) {
        $this->last_query = $query;
        $this->query_count++;

        try {
            $stmt = $this->connection->prepare($query);
            if ($stmt === false) {
                $this->last_error = $this->connection->error;
                return false;
            }

            if (!empty($params)) {
                $types = str_repeat('s', count($params)); // Assume all params are strings for simplicity
                $stmt->bind_param($types, ...$params);
            }

            $stmt->execute();
            $result = $stmt->get_result();
            $stmt->close();

            return $result ?: true; // Return true for non-SELECT queries
        } catch (Exception $e) {
            $this->last_error = $e->getMessage();
            return false;
        }
    }

    /**
     * Fetches results as an array of objects
     *
     * @param mysqli_result $result Query result
     * @return array Array of result objects
     */
    public function fetchObjects($result) {
        $results = [];
        while ($row = $result->fetch_object()) {
            $results[] = $row;
        }
        return $results;
    }

    /**
     * Fetches results as an array of associative arrays
     *
     * @param mysqli_result $result Query result
     * @return array Array of result arrays
     */
    public function fetchArrays($result) {
        $results = [];
        while ($row = $result->fetch_assoc()) {
            $results[] = $row;
        }
        return $results;
    }

    /**
     * Escapes a string for safe SQL queries
     *
     * @param string $string String to escape
     * @return string Escaped string
     */
    public function escape($string) {
        return $this->connection->real_escape_string($string);
    }

    /**
     * Enables or disables query caching
     *
     * @param bool $enable Whether to enable caching
     */
    public function enableCache($enable = true) {
        $this->cache_enabled = $enable;
        if (!$enable) {
            $this->cache = [];
        }
    }

    /**
     * Gets the last executed query
     *
     * @return string Last query
     */
    public function getLastQuery() {
        return $this->last_query;
    }

    /**
     * Gets the last error message
     *
     * @return string Last error
     */
    public function getLastError() {
        return $this->last_error;
    }

    /**
     * Gets the total number of queries executed
     *
     * @return int Query count
     */
    public function getQueryCount() {
        return $this->query_count;
    }

    /**
     * Closes the database connection
     */
    public function disconnect() {
        if ($this->connection) {
            $this->connection->close();
        }
    }

    /**
     * Destructor to ensure connection is closed
     */
    public function __destruct() {
        $this->disconnect();
    }
}
?>