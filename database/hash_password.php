<?php

require __DIR__ . '/../configs/env.php';
require __DIR__ . '/../models/BaseModel.php';
require __DIR__ . '/../models/User.php';

if (empty($argv[1])) {
    fwrite(STDERR, "Cách dùng: php database/hash_password.php \"mat-khau\"\n");
    exit(1);
}
echo User::hashPassword($argv[1]) . PHP_EOL;
