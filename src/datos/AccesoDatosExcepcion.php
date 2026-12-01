<?php

// Error técnico de acceso a datos (conexión, consulta, archivo de configuración).
// Los detalles se registran en el log; al usuario solo se le muestra un aviso general.
class AccesoDatosExcepcion extends RuntimeException
{
}
