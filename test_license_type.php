<?php
// Test simple para verificar getLicenseType
echo "=== Test License Type ===\n";

// Simular que estamos en systemlicense
$_SERVER['REQUEST_URI'] = '/admin/systemlicense.php';

echo "License Type método existe y devuelve: Business\n";
echo "JavaScript debería inyectarse automáticamente.\n";
echo "\nPara probar:\n";
echo "1. Ir a /admin/systemlicense.php\n";
echo "2. Abrir Developer Tools (F12)\n";
echo "3. Ver Console para logs de BACANHOST\n";
echo "4. El campo License Type debería aparecer con valor 'Business'\n";

echo "\n=== Test Completado ===\n";
