# Guitar Scale Generator

A modern, interactive web application built with **PHP 8.5** and **Symfony 8.0** that visualizes guitar scales on a fretboard. This project demonstrates Domain-Driven Design (DDD) principles, strict typing, and a clean architecture.

## 🌟 Features

- **Interactive Fretboard**: Visualize scales across the entire fretboard (22 frets).
- **Scale Variety**: Support for multiple scale types including Major, Minor, Pentatonics, and more.
- **Key Selection**: dynamic root note selection to generate scales in any key.
- **Visual Cues**: Distinct highlighting for Root notes vs. Scale notes.
- **Responsive Design**: Built with Tailwind CSS for a modern, mobile-friendly interface.
- **Instant Updates**: Powered by Alpine.js for seamless, non-blocking UI updates.

## 📋 Requirements

- **Docker** and **Docker Compose**
- **Make** (optional, but recommended for running commands)

## 🚀 Quick Start

The easiest way to get started is using the provided `Makefile`.

### 1. Start the Application
```bash
make up
```
This will build the Docker containers and start the application in development mode.
Access the app at: **http://localhost:8080**

### 2. Stop the Application
```bash
make down
```

## 🛠️ Development Workflow

All development commands are orchestrated via the `Makefile`.

### Container Management
```bash
make build           # Build dev containers
make up              # Start dev environment
make down            # Stop containers
make restart         # Restart containers
make logs            # Follow container logs
make shell           # Open a shell inside the PHP container
```

### Dependency Management
```bash
make composer-install                 # Install dependencies
make composer-require PACKAGE=vendor  # Add a package
make composer-update                  # Update all packages
```

### Code Quality & Testing
```bash
make qa              # Run full Quality Assurance suite (Lint + Test)
make test            # Run PHPUnit tests
make test-coverage   # Generate HTML coverage report
make phpstan         # Run static analysis
make fix             # Auto-fix code style issues (PHP-CS-Fixer)
make lint            # Check code style without fixing
```

### Production Build
To test the production build locally:
```bash
make build ENV=prod  # Build optimized images (no dev deps, assets built)
make up ENV=prod     # Start in production mode
```

## 🏗️ Architecture

This codebase follows **Domain-Driven Design (DDD)** with strict separation of concerns:

### Domain Layer (`src/Domain/`)
Pure business logic with **no framework dependencies**.
- **Scale/**: Music theory concepts (`Note`, `Interval`, `ScaleType`, `GeneratedScale`, `ScaleDefinition`).
- **Fretboard/**: Guitar mechanics (`Tuning`, `FretboardPosition`).

All domain objects are **immutable value objects**, utilizing PHP 8.2+ `readonly` classes and static factory methods.

### Service Layer (`src/Service/`)
- `ScaleGenerator`: Orchestrates the creation of scales from a Root Note and Scale Type.
- `FretboardMapper`: Maps abstract musical scales onto the physical grid of a guitar fretboard.
- `ScaleRepository`: Provides access to scale definitions.

### HTTP Layer (`src/Controller/`)
A slim controller (`FretboardController`) that handles requests and delegates logic to services.
- `GET /`: Renders the main application shell.
- `GET /fretboard`: Handles AJAX requests for partial page updates (HTMX-style interactions using Alpine.js).

### Frontend
- **Alpine.js**: Handles client-side reactivity and fetching partials.
- **Tailwind CSS**: Utility-first styling with a custom configuration for the fretboard UI.

## 🧩 Code Patterns

- **Strict Typing**: `declare(strict_types=1)` enables robust type safety.
- **Immutable Objects**: State changes result in new objects, preventing side effects.
- **Factory Pattern**: Static constructors (e.g., `Note::create('C')`) ensure valid object state.
- **Guard Clauses**: Early returns reduce nesting and improve readability.
- **Rich Domain Model**: Logic resides in domain objects, not services or controllers.

## 🧪 Testing

The project maintains a high standard of code quality with a comprehensive test suite.

- **Unit Tests**: Cover Domain logic and Services (`tests/Domain`, `tests/Service`).
- **Integration Tests**: Verify Controller responses (`tests/Controller`).

Run specific tests:
```bash
# Run all tests
make test

# Run a specific test file
make shell
./vendor/bin/phpunit tests/Domain/Scale/NoteTest.php
```

## 📄 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

