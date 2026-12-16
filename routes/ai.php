<?php

use App\Mcp\Servers\DarsQilServer;
use Laravel\Mcp\Facades\Mcp;

/*
| Claude (va boshqa MCP mijozlari) uchun DarsQil serveri.
| claude.ai → Settings → Connectors → "Add custom connector" → https://<domen>/mcp
| Kirish OAuth (Laravel Passport) orqali: foydalanuvchi DarsQil hisobi bilan ruxsat beradi.
*/
Mcp::oauthRoutes();

Mcp::web('/mcp', DarsQilServer::class)
    ->middleware(['auth:api', 'claude.connector', 'throttle:60,1']);
