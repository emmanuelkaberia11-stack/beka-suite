# Installation Guide

1. Copy the package into the PHPNuxBill installation root under `plugins/beka_suite/`.
2. Include the bootstrap file from the PHPNuxBill plugin loader if you want the admin menu to surface automatically.
3. Import the migration file in `database/migrations/001_beka_suite_schema.php`.
4. Configure router credentials and payment gateway secrets in the secure application config.
5. Run the payment and router API endpoints under a role-aware admin session.

## Security notes

- Always store router and payment secrets encrypted or in an environment-backed config layer.
- Validate all POST and GET requests with PHPNuxBill's existing helpers.
- Keep web and API endpoints behind supervised admin roles.
