<?php

foreach (glob(app_path('Modules/*/routes.php')) as $rutas) {
    require $rutas;
}
