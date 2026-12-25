# Krewire PHP Libraries (`krewire/php`)

> Layer 5 **Krewire Libraries** — zero-dependency PHP `>= 8.2` library mirroring `go/`'s 18-module architecture, MIT licensed.

## Modules (18 PSR-4 domains)

| Namespace | Path | Description |
|---|---|---|
| `Krewire\Ai\` | `ai/src/` | AI message and prompt contracts |
| `Krewire\App\` | `app/src/` | Composite application lifecycle container |
| `Krewire\Async\` | `async/src/` | Retry resilience helpers |
| `Krewire\Cache\` | `cache/src/` | In-memory TTL cache store |
| `Krewire\Config\` | `config/src/` | Typed config loader (`defaults < overrides < env`) |
| `Krewire\Core\{Bridge,Config,Env,Errors,Log}\` | `core/*/src/` | Bridge, secret expansion, env, exceptions, logger |
| `Krewire\Data\` | `data/src/` | In-memory repository contract |
| `Krewire\Infra\` | `infra/src/` | Declarative state drift diff |
| `Krewire\Mcp\` | `mcp/src/` | JSON-RPC 2.0 MCP client |
| `Krewire\Messaging\` | `messaging/src/` | In-process event bus |
| `Krewire\Observability\` | `observability/src/` | Health probe registry |
| `Krewire\Runtime\` | `runtime/src/` | Topological DAG planner |
| `Krewire\Security\{,Validation}\` | `security/*/src/` | Path/URL safety checks and field validation |
| `Krewire\Testing\` | `testing/src/` | Deterministic fake clock |
| `Krewire\Tui\` | `tui/src/` | ANSI stripping and terminal helpers |
| `Krewire\Ui\` | `ui/src/` | Safe HTML escaping and element rendering |
| `Krewire\Util\` | `util/src/` | Slug and pagination helpers |
| `Krewire\Web\` | `web/src/` | Typed JSON `HttpClient` |

## Test

```bash
composer dump-autoload
composer test
```

## Documentation

- [docs/index.md](docs/index.md) — Documentation hub
- [docs/getting-started.md](docs/getting-started.md) — Quick start
- [docs/modules/index.md](docs/modules/index.md) — Namespace reference
