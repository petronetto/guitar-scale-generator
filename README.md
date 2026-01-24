This file provides guidance when working with code in this repository.

## Project Overview

Guitar Scale Generator is a web application built with PHP 8.5+/Symfony 8.0 that visualizes guitar scales on a fretboard. It uses Alpine.js + Tailwind CSS for the frontend.

## Commands

All commands must run inside Docker. Start services first, then use `docker compose exec php` for all PHP commands.

```bash
# Start services (port 8080)
docker compose up -d php nginx

# Run all quality checks (tests, rector, phpstan, linter)
docker compose exec php composer qa

# Testing
docker compose exec php composer test            # Run PHPUnit tests
docker compose exec php composer test-coverage   # Generate HTML coverage report

# Static Analysis & Linting
docker compose exec php composer phpstan         # PHPStan level 9 analysis
docker compose exec php composer linter          # PHP CS Fixer dry-run
docker compose exec php composer linter-fix      # Apply code style fixes
docker compose exec php composer rector          # Rector dry-run
docker compose exec php composer rector-fix      # Apply Rector refactorings

# Symfony console
docker compose exec php bin/console
```

## Architecture

This codebase follows Domain-Driven Design with strict separation of concerns:

### Domain Layer (`src/Domain/`)
Pure business logic with no framework dependencies:
- **Scale/**: Music theory - `Note`, `Interval`, `ScaleType`, `GeneratedScale`, `ScaleDefinition`
- **Fretboard/**: Guitar domain - `Tuning`, `FretboardPosition`

All domain objects are **immutable value objects** using `readonly` classes with private constructors and static factory methods (`create()`, `from*()`).

### Service Layer (`src/Service/`)
- `ScaleGenerator`: Generates scale notes from root note and scale type
- `ScaleRepository`: In-memory repository for scale definitions (no database)
- `FretboardMapper`: Maps scales to fretboard positions (22 frets × 6 strings)

### HTTP Layer (`src/Controller/`)
Single controller (`FretboardController`) with two routes:
- `GET /` - Main page render
- `GET /fretboard` - AJAX partial for fretboard updates

### Frontend (`assets/`, `templates/`)
- Alpine.js controller handles interactivity and URL state management
- Tailwind CSS with custom fretboard color theme
- HTMX-like pattern: fetches `/fretboard` endpoint for partial updates

## Code Patterns

- **Strict types everywhere**: `declare(strict_types=1)` in all files
- **No getters/setters**: Methods like `name()`, `semitoneIndex()` expose data
- **Factory pattern**: Static constructors (`Note::create('C')`, `Interval::fromSemitones(7)`)
- **Early returns**: Minimal nesting, guard clauses over if-else chains
- **Behavior over data**: Domain objects expose behavior, not raw properties

## Testing

74 tests with 297 assertions covering all layers:
- `tests/Domain/`: Unit tests for value objects
- `tests/Service/`: Unit tests for services
- `tests/Controller/`: Integration tests for HTTP endpoints

Run a single test file:
```bash
docker compose exec php ./vendor/bin/phpunit tests/Domain/Scale/NoteTest.php
```

Run a single test method:
```bash
docker compose exec php ./vendor/bin/phpunit --filter testCreateValidNote
```
