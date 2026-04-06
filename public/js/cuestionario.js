
    document.addEventListener('DOMContentLoaded', function() {
        
     
        const todosLosRadios = document.querySelectorAll('input[type="radio"]');
        todosLosRadios.forEach(radio => {
            radio.required = true;
        });

      
        function validarCamposDeTexto() {
      
            const tarjetas = document.querySelectorAll('.card-body');
            
            tarjetas.forEach(tarjeta => {
              
                const inputTexto = tarjeta.querySelector('input[type="text"]');
                const radioSi = tarjeta.querySelector('input[type="radio"][value="si"]');
                const radioNo = tarjeta.querySelector('input[type="radio"][value="no"]');

  
                if (inputTexto && radioSi && radioNo) {
                    if (radioSi.checked) {
                     
                        inputTexto.required = true;
                    } else {
                      
                        inputTexto.required = false;
                        
                       
                        if (radioNo.checked) {
                            inputTexto.value = ''; 
                        }
                    }
                }
            });
        }

        document.addEventListener('change', function(e) {
            if (e.target.type === 'radio') {
                validarCamposDeTexto();
            }
        });

       
        validarCamposDeTexto();

    });
