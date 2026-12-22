# Krewire PHP Libraries (`krewire/php`)

> Layer 5 **Krewire Libraries** — zero-dependency PHP `>= 8.2` library package structured as `php/<module>/<submodule>/`, MIT licensed.

## Namespaces

| Namespace | Path | Class |
|---|---|---|
| `Krewire\Core\Config\` | `core/config/src/` | `Config` |
| `Krewire\Core\Errors\` | `core/errors/src/` | `KrewireException` |
| `Krewire\Core\Env\` | `core/env/src/` | `Env` |
| `Krewire\Core\Log\` | `core/log/src/` | `Logger` |
| `Krewire\Security\` | `security/http/src/` | `SafeGuard` |
| `Krewire\Security\Validation\` | `security/validation/src/` | `Validator` |
| `Krewire\Web\` | `web/src/` | `HttpClient` |
| `Krewire\Mcp\` | `mcp/src/` | `McpClient` |

## Installation

```json
{
  "repositories": [
    { "type": "composer", "url": "https://pkg.krewire.com/php/packages.json" }
  ]
}
```

```bash
composer require krewire/php
```

## Test

```bash
composer test
# or: php tests/run.php
```

## Documentation

- [docs/index.md](docs/index.md) — Documentation hub
- [docs/getting-started.md](docs/getting-started.md) — Quick start
- [docs/modules/index.md](docs/modules/index.md) — Namespace reference
