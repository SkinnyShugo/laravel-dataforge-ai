# DataForge AI Python Runtime

This runtime is optional. It is installed through Artisan commands, not during `composer require`.

```bash
php artisan dataforge-ai:install-python
php artisan dataforge-ai:model:install your-username/dataforge-mapper
php artisan dataforge-ai:serve-python
```

The FastAPI service exposes:

- `GET /health`
- `POST /chat`
- `POST /map`
- `POST /embed`
- `POST /extract`
- `POST /agent/run`
- `POST /train/start`
- `POST /mcp/tools`
- `POST /mcp/call`

The runtime uses local model files when available. If no model is installed yet, mapping and extraction endpoints use deterministic heuristics so local development still works.
