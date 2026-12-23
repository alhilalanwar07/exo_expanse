<?php

use App\Mcp\Servers\ExoInviteServer;
use Laravel\Mcp\Facades\Mcp;

// Loaded by laravel/mcp. Public and read-only: see ExoInviteServer.
Mcp::web('/mcp', ExoInviteServer::class)
    ->middleware('throttle:120,1')
    ->name('mcp');
