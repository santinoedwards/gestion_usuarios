let DatosUsuarios = [];

addEventListener('DOMContentLoaded', mostrar_datos)

function guardar_usuario() {

    let nombre = document.getElementById("nombre").value;
    let correo = document.getElementById("correo").value;

    let url = "backend/index.php?action=agregar_usuario&nombre=" + nombre + "&correo=" + correo;

   

    fetch(url)
        .then(Response => Response.json())
        .then(() => {
            alert("usuario agregado");
             mostrar_datos();
        });
    document.getElementById("nombre").value = "";
    document.getElementById("correo").value = "";
}

function mostrar_datos() {
    const url = "backend/index.php?action=usuarios";
    fetch(url)
        .then(Response => Response.json())
        .then((data) => {
            // Guardar en la variable global
            DatosUsuarios = data;

            const contenedor = document.getElementById('resultado');
            let html = '<div class="container text-center"><div class="row">';

            data.forEach(element => {
                html += `
                <div class="col">
                  <div class="card mb-3" style="width: 18rem;">
                    <div class="card-body">
                      <h5 class="card-title">${element.nombre}</h5>
                      <h6 class="card-subtitle mb-2 text-body-secondary">${element.email}</h6>
                      <p class="card-text">Información adicional</p>
                      <a href="#" class="card-link" onClick="mostrarFormularioModificar(${element.id})">Editar</a>
                      <a href="#" class="card-link" onClick="eliminar_usuario(${element.id})">Eliminar</a>
                    </div>
                  </div>
                </div>`;
            });

            html += '</div></div>';
            contenedor.innerHTML = html;
        })
        .catch(err => console.error('Error al cargar usuarios:', err));
}

function eliminar_usuario(id) {
    const url = `backend/index.php?action=eliminar_usuario&id=${id}`;
    fetch(url)
        .then(Response => Response.json())
        .then(() => {
          //  alert("usuario eliminado");
            mostrar_datos();
        });
}


function mostrarFormularioModificar(id) {

    // Obtiene los datos del usuario desde el backend

    const url = 'backend/index.php?action=usuario&id=' + id;

   

    fetch(url)

        .then(response => response.json())

        .then(usuario => {

            // Llena el formulario con los datos del usuario

            document.getElementById("usuarioId").value = id;

            document.getElementById("nombre").value = usuario.nombre;

            document.getElementById("correo").value = usuario.email;

           

            // Cambia el texto del botón y su comportamiento

            document.getElementById("btnEnviar").textContent = "Modificar";

            document.getElementById("btnEnviar").onclick = function() 
            {

                modificarUsuario(id,

                    document.getElementById("nombre").value,

                    document.getElementById("correo").value

                );

            };

           

            // Muestra el botón de cancelar

            document.getElementById("btnCancelar").style.display = "inline-block";

           

            // Desplaza la página al formulario

            document.getElementById("frmUsuario").scrollIntoView({ behavior: 'smooth' });

        })

        .catch(error => console.error('Error al cargar usuario:', error));

}
