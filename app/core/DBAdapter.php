<?php
// app/core/DBAdapter.php

class DBAdapter {
    private $pdo;
    public $insert_id;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function query($sql, $params = []) {
        try {
            // Handle INSERT/UPDATE/DELETE
            if (stripos(trim($sql), 'SELECT') !== 0 && stripos(trim($sql), 'SHOW') !== 0 && stripos(trim($sql), 'DESCRIBE') !== 0) {
                if (!empty($params)) {
                    $stmt = $this->pdo->prepare($sql);
                    $result = $stmt->execute($params);
                    $this->insert_id = $this->pdo->lastInsertId();
                    return $result;
                }
                $rows = $this->pdo->exec($sql);
                $this->insert_id = $this->pdo->lastInsertId();
                return $rows !== false; // Return true on success
            }
            
            // Handle SELECT
            if (!empty($params)) {
                $stmt = $this->pdo->prepare($sql);
                $stmt->execute($params);
            } else {
                $stmt = $this->pdo->query($sql);
            }
            
            if ($stmt) {
                return new DBStatementAdapter($stmt);
            }
            return false;

        } catch (PDOException $e) {
            return false;
        }
    }

    public function real_escape_string($string) {
        // PDO::quote returns a quoted string usually 'string'. We strip the quotes.
        $quoted = $this->pdo->quote($string);
        if ($quoted === false) return $string; // Fallback
        return substr($quoted, 1, -1);
    } // End of real_escape_string

    public function getError() {
        return implode(" - ", $this->pdo->errorInfo());
    }
}

class DBStatementAdapter {
    private $stmt;
    private $_rows    = null;  // buffered rows for rewindable iteration
    private $_pos     = 0;     // current cursor position
    private $_buffered = false; // whether we have buffered (needed after data_seek)
    public  $num_rows;

    public function __construct($stmt) {
        $this->stmt     = $stmt;
        $this->num_rows = $stmt->rowCount();
    }

    /**
     * Rewind the result set cursor to a given position.
     * PDO doesn't support native seek; we buffer all rows on first call.
     */
    public function data_seek($offset = 0) {
        if (!$this->_buffered) {
            $this->_rows     = $this->stmt->fetchAll(PDO::FETCH_OBJ);
            $this->_buffered = true;
        }
        $this->_pos = (int) $offset;
    }

    public function fetch_object() {
        // If buffered mode (after data_seek), use internal array
        if ($this->_buffered) {
            if ($this->_pos < count($this->_rows)) {
                return $this->_rows[$this->_pos++];
            }
            return false;
        }
        // Normal mode: delegate to PDO
        $row = $this->stmt->fetchObject();
        return $row ?: false;
    }
    
    public function fetch_assoc() {
        return $this->stmt->fetch(PDO::FETCH_ASSOC);
    }
}
