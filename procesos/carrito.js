function actualizaItems(id,cantidad){
    let url = 'procesos/actualizaCarrito.php';
    let formData = new FormData();
    formData.append('action','agregar');
    formData.append('id',id);
    formData.append('cantidad',cantidad);
    fetch(url,{
        method:'POST',
        body:formData,
        mode:'cors'
    })
    .then(response=>response.json())
    .then(data=>{
        if(data.ok){
            let subtotal = document.getElementById('subtotal_'+id);
            subtotal.innerHTML = data.sub;

            let total = 0.0;
            let lista = document.getElementsByName('subtotal[]');
            
            for(let i=0;i<lista.length;i++){
                total += parseFloat(lista[i].innerHTML.replace(/[$,]/g, ''));
            }
            total = new Intl.NumberFormat('en-US',{
                minimumFractionDigits:2
            }).format(total);
            document.getElementById('total').innerHTML = '<?php echo MONEDA;?>'+total;
        }
    });
}

function eliminarItem(id){
    let url = 'procesos/actualizaCarrito.php';
    let formData = new FormData();
    formData.append('action','eliminar');
    formData.append('id',id);
    fetch(url,{
        method:'POST',
        body:formData,
        mode:'cors'
    })
    .then(response=>response.json())
    .then(data=>{
        if(data.ok){
            location.reload();
        }
    });
}