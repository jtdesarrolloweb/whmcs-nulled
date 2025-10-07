<?php
// Test completo de validación local con License Type
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "=== Test Validación Local con License Type ===\n";

// Simular ambiente WHMCS
define('WHMCS', true);
$_SERVER['REQUEST_URI'] = '/admin/systemlicense.php';

try {
    // Mock de Carbon class para evitar errores
    if (!class_exists('Carbon')) {
        class Carbon {
            public static function now() {
                return new self();
            }
            public function toDateString() {
                return date('Y-m-d');
            }
            public function startOfDay() {
                return $this;
            }
            public function addDays($days) {
                return $this;
            }
            public function subDays($days) {
                return $this;
            }
            public function gt($other) {
                return false;
            }
            public function lt($other) {
                return false;
            }
        }
    }
    
    // Incluir License class
    require_once 'vendor/whmcs/whmcs-foundation/lib/License.php';
    
    $license = new \WHMCS\License();
    
    echo "1. Probando getLicenseType() directo:\n";
    echo "   License Type: " . $license->getLicenseType() . "\n\n";
    
    echo "2. Probando getKeyData('licensetype'):\n";
    echo "   License Type: " . $license->getKeyData('licensetype') . "\n\n";
    
    echo "3. Simulando datos de licencia locales:\n";
    $reflection = new ReflectionClass($license);
    $keydata = $reflection->getProperty('keydata');
    $keydata->setAccessible(true);
    
    // Datos simulados sin licensetype inicialmente
    $testData = array(
        'status' => 'Active',
        'registeredname' => 'BACAN HOST',
        'key' => 'TEST123'
    );
    
    echo "   Datos iniciales (sin licensetype): " . json_encode($testData) . "\n";
    
    // Usar setKeyData que debería agregar licensetype automáticamente
    $setKeyDataMethod = $reflection->getMethod('setKeyData');
    $setKeyDataMethod->setAccessible(true);
    $setKeyDataMethod->invoke($license, $testData);
    
    echo "   Después de setKeyData:\n";
    echo "   License Type: " . $license->getLicenseType() . "\n";
    echo "   getKeyData('licensetype'): " . $license->getKeyData('licensetype') . "\n";
    
    echo "\n=== Test Completado Exitosamente ===\n";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    echo "Stack trace: " . $e->getTraceAsString() . "\n";
}
