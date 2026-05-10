<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('trace-replay:prune --days=30')->daily();
