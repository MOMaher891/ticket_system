<?php
// Redirect Laragon virtual host (laravel-ticket.test or localhost/laravel-ticket) to active server
header("Location: http://127.0.0.1:8000/tickets");
exit;
