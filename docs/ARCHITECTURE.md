# Beka Suite Architecture

The package uses a single plugin namespace and separate MVC folders per module.

## Design principles

- Core billing remains inside PHPNuxBill.
- Router and landing page responsibilities are isolated under the plugin package.
- API endpoints return JSON so the frontend and backend remain decoupled.
- Database access uses ORM and prepared statement-friendly helpers.

## Module map

- `router_manager` → CRUD, API test, device metadata, uptime and utilization monitoring.
- `router_scanner` → scheduled/manual discovery pipeline and historical records.
- `router_provisioning` → idempotent RouterOS command generation.
- `landing_page_builder` → editor layout storage and versioned page templates.
- `payment_gateway` → payment transaction orchestration and callback handling.
- `radius_manager` → NAS and user profile configuration helpers.
- `walled_garden_manager` → secure DNS/IP allowlist generation.
- `dashboard` → metrics and realtime chart presentation.
- `monitoring` → health, network, and uptime monitoring services.
- `backup_manager` → router backup, export, and restore workflow.
