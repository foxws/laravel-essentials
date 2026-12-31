---
section: Reference
order: 1
---

# Configuration Reference

Publish the config file to change any of these options:

```bash
php artisan vendor:publish --tag="essentials-config"
```

| Key | Env | Default | Description |
| --- | --- | --- | --- |
| `configurables` | `ESSENTIALS_CONFIGURABLES` | see [Configurables](configurables.md#built-in-configurables) | The list of configurable classes to apply on boot. The env variable takes a comma-separated list of classes. |
| `prefetch_entrypoints` | — | `[]` | The frontend entrypoints whose assets are prefetched from a cacheable route instead of the HTML. See [Moving the prefetch list](configurables.md#moving-the-prefetch-list-out-of-the-html). |
| `trusted_proxies` | `TRUSTED_PROXIES` | `null` | The proxies to trust, set with `TrustProxies::at()`. `auto` picks them for Laravel Cloud or elsewhere. See [Trusting proxies](configurables.md#trusting-proxies-from-the-environment). |
| `morph_map` | — | `[]` | `alias => Model::class` pairs, enforced with `Relation::enforceMorphMap()`. |

See [Configurables](configurables.md) for what each entry in `configurables` does.

## Morph map example

```php
// config/essentials.php
'morph_map' => [
    'user' => App\Models\User::class,
    'post' => Domain\Posts\Models\Post::class,
],
```
