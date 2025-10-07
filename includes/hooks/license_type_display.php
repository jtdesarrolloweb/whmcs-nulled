<?php
/**
 * Hook para mostrar el tipo de licencia en WHMCS
 * Creado por: BACANHOST - 6 de octubre de 2025
 */

if (!defined("WHMCS")) {
    die("This file cannot be accessed directly");
}

// Hook para la página de licencia del sistema
add_hook('AdminAreaPage', 1, function($vars) {
    if ($vars['filename'] == 'systemlicense') {
        try {
            // Obtener la instancia de la licencia
            $license = \DI::make('license');
            $licenseType = $license->getLicenseType();
            
            // Si no hay tipo de licencia, usar valor por defecto
            if (empty($licenseType)) {
                $licenseType = 'Business';
            }
            
            $script = '
            <script src="admin/license_type_injection.js"></script>
            <script>
            console.log("🏆 BACANHOST License Type Hook - Activo");
            
            document.addEventListener("DOMContentLoaded", function() {
                function addLicenseType() {
                    var tables = document.querySelectorAll("table");
                    var success = false;
                    
                    tables.forEach(function(table) {
                        if (success) return;
                        var rows = table.querySelectorAll("tr");
                        
                        for (var i = 0; i < rows.length; i++) {
                            var cells = rows[i].querySelectorAll("td");
                            if (cells.length >= 2 && cells[0].textContent.trim() === "License Key") {
                                var newRow = table.insertRow(i + 1);
                                var cell1 = newRow.insertCell(0);
                                var cell2 = newRow.insertCell(1);
                                
                                cell1.innerHTML = "<strong>License Type</strong>";
                                cell1.style.cssText = "background-color: #f8f9fa; font-weight: bold; padding: 8px; border: 1px solid #dee2e6;";
                                
                                cell2.innerHTML = "' . htmlspecialchars($licenseType) . '";
                                cell2.style.cssText = "background-color: #fff; padding: 8px; border: 1px solid #dee2e6; color: #007bff; font-weight: bold;";
                                
                                success = true;
                                console.log("✅ License Type: ' . htmlspecialchars($licenseType) . ' - Agregado!");
                                break;
                            }
                        }
                    });
                }
                
                setTimeout(addLicenseType, 200);
                setTimeout(addLicenseType, 800);
                setTimeout(addLicenseType, 1500);
            });
            </script>';
            
            return array('footeroutput' => $script);
            
        } catch (Exception $e) {
            // Log para debugging
            error_log("BACANHOST License Hook Error: " . $e->getMessage());
            return array();
        }
    }
    
    return array();
});
