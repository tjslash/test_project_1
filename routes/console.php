<?php

use App\Jobs\CleanOldUsers;

Schedule::job(new CleanOldUsers(60))->everyFiveMinutes();
