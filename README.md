# TaskDICOUS

TaskDICOUS repository maintained by RasimAghayev

## Features

- Docker-first development workflow
- Community standards compliant (root level health files)
- CI validation on GitHub Actions and GitLab CI

## Tech Stack

- **Language**: Multiple
- **Framework**: Multiple
- **Database**: PostgreSQL
- **Cache**: Redis
- **Message Queue**: RabbitMQ
- **Container**: Docker / Docker Compose

## Badges

![CI](https://github.com/RasimAghayev/TaskDICOUS/actions/workflows/ci.yml/badge.svg)
![Docker Image Size](https://img.shields.io/docker/image-size/rasimaghayev/TaskDICOUS/latest)
![Coverage](https://img.shields.io/codecov/c/github/RasimAghayev/TaskDICOUS)

## Installation & Setup (Docker-first)

### Prerequisites

- Docker 24+ and Docker Compose v2+
- GNU Make 3.81+ (`winget install GnuWin32.Make` on Windows)

### Quick Start

```bash
# Clone the repository
git clone https://github.com/RasimAghayev/TaskDICOUS.git
cd TaskDICOUS

# Verify environment and build
make verify

# Start all services
make up

# Run tests
make test
```

### Manual Docker Compose (Alternative)

```bash
docker compose up -d --build
```

## Usage

### API Endpoints

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET    | `/api/health` | Health check |
| GET    | `/api/items` | List resources |
| POST   | `/api/items` | Create resource |

### CLI Commands

```bash
# Enter application shell
make shell

# Run database migrations
make migrate

# View logs
make logs
```

## Testing

```bash
# Run all tests
make test

# Run specific test suite
make test-unit
make test-integration

# Generate coverage report
make coverage
```

## Documentation

- [Deployment Guide](docs/DEPLOYMENT.md)
- [Operations Guide](docs/OPERATIONS.md)
- [API Documentation](docs/API.md)
- [Architecture Decision Records](docs/adr/)

## Contributing

Please read [CONTRIBUTING.md](CONTRIBUTING.md) for details on our code of conduct and the process for submitting pull requests.

## License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## Support

See [SUPPORT.md](SUPPORT.md) for support channels.

## Security

See [SECURITY.md](SECURITY.md) for vulnerability reporting.

## Accessibility

See [ACCESSIBILITY.md](ACCESSIBILITY.md) for our accessibility commitment.

---

### Azerbaijani Summary / Azərbaycan Dili Qısa Məlumat

Bu layihe aciq menbeli bir layihe olaraq toplum standartlarina uygun hazirlanib.
