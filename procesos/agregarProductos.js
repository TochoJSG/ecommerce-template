function addProduct(id,token){
    let url = 'servicios/carrito.php';
    let formData = new FormData();
    formData.append('id',id);
    formData.append('token',token);
    fetch(url,{
        method:'POST',
        body:formData,
        mode:'cors'
    }).then(response=>response.json())
    .then(data=>{
        if(data.ok){
            let numItems = document.querySelector('#items');
            numItems.innerHTML = data.numero;
        }
    });
}