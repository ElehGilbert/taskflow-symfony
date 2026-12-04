#Project Installation and complete Setup

`` composer create-project symfony/skeleton:"7.4.*" taskflow ``
cd taskflow
`` composer require webapp``


``composer require symfony/orm-pack symfony/serializer-pack``


``composer require symfony/validator symfony/security-csrf``


``composer require symfony/security-bundle symfony/rate-limiter``


``composer require "easycorp/easyadmin-bundle:^4.24"``


``composer require --dev symfony/maker-bundle symfony/test-pack``


``composer require --dev doctrine/doctrine-fixtures-bundle``


``php bin/console about``


``composer check-platform-reqs  ``


Use real environment variables or your platform’s secret store in production. Know


PHP & SYMFONY • COMPLETE COURSE
which environment is running:  production

```
php bin/console debug:router
php bin/console router:match /health
php bin/console debug:container
php bin/console debug:autowiring
php bin/console lint:yaml config
```

make database changes repeatable and reviewable.

`php bin/console make:migration`
`php bin/console doctrine:migrations:migrate`
`php bin/console doctrine:schema:validate`
`php bin/console doctrine:migrations:status`