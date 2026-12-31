<?php

// Set TRUSTED_PROXIES=* only behind a hosting proxy that terminates HTTPS, such as Render.
return ['proxies' => env('TRUSTED_PROXIES')];
