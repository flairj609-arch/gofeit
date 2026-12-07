<?php
// nginx canonicalizes /careers to /careers/ (directory index).
// careers.php lives at the docroot and uses root-relative includes,
// so switch cwd back to the docroot before loading it.
chdir(dirname(__DIR__));
require 'careers.php';
