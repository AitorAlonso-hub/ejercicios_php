function marcarError(identificador) {
    document.getElementById(identificador+'Help').style.visibility="visible";
    document.getElementById(identificador).style.borderColor="red";
}

// function inversa
function limpiarError(identificador){
    document.getElementById(identificador+'Help').style.visibility="hidden";
    document.getElementById(identificador).style.borderColor="#F7F7F7"; //es un color blanco o buscar al color original que se quiere llegar
}

function validarFormularioNotas() {
    var usuario = document.getElementById('usuario').value;
    var contrasenya = document.getElementById('contrasenya').value;

    var correcto = true; //variable bandera, asumimos inicialmente que el formulario se enviará sin problemas 

    if (usuario.trim() == "") { //usamos .trim() para eliminar los espacios al prinsipio y al final evitando que se cuele
        marcarError('usuario');
        correcto = false;
    }

    if (contrasenya.trim() == "") { //usamos .trim() para eliminar los espacios al prinsipio y al final evitando que se cuele
        marcarError('contrasenya');
        correcto = false;
    }
    return correcto;
}

document.addEventListener("DOMContentLoaded", function() {
    document.getElementById('formulario').addEventListener("submit", function(event) {
        if(!validarFormularioNotas()) {
            event.preventDefault(); //evita que se envíe el formulario si la validación es errónea
        }
    });
});

document.getElementById('usuario').addEventListener("change", function(){
    limpiarError('usuario'); //el evento change, cuando el usuario modifica el campo y sale de él, limpiamos el aviso de error
});
document.getElementById('contrasenya').addEventListener("change", function(){
    limpiarError('contrasenya'); //el evento change, cuando el contrasenya modifica el campo y sale de él, limpiamos el aviso de error
});