<?php

class HelpDeskConfig {
    const MAX_TICKETS = 100;
    const APPLICATION_NAME = "Helpdesk";
    const DEFAULT_PRIORITY = "normale";
}

echo HelpdeskConfig::APPLICATION_NAME . "\n";
echo HelpdeskConfig::MAX_TICKETS . "\n";
echo HelpdeskConfig::DEFAULT_PRIORITY . "\n";