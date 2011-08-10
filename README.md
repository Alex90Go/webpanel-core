webpanel-core
=============

PHP admin-panel framework, 2011-2016. Legacy, kept for the
old installations that still run on PHP 5.3.

Structure
---------
    index.php             front controller
    lib/Autoload.php      spl autoloader
    lib/Auth.php          session auth (salted md5, legacy)
    lib/Database.php      PDO wrapper
    lib/Panel.php         module dispatcher + layout
    config/config.php     your settings (git-ignored)

Quick start
-----------
    1. cp config/config.example.php config/config.php
    2. fill db.* and secret
    3. point your vhost at index.php

Modules live under modules/<name>/index.php and are reached
via `?module=<name>`.

Status: legacy. New work moved to api-rest (2013) and later
to Go.
