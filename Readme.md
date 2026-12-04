## Important Notes
* Must learn 

``
For larger listings, learn ` keyset pagination:` request records with an ID below the last seen ID and
a bounded limit. `Offset pagination` is easy to teach, but large offsets are expensive and
concurrent inserts can shift pages. Whichever method you use, document ordering and
consistency expectations

``


`API Platform option:` after understanding these manual controllers, try `API Platform` for
resources, metadata, documentation, pagination, and state providers/processors. It is a
separate abstraction, not a required dependency for Symfony controllers. Compare generated
behavior with your security and output contracts before adopting it

# Build project
`composer install`
`php bin/console cache:clear`
`php bin/console assets:install`


# Run Project

` symfony server:start    ` this is only when symfony CLI is installed

`php -S 127.0.0.1:8000 -t public`



# Project Installation and complete Setup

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

`php bin/console make:migration` : Creates a Doctrine migration, can see the migration in the migration folder
`php bin/console doctrine:migrations:migrate` : This pushes the migration to the Database.
`php bin/console doctrine:schema:validate` : Validates the db to see if its files are synced with the migration files
`php bin/console doctrine:migrations:status`


Composer namespaces Gi

`composer install`
`composer dump-autoload`
`composer validate --strict`
`composer audit`


 Know which environment is running: 
production.
dev, 
test, or prod. A development setting can be dangerous in

`php bin/console debug:router`
`php bin/console router:match /health`
`php bin/console debug:container`
`php bin/console debug:autowiring`
`php bin/console lint:yaml config`

