# Courier Service

CLI application for Everest Engineering coding challenge.

## Setup

```bash
composer install
```

## Usage

### Phase 1 - Calculate Cost

```bash
php bin/run.php calculate-cost < input.txt
```

Input format:

```
100 3
PKG1 5 5 OFR001
PKG2 15 5 OFR002
PKG3 10 100 OFR003
```

Output:

```
PKG1 0 175
PKG2 0 275
PKG3 35 665
```

### Phase 2 - Estimate Delivery

```bash
php bin/run.php estimate-delivery < input-phase2.txt
```

Input format:

```
100 5
PKG1 50 30 OFR001
PKG2 75 125 OFR008
PKG3 175 100 OFR003
PKG4 110 60 OFR002
PKG5 155 95 OFR003
2 70 200
```

Output format: `pkg_id discount total_cost delivery_time`

## Tests

```bash
vendor/bin/phpunit
```
