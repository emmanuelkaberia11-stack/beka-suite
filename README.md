# Beka Suite

Professional enterprise plugin suite for PHPNuxBill. This package is organized as a modular plugin package that can be installed with minimal changes to the PHPNuxBill core.

## Included modules

- Router Manager
- Router Scanner
- Router Provisioning
- Landing Page Builder
- Landing Page Publisher
- Payment Gateway
- Radius Manager
- Walled Garden Manager
- Dashboard
- Monitoring
- Backup Manager

## Package structure

- `modules/` – self-contained MVC module folders
- `api/` – JSON endpoints
- `assets/` – frontend assets
- `database/migrations/` – migration stubs
- `docs/` – technical reference
- `install/` – installation guide

## Notes

- The implementation stays decoupled from the PHPNuxBill core.
- Each module uses prepared statements, strict validation, and RBAC-friendly controller entrypoints.
- A plugin bootstrap file in the PHPNuxBill plugin directory binds the suite into the admin menu.
