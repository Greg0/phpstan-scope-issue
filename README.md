### PHPStan demo: potential “Discovering Symbols” issue

This repository is a minimal reproducible example prepared for a phpstan/phpstan issue. It demonstrates that running analysis on the full source tree passes, while limiting analysis to a sub‑path reports an error that appears related to symbol discovery across files (trait used by a class located outside the analysed path).

#### What’s inside
- Simple class `App\Module\Interface\Http\SimpleController` using a trait `App\Shared\Interface\Controller\ControllerTrait`.
- The trait method references `$this->contentA` and `$this->contentB` which are defined as promoted properties in the consuming class.
- Two PHPStan configs:
  - `phpstan.ok.neon` — analyses the whole `src/` tree (expected: OK)
  - `phpstan.nok.neon` — analyses only `src/Module/` (expected: NOK)

The hypothesis is that when only a subdirectory is analysed, the trait from `src/Shared/` is still autoloadable but PHPStan may not resolve/propagate property definitions from the consuming class to the trait context the same way as when the entire tree is analysed, hence the reported error.

Returned error
```
  Line   Interface/Http/SimpleController.php                                                          
 ------ --------------------------------------------------------------------------------------------- 
  14     Property App\Module\Interface\Http\SimpleController::$contentA is never read, only written.  
         🪪  property.onlyWritten                                                                      
         💡  See: https://phpstan.org/developing-extensions/always-read-written-properties             
         at Interface/Http/SimpleController.php:14  
```

### How to run

You can run the demo in three ways: via Makefile (Docker), via Composer locally, or by calling PHPStan directly.

#### 1) Makefile (Docker)
Prerequisites: Docker.

```
make run
```

What it does:
- Builds a small image defined in `Dockerfile` (PHP 8.4 CLI with Composer).
- Runs `composer static`, which sequentially executes:
  - `composer static-ok` → `vendor/bin/phpstan analyse -c phpstan.ok.neon`
  - `composer static-nok` → `vendor/bin/phpstan analyse -c phpstan.nok.neon`

#### 2) Composer (local, without Docker)
Prerequisites: PHP 8.4+ and Composer.

```
composer install
composer static
```

Or run the two steps separately:
```
composer static-ok
composer static-nok
```

### Project layout
- Source code: `src/`
  - `src/Module/Interface/Http/SimpleController.php`
  - `src/Shared/Interface/Controller/ControllerTrait.php`
- PHPStan configs:
  - `phpstan.ok.neon` (paths: `src/`)
  - `phpstan.nok.neon` (paths: `src/Module`)
