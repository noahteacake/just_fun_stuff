# Active Item Filter

A lightweight, dependency-free PHP command-line script that parses a caret-delimited (`^`) usage log, filters for entries with a positive usage count, and exports the active item names to a clean text file.

## Features

* **Safe file handling:** Uses `file()` and `file_put_contents()` to prevent zero-byte read errors and resource leaks.
* **Cross-platform line endings:** Automatically handles both Unix (`\n`) and Windows (`\r\n`) line breaks.
* **Resilient parsing:** Safely skips blank lines, whitespace padding, and malformed rows missing the `^` delimiter.
* **Fast single-pass write:** Collects matching records in memory and writes the output file in a single disk operation.

## Requirements

* **PHP 8.0** or higher (required for `str_contains()`).
* Read permissions for the input file (`amIUsed.txt`).
* Write permissions in the target directory to create or overwrite `used.txt`.

## Installation

1. **Verify your PHP version** by running the following command in your terminal:

   ```bash
   php -v

