//const tablaVentas = document.getElementById('tabla-ventas').content;
const productos = document.getElementById('lista_productos').content;
const montoTotal = document.getElementById('suma_total').content;
let cards = document.getElementById('addBtn');
let carrito = {};

document.addEventListener('DOMContentLoaded', e =>{
    if(localStorage.getItem('carrito')){
        carrito = JSON.parse(localStorage.getItem('carrito'));
    }
});
cards.addEventListener('click',e=>{ addCarrito(e) });

const addCarrito= e =>{
    if(e.target.classList.contains('addBtn')){//btn-dark => card button for buying
        const productoCard = e.target.closest('#lista_productos');
        setCarrito(productoCard);//Datos conteniddos en la Card HTML
    }
    e.stopPropagation();
};
const setCarrito = productoCard =>{
    const producto = {
        idProducto : productoCard.querySelector(button).dataset.id,
        title : productoCard.querySelector('#nombreProducto').textContent,
        precio : productoCard.querySelector('#precioUnitario').textContent,
        cantidad:productoCard.querySelector('#catidadProducto input').value,
        subtotal:productoCard.querySelector('#subtotalProducto div').value
    };
    carrito[producto.idProducto] = {...producto};
};


paypal.Buttons({

    createOrder: function(data, actions){
      const productosPaypal = Object.values(carrito).forEach(producto =>({
          name: producto.title,
          unit_amount: {
              currency_code: 'MXN',
              value: parseFloat(producto.precio)
          },
          quantity: producto.cantidad
      }));
      const totalPaypal = {
          currency_code: 'MXN',
          value: Object.values(carrito).reduce((total, producto) => total + (parseFloat(producto.precio) * producto.cantidad), 0)
      };
      const orderData = {
          intent: 'CAPTURE',
          purchase_units: [{
              description: 'Comercializadora Tocha',
              amount: totalPaypal,
              items: productosPaypal
          }]
      };
      //console.log("CarritoCompraPaypal->",orderData.purchase_units);
      return actions.order.create({
        purchase_units: orderData.purchase_units
      });
    },
    onApprove: function(data, actions){
        let url = '../servicios/captura.php';
        return actions.order.capture().then(function(details){
        //alert('Pago realizado con éxito');// Confirmación del pago
  
        const ventaData = {
          emailCliente: details.payer.email_address,
          nombreCliente: details.payer.name.given_name + ' ' + details.payer.name.surname,
          items: details.purchase_units[0].items,
          total: details.purchase_units[0].amount.value
        };
  
          // Enviar datos al servidor
        fetch(url, {
              method: 'POST',
              headers: {
                  'Content-Type': 'application/json'
              },
              body: JSON.stringify(ventaData)
          })
          .then(response => response.json());
          /*.then(data => {
              if(data.success) {
                  console.log('Notificación enviada');
              }else{
                  console.error('Error al enviar notificación:', data.error);
              }
          });*/
          carrito = {};// Limpiar el carrito y redirigir a una página de confirmación
          //pintarCarrito();
          window.location.href = 'pago-exitoso.html';
      });
    },
    onCancel: function(data){
          alert("Pago Cancelado");
          window.location.href = 'index.php';
    }
  }).render('#paypal-button-container');