// BACANHOST - License Type Display Injection
document.addEventListener('DOMContentLoaded', function() {
    console.log('🏆 BACANHOST License Type - Iniciando...');
    
    function addLicenseTypeRow() {
        var tables = document.querySelectorAll('table');
        var added = false;
        
        tables.forEach(function(table) {
            if (added) return;
            var rows = table.querySelectorAll('tr');
            
            for (var i = 0; i < rows.length; i++) {
                var cells = rows[i].querySelectorAll('td');
                if (cells.length >= 2 && cells[0].textContent.trim() === 'License Key') {
                    var newRow = table.insertRow(i + 1);
                    var cell1 = newRow.insertCell(0);
                    var cell2 = newRow.insertCell(1);
                    
                    cell1.innerHTML = '<strong>License Type</strong>';
                    cell1.style.cssText = 'background-color: #f8f9fa; font-weight: bold; padding: 8px;';
                    
                    cell2.innerHTML = 'Business';
                    cell2.style.cssText = 'color: #007bff; font-weight: bold; padding: 8px;';
                    
                    added = true;
                    console.log('✅ License Type agregado!');
                    return;
                }
            }
        });
    }
    
    setTimeout(addLicenseTypeRow, 500);
    setTimeout(addLicenseTypeRow, 1500);
});
