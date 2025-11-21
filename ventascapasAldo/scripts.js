
document.querySelectorAll('.btn-del').forEach(btn => {
    btn.addEventListener('click', function(e){
        if(!confirm('¿Está seguro de borrar esta familia?')){
            e.preventDefault();
        }
    });
});
