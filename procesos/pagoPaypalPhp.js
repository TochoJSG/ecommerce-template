function pagoPaypal(monto){
paypal.Buttons({
            style:{
                color:'blue',
                shape:'pill',
                label:'pay'
            },
            createOrder: function(data,actions){
                return actions.order.create({
                    purchase_units:[{
                        amount:{
                            value: monto //< ?p hp echo $total;?>
                        }
                    }]
                });
            },
            onApprove:function(data,actions){
                let URL = 'servicios/captura.php';

                actions.order.capture().then(function(detalles){
                    
                    return fetch(URL,{
                        method:'POST',
                        body:JSON.stringify({detalles:detalles}),
                        headers: {
                            'Content-Type': 'application/json' 
                        },
                        credentials: 'include'
                    }).then(function(response){
                        window.location.href="pago-exitoso.html";
                    })
                });
            },
            onCancel:function(data){
                alert('Pago Cancelado');
                console.log(data);
            }
        }).render('#paypal-button-container');
    }