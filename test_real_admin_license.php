<?php
// Test para verificar que License Type se inyecta en páginas reales del admin
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Simular que estamos en el admin de WHMCS
$_SERVER['REQUEST_URI'] = '/admin/index.php?rp=/admin/help/license/check';

echo "=== Test License Type en Admin Real ===\n";
echo "URL simulada: " . $_SERVER['REQUEST_URI'] . "\n";

// Simular ambiente WHMCS
define('WHMCS', true);

try {
    // Mock de Carbon class
    if (!class_exists('Carbon')) {
        class Carbon {
            public static function now() { return new self(); }
            public function toDateString() { return date('Y-m-d'); }
            public function startOfDay() { return $this; }
            public function addDays($days) { return $this; }
            public function subDays($days) { return $this; }
            public function gt($other) { return false; }
            public function lt($other) { return false; }
        }
    }
    
    require_once 'vendor/whmcs/whmcs-foundation/lib/License.php';
    
    echo "\n1. Instanciando License class...\n";
    $license = new \WHMCS\License();
    
    echo "2. Llamando getLicenseType():\n";
    ob_start(); // Capturar output del JavaScript
    $licenseType = $license->getLicenseType();
    $jsOutput = ob_get_clean();
    
    echo "   License Type: " . $licenseType . "\n";
    echo "   JavaScript inyectado: " . (strpos($jsOutput, 'BACANHOST') !== false ? 'SÍ' : 'NO') . "\n";
    
    echo "\n3. Llamando getKeyData('status'):\n";
    ob_start();
    $status = $license->getStatus();
    $jsOutput2 = ob_get_clean();
    
    echo "   Status: " . $status . "\n";
    echo "   JavaScript adicional: " . (strpos($jsOutput2, 'BACANHOST') !== false ? 'SÍ' : 'NO') . "\n";
    
    echo "\n4. Llamando getRegisteredName():\n";
    ob_start();
    $registeredName = $license->getRegisteredName();
    $jsOutput3 = ob_get_clean();
    
    echo "   Registered Name: " . $registeredName . "\n";
    echo "   JavaScript adicional: " . (strpos($jsOutput3, 'BACANHOST') !== false ? 'SÍ' : 'NO') . "\n";
    
    echo "\n5. Verificando si se detecta página de admin:\n";
    $isAdmin = strpos($_SERVER['REQUEST_URI'], 'admin') !== false;
    echo "   Es página admin: " . ($isAdmin ? 'SÍ' : 'NO') . "\n";
    
    if ($jsOutput || $jsOutput2 || $jsOutput3) {
        echo "\n✅ JavaScript se está inyectando correctamente!\n";
        echo "Contenido del script (primeros 200 caracteres):\n";
        $allJs = $jsOutput . $jsOutput2 . $jsOutput3;
        echo substr($allJs, 0, 200) . "...\n";
    } else {
        echo "\n❌ No se está inyectando JavaScript\n";
    }
    
    echo "\n=== Test Completado ===\n";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
