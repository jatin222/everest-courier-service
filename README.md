# Courier Service CLI

## How to Run

### 1. Install dependencies

composer install

### 2. Prepare input file (input.txt)

100 3
PKG1 5 5 OFR001
PKG2 15 5 OFR002
PKG3 10 100 OFR003

### 3. Run the application

php bin/run.php calculate-cost < input.txt

### Output

PKG1 0 175
PKG2 0 275
PKG3 35 665

## Run Tests

### Windows

vendor\bin\phpunit

### Linux / macOS

vendor/bin/phpunit
