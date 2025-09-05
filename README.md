# Service Provider Directory

A lightweight Laravel 10 module that lists service providers with category filtering and a simple profile page. The focus is on fast TTFB and great LCP through minimal render blocking, eager loading to avoid N+1, and a small feature test suite.

## Table of Contents
- [Overview](#overview)
- [Tech Stack](#tech-stack)
- [Requirements](#requirements)
- [Installation](#installation)
- [Testing](#testing)

## Overview
- List providers with: **name**, **short description**, **logo**, **category**
- Filter by category using a query param
- Provider profile page with basic details
- Eloquent models and Blade views only
- Small, predictable query footprint

## Tech Stack
- PHP 8.1+ and **Laravel 10.x**
- **Eloquent ORM**
- **Blade** templates
- **MySQL** (or compatible)

## Requirements
- PHP 8.1+
- MySQL
- Composer

No Node or npm are required. All CSS is inlined directly in the layout to reduce render blocking.

## Installation
```bash
cp .env.example .env
```
```bash
php artisan key:generate
```
- Update DB credentials in .env
```bash
php artisan migrate:fresh --seed
```
## Testing
```bash
php artisan test
```
