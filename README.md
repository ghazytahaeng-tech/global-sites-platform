# Global Sites Platform

A WordPress Multisite platform for managing shared configuration across multiple regional websites.

## Overview

Global Sites Platform is a custom WordPress plugin built on top of WordPress Multisite.

It provides a centralized Network Admin interface where administrators can view and manage multiple websites from one place.

Each site can have its own:

* Country
* Language
* Currency

The platform also provides a custom REST API for retrieving and updating site configuration.

## Features

* WordPress Multisite support
* Centralized Network Admin dashboard
* List all sites in the network
* View site URL and Site ID
* Edit country, language, and currency
* Custom REST API
* REST API authentication using WordPress nonces
* Network administrator permission checks
* Input validation and sanitization
* Docker-based local development
* MySQL 8 database
* Plugin-based architecture

## Architecture

```text
                    WordPress Multisite
                            |
                +-----------+-----------+
                |                       |
                v                       v
        Network Admin              REST API
                |                       |
                v                       v
      Global Sites Platform      /global-sites/v1
                |                       |
                +-----------+-----------+
                            |
                            v
                    Site Configuration
                            |
                +-----------+-----------+
                |           |           |
                v           v           v
             Country    Language    Currency
```

## Project Structure

```text
wordpress-multisite/
│
├── .gitignore
├── .htaccess
├── docker-compose.yml
├── README.md
│
└── wp-content/
    └── plugins/
        └── global-sites-platform/
            │
            ├── global-sites-platform.php
            │
            ├── admin/
            │   └── class-settings-page.php
            │
            └── includes/
                └── class-rest-api.php
```

## REST API

### Get All Sites

```http
GET /wp-json/global-sites/v1/sites
```

Example response:

```json
[
    {
        "id": 1,
        "name": "Global Sites Platform",
        "url": "http://localhost:8080",
        "country": "",
        "language": "",
        "currency": ""
    },
    {
        "id": 2,
        "name": "US",
        "url": "http://localhost:8080/site1",
        "country": "United States",
        "language": "en-US",
        "currency": "USD"
    },
    {
        "id": 3,
        "name": "UK",
        "url": "http://localhost:8080/uk",
        "country": "United Kingdom",
        "language": "en-GB",
        "currency": "GBP"
    }
]
```

### Update a Site

```http
PUT /wp-json/global-sites/v1/sites/{id}
```

Request body:

```json
{
    "country": "United States",
    "language": "en-US",
    "currency": "USD"
}
```

The API validates and sanitizes the submitted values before saving them.

## Permissions

The REST API requires the following WordPress capability:

```php
manage_network_options
```

This ensures that only authorized Network Administrators can modify network site configuration.

The admin interface is also registered inside the WordPress Network Admin area.

## Data Storage

Site-specific configuration is stored using WordPress Multisite blog options.

The plugin uses:

```text
global_sites_country
global_sites_language
global_sites_currency
```

This keeps each site's configuration separate while allowing administrators to manage everything from one centralized interface.

## Validation

The REST API validates incoming data before saving it.

### Country

Maximum length:

```text
100 characters
```

### Language

Supported examples:

```text
en
en-US
en-GB
ar
es
```

### Currency

Currency must use a three-letter uppercase code.

Examples:

```text
USD
EUR
GBP
```

Invalid values return an appropriate REST API error response.

Example:

```json
{
    "code": "invalid_currency",
    "message": "Currency must be a valid 3-letter uppercase code such as USD or EUR.",
    "data": {
        "status": 400
    }
}
```

## Security

The plugin follows WordPress security practices including:

* Capability checks with `current_user_can()`
* WordPress REST API nonces
* Input sanitization
* REST API validation callbacks
* Escaped HTML output
* Escaped URLs
* REST API error responses

Examples of WordPress security functions used:

```php
current_user_can()
sanitize_text_field()
esc_html()
esc_url()
rest_ensure_response()
```

## Local Development

The project uses Docker Compose for local development.

### Requirements

* Docker Desktop
* Git

### Start the Application

Run:

```bash
docker compose up -d
```

WordPress will be available at:

```text
http://localhost:8080
```

### Check Containers

```bash
docker compose ps
```

The project uses two main containers:

```text
wordpress-app
wordpress-db
```

### Stop the Application

```bash
docker compose down
```

## WordPress Multisite

The project uses WordPress Multisite with subdirectory-based sites.

Example network:

```text
http://localhost:8080/
http://localhost:8080/site1/
http://localhost:8080/uk/
```

The Network Admin dashboard is available at:

```text
http://localhost:8080/wp-admin/network/
```

The custom Global Sites Platform interface is available from the Network Admin menu.

## Docker Architecture

```text
                    Docker Compose
                         |
             +-----------+-----------+
             |                       |
             v                       v
       wordpress-app            wordpress-db
             |                       |
             |                       |
       WordPress + PHP              MySQL 8
             |
             v
    Global Sites Platform
             |
             v
      WordPress Multisite
```

The WordPress application connects to MySQL using:

```text
db:3306
```

## Design Decisions

### Why WordPress Multisite?

The project is designed for organizations managing multiple regional websites.

WordPress Multisite provides:

* One WordPress installation
* Multiple websites
* Centralized network administration
* Shared infrastructure
* Site-specific configuration

This makes it suitable for a global website platform with multiple regional sites.

### Why a Custom REST API?

The custom REST API separates the UI from the data layer.

This makes the platform easier to extend in the future with:

* React
* External services
* Automation
* Monitoring
* Deployment tools

### Why WordPress Blog Options?

Country, language, and currency are site-specific values.

Using Multisite blog options keeps each configuration associated with the correct site without introducing an unnecessary custom database table.

## Error Handling

The API returns appropriate HTTP errors for invalid requests.

For example, when an invalid currency is provided:

```text
400 Bad Request
```

When a requested site does not exist:

```text
404 Not Found
```

When the current user does not have the required permissions:

```text
401 Unauthorized
```

## Future Improvements

Possible future improvements include:

* Automated tests
* Pagination for large networks
* Bulk site configuration
* Site creation workflow
* Site deletion workflow
* Audit logs
* React-based admin interface
* CI/CD pipeline
* AWS deployment
* Redis caching
* Centralized logging
* Advanced role-based access control
* Improved internationalization support

## Project Goals

The main goal of this project is to demonstrate practical experience with:

* WordPress Multisite
* PHP
* WordPress Plugin Development
* REST API development
* Docker
* MySQL
* Authentication and authorization
* Input validation
* Network-level administration
* Modular code organization

## Author

**Ghazy Taha**
