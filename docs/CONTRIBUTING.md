# Contributing

Thanks for helping! Bug reports, ideas and pull requests are welcome.

1. Fork the repo and make a branch.
2. Keep changes small and focused; follow WordPress coding standards (tabs, escape output, check capabilities and nonces).
3. Add or update tests in `tests/` and run them: `composer install && vendor/bin/phpunit`.
4. Run `composer lint` (`php -l` on every PHP file). CI runs both on PHP 7.4 to 8.4.
5. Describe what changed and why in your pull request.

Please keep the plugin read-only: it should never modify or execute content.
Be kind and constructive in all discussions.
