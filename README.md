This file provides guidance when working with code in this repository.

## Project Overview

Guitar Scale Generator is a web application built with PHP 8.5+/Symfony 8.0 that visualizes guitar scales on a fretboard. It uses Alpine.js + Tailwind CSS for the frontend.

## Quick Start

```bash
# Development
make up              # Start containers at http://localhost:8080
make down            # Stop containers

# Production (optimized)
make build ENV=prod  # Build with deps & assets
make up ENV=prod     # Start (no ports exposed)
```

## Commands

All commands run through the Makefile which handles Docker orchestration:

### Container Management
```bash
make build           # Build dev containers
make build ENV=prod  # Build prod (deps + assets)
make up              # Start dev
make up ENV=prod     # Start prod
make down            # Stop containers
make restart         # Restart
make ps              # List containers
make logs            # Follow logs
make shell           # Access container
```

### Composer
```bash
make composer-install                 # Install dependencies
make composer-require PACKAGE=vendor  # Add package
make composer-update                  # Update all
```

### Symfony Console
```bash
make console CMD="cache:clear"  # Run console command
make cc                         # Clear cache
make debug-router               # Show routes
```

### Quality Assurance
```bash
make test            # PHPUnit tests
make test-coverage   # Coverage report
make phpstan         # Static analysis
make rector          # Rector dry-run
make fix             # Fix code style
make lint            # Lint all
make qa              # Full QA check
```

### Inside Container
```bash
make shell              # Enter container
composer test           # Direct composer
bin/console debug:router
```

## Architecture

This codebase follows Domain-Driven Design with strict separation of concerns:

### Domain Layer (`src/Domain/`)
Pure business logic with no framework dependencies:
- **Scale/**: Music theory - `Note`, `Interval`, `ScaleType`, `GeneratedScale`, `ScaleDefinition`
- **Fretboard/**: Guitar domain - `Tuning`, `FretboardPosition`

All domain objects are **immutable value objects** using `readonly` classes with private constructors and static factory methods (`create()`, `from*()`).

### Service Layer (`src/Service/`)
- `ScaleGenerator`: Generates scale notes from root + scale type
- `ScaleRepository`: In-memory repository for scale definitions
- `FretboardMapper`: Maps scales to fretboard positions (22 frets × 6 strings)

### HTTP Layer (`src/Controller/`)
Single controller (`FretboardController`) with two routes:
- `GET /` - Main page render
- `GET /fretboard` - AJAX partial for fretboard updates

### Frontend (`assets/`, `templates/`)
- Alpine.js for interactivity and URL state
- Tailwind CSS with custom fretboard theme
- Partial updates via `/fretboard` endpoint

## Code Patterns

- **Strict types everywhere**: `declare(strict_types=1)` in all files
- **No getters/setters**: Methods like `name()`, `semitoneIndex()` expose data
- **Factory pattern**: Static constructors (`Note::create('C')`, `Interval::fromSemitones(7)`)
- **Early returns**: Minimal nesting, guard clauses over if-else chains
- **Behavior over data**: Domain objects expose behavior, not raw properties

## Docker Setup

Multi-stage builds with dev/prod configurations:

**Development:**
- Ports: 8080, 443
- Volume mounted (live reload)
- Debug enabled

**Production:**
- Dependencies installed (--no-dev)
- Assets built & minified
- Cache warmed & optimized
- No ports (use reverse proxy)
- No volumes

## Testing

Full test suite: 74 tests, 297 assertions

Structure:
- `tests/Domain/` - Value object units
- `tests/Service/` - Service layer units
- `tests/Controller/` - HTTP integration

Run specific tests:
```bash
make shell
./vendor/bin/phpunit tests/Domain/Scale/NoteTest.php
./vendor/bin/phpunit --filter testCreateValidNote
```
