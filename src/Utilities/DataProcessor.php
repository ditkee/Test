<?php
/**
 * DataProcessor
 * 
 * Utility class for consistent data handling throughout the application.
 * Centralizes array/string conversions, filtering, and normalization.
 */
class DataProcessor
{
    /**
     * Join array elements into a delimited string
     * 
     * @param array $data
     * @param string $separator
     * @param bool $filterEmpty Remove empty values
     * @param bool $unique Remove duplicates
     * @return string
     */
    public static function joinArray(
        array $data,
        string $separator = ',',
        bool $filterEmpty = true,
        bool $unique = true
    ): string {
        if ($filterEmpty) {
            $data = array_filter($data);
        }
        
        if ($unique) {
            $data = array_unique($data);
        }
        
        return implode($separator, array_map('trim', $data));
    }

    /**
     * Split delimited string into array
     * 
     * @param string|null $data
     * @param string $separator
     * @param bool $filterEmpty Remove empty values
     * @param bool $unique Remove duplicates
     * @return array
     */
    public static function splitArray(
        ?string $data,
        string $separator = ',',
        bool $filterEmpty = true,
        bool $unique = true
    ): array {
        if (!$data || !is_string($data)) {
            return [];
        }
        
        $array = explode($separator, $data);
        $array = array_map('trim', $array);
        
        if ($filterEmpty) {
            $array = array_filter($array);
        }
        
        if ($unique) {
            $array = array_unique($array);
        }
        
        return array_values($array);
    }

    /**
     * Convert pipe-delimited multi-value records to array of arrays
     * Used for expenses, software, coursework deadlines
     * 
     * @param string|null $data Pipe-delimited string of records
     * @return array Array of arrays
     */
    public static function splitRecords(?string $data): array
    {
        if (!$data) {
            return [];
        }
        
        $records = [];
        $rows = explode('|', trim($data, '|'));
        
        foreach ($rows as $row) {
            if (!empty($row)) {
                $records[] = explode('|', $row);
            }
        }
        
        return $records;
    }

    /**
     * Join array of records into pipe-delimited string
     * 
     * @param array $records Array of arrays to join
     * @return string Pipe-delimited string
     */
    public static function joinRecords(array $records): string
    {
        $formatted = [];
        
        foreach ($records as $record) {
            if (is_array($record)) {
                $filtered = array_filter($record);
                if (!empty($filtered)) {
                    $formatted[] = implode('|', $filtered);
                }
            }
        }
        
        return empty($formatted) ? '' : implode('|', $formatted);
    }

    /**
     * Normalize a value - handles null, empty strings, and type conversion
     * 
     * @param mixed $value
     * @param string $type 'int', 'bool', 'string', 'float'
     * @param mixed $default Default value if empty
     * @return mixed
     */
    public static function normalize($value, string $type = 'string', $default = null)
    {
        if ($value === null || $value === '') {
            return $default;
        }
        
        switch ($type) {
            case 'int':
                return (int)$value;
            case 'float':
                return (float)$value;
            case 'bool':
                return in_array($value, [1, '1', true, 'true', 'yes'], true);
            case 'string':
            default:
                return (string)$value;
        }
    }

    /**
     * Extract only specified keys from array
     * 
     * @param array $data
     * @param array $keys Keys to extract
     * @return array
     */
    public static function extract(array $data, array $keys): array
    {
        $result = [];
        
        foreach ($keys as $key) {
            if (isset($data[$key])) {
                $result[$key] = $data[$key];
            }
        }
        
        return $result;
    }

    /**
     * Rename array keys based on mapping
     * 
     * @param array $data
     * @param array $mapping Old key => new key
     * @return array
     */
    public static function rename(array $data, array $mapping): array
    {
        $result = [];
        
        foreach ($data as $key => $value) {
            $newKey = $mapping[$key] ?? $key;
            $result[$newKey] = $value;
        }
        
        return $result;
    }

    /**
     * Flatten multi-dimensional array into single dimension with dot notation keys
     * 
     * @param array $array
     * @param string $prefix
     * @return array
     */
    public static function flatten(array $array, string $prefix = ''): array
    {
        $result = [];
        
        foreach ($array as $key => $value) {
            $newKey = $prefix ? $prefix . '.' . $key : $key;
            
            if (is_array($value)) {
                $result = array_merge($result, self::flatten($value, $newKey));
            } else {
                $result[$newKey] = $value;
            }
        }
        
        return $result;
    }

    /**
     * Get value using dot notation (e.g., 'user.profile.name')
     * 
     * @param array $data
     * @param string $key Dot-notated key
     * @param mixed $default
     * @return mixed
     */
    public static function get(array $data, string $key, $default = null)
    {
        $keys = explode('.', $key);
        
        foreach ($keys as $k) {
            if (!isset($data[$k])) {
                return $default;
            }
            $data = $data[$k];
        }
        
        return $data;
    }

    /**
     * Set value using dot notation
     * 
     * @param array $data Reference to data array
     * @param string $key Dot-notated key
     * @param mixed $value
     * @return array
     */
    public static function set(array &$data, string $key, $value): array
    {
        $keys = explode('.', $key);
        $current = &$data;
        
        foreach ($keys as $k) {
            if (!isset($current[$k])) {
                $current[$k] = [];
            }
            $current = &$current[$k];
        }
        
        $current = $value;
        return $data;
    }

    /**
     * Filter array by value
     * 
     * @param array $data
     * @param mixed $value Value to search for
     * @return array Filtered array
     */
    public static function filterByValue(array $data, $value): array
    {
        return array_filter($data, fn($item) => $item === $value);
    }

    /**
     * Group array by key
     * 
     * @param array $data
     * @param string $key Key to group by
     * @return array Grouped array
     */
    public static function groupBy(array $data, string $key): array
    {
        $result = [];
        
        foreach ($data as $item) {
            if (is_array($item) && isset($item[$key])) {
                $groupKey = $item[$key];
                if (!isset($result[$groupKey])) {
                    $result[$groupKey] = [];
                }
                $result[$groupKey][] = $item;
            }
        }
        
        return $result;
    }

    /**
     * Sanitize input data - remove XSS vectors
     * 
     * @param mixed $data
     * @return mixed Sanitized data
     */
    public static function sanitize($data)
    {
        if (is_array($data)) {
            return array_map([self::class, 'sanitize'], $data);
        }
        
        if (is_string($data)) {
            return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
        }
        
        return $data;
    }

    /**
     * Map array values using callable
     * 
     * @param array $data
     * @param callable $callback
     * @return array
     */
    public static function map(array $data, callable $callback): array
    {
        return array_map($callback, $data);
    }

    /**
     * Reduce array to single value using callable
     * 
     * @param array $data
     * @param callable $callback
     * @param mixed $initial Initial value
     * @return mixed
     */
    public static function reduce(array $data, callable $callback, $initial = null)
    {
        return array_reduce($data, $callback, $initial);
    }
}
?>
