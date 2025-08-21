<?php

$titulo = "Registro";
include("header.php");

$activeTab = 'registro';
include("menu.php"); 

?>

<style>
.invalid-input {
    border: 2px solid red;
}
</style>

	<section id="page-title">
		<div class="container clearfix titulo">
			<h1><?php echo $titulo; ?></h1>
		</div>
	</section><!-- #page-title end -->
<div class="container mb-10">
<main id="main">

<form action="insertar_asociados.php" method="POST" id="asociados" enctype="multipart/form-data">
    <input type="hidden" class="form-control" id="id" name="id" value="0">
<div class="container">

    <!-- Sección Datos Personales -->
    <div class="form-section">
        <h3 class="gris">Datos Personales</h3>
        
        <div class="row mt-3 mb-3">
            <div class="col-md-3 mb-3">
                <div class="form-group">
                    <input type="file" id="foto_archivo" name="foto_archivo" style="display:none;" onchange="mostrarFoto(event)" accept="image/jpeg, image/png">
                    <a href="#" onclick="subirfoto()" class="btn btn-primary" style="width:100%" id="subirfoto">Subir Foto</a>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div id="foto" class="form-group">
                    <img id="img_foto" src="img/blank-profile-picture.svg" style="height: 200px;"> 
                </div>
            </div>
            <div class="col-md-6 mb-3">
            </div>
            <div class="col-md-6 mb-3">
                <div class="form-group">
                    <label for="nombre">Nombre:</label>
                    <input type="text" class="form-control" id="nombre" name="nombre" required>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="form-group">
                    <label for="apellidos">Apellidos:</label>
                    <input type="text" class="form-control" id="apellidos" name="apellidos" required>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="form-group">
                    <label for="fechaNacimiento">Fecha de nacimiento:</label>
                    <input type="date" class="form-control" id="fechaNacimiento" name="fechaNacimiento" required>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="form-group">
                    <label for="correo">Correo electrónico:</label>
                    <input type="email" class="form-control" id="correo" name="correo" required>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="form-group">
                    <label for="genero">Género:</label>
                    <select class="form-control" id="genero" name="genero" required>
                        <option>Masculino</option>
                        <option>Femenino</option>
                        <option>Otro</option>
                    </select>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="form-group">
                    <label for="telefono_fijo">Teléfono fijo:</label>
                    <input type="tel" class="form-control" id="telefonoFijo" name="telefonoFijo" required>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="form-group">
                    <label for="telefono_celular">Teléfono celular:</label>
                    <input type="tel" class="form-control" id="telefonoCelular" name="telefonoCelular" required>
                </div>
            </div>
            <div class="col-md-12 mb-3">
                <div class="form-group">
                    <label for="direccion">Dirección:</label>
                    <input type="text" class="form-control" id="direccion" name="direccion" required>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="form-group">
                    <label for="direccion_linea1">Dirección línea 1:</label>
                    <input type="text" class="form-control" id="direccionLinea1" name="direccionLinea1" required>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="form-group">
                    <label for="ciudad">Ciudad:</label>
                    <input type="text" class="form-control" id="ciudad" name="ciudad" required>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="form-group">
                    <label for="estado">Estado/Provincia/Región:</label>
                    <input type="text" class="form-control" id="estado" name="estado" required>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="form-group">
                    <label for="codigoPostal">Código postal:</label>
                    <input type="text" class="form-control" id="codigoPostal" name="codigoPostal" required>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="form-group">
                    <label for="pais">País:</label>
                    <select id="pais" name="pais" class="form-control" required>
                        <?php include("paises.php"); ?>
                    </select> 
                </div>
            </div>
        </div>
    </div>

    <!-- Sección Educación -->
    <div class="form-section">
        <h3 class="gris">Educación</h3>
        <div class="row mt-3 mb-3">
            <div class="col-md-4 mb-3">
                <div class="form-group">
                    <label for="titulo1">Título:</label>
                    <input type="text" class="form-control" id="titulo1" name="titulo1" >
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="form-group">
                    <label for="institucion1">Institución emisora:</label>
                    <input type="text" class="form-control" id="institucion1" name="institucion1" >
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="form-group">
                    <label for="fechaEmision1">Fecha de emisión:</label>
                    <input type="date" class="form-control" id="fechaEmision1" name="fechaEmision1" >
                </div>
            </div>

            <div class="col-md-4 mb-3">
                <div class="form-group">
                    <label for="titulo2">Título:</label>
                    <input type="text" class="form-control" id="titulo2" name="titulo2">
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="form-group">
                    <label for="institucion2">Institución emisora:</label>
                    <input type="text" class="form-control" id="institucion2" name="institucion2">
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="form-group">
                    <label for="fechaEmision2">Fecha de emisión:</label>
                    <input type="date" class="form-control" id="fechaEmision2" name="fechaEmision2">
                </div>
            </div>

            <div class="col-md-4 mb-3">
                <div class="form-group">
                    <label for="titulo3">Título:</label>
                    <input type="text" class="form-control" id="titulo3" name="titulo3">
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="form-group">
                    <label for="institucion3">Institución emisora:</label>
                    <input type="text" class="form-control" id="institucion3" name="institucion3">
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="form-group">
                    <label for="fechaEmision3">Fecha de emisión:</label>
                    <input type="date" class="form-control" id="fechaEmision3" name="fechaEmision3">
                </div>
            </div>

            <div class="col-md-6 mb-3">
                <div class="form-group">
                    <label for="gradoMaximo">Grado máximo de estudios:</label>
                    <select class="form-control" id="gradoMaximo" name="gradoMaximo" required>
                        <option value="" class="placeholder" disabled="" selected="selected">Elige opción</option>
                        <option value="1">Pasante</option> 
                        <option value="2">Licenciatura</option>
                        <option value="3">Maestría</option>
                        <option value="4">Doctorado</option>                        
                    </select>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="form-group">
                    <label for="nombreGrado">Nombre de tu máximo grado de estudio:</label>
                    <input type="text" class="form-control" id="nombreGrado" name="nombreGrado" required>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="form-group">
                    <label for="cedulaProfesional">¿Cuentas con cédula profesional de tu máximo grado?:</label>
                    <select class="form-control" id="cedulaProfesional" name="cedulaProfesional" required>
                        <option value="1">SI</option>
                        <option value="0">NO</option>
                    </select>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="form-group">
                    <label for="gradoRelTecnologias">¿Esta grado se relaciona con tecnologías?:</label>
                    <select class="form-control" id="gradoTecnologias" name="gradoRelTecnologias" required>
                        <option value="1">SI</option>
                        <option value="0">NO</option>
                    </select>
                </div>
            </div>
        </div>
    </div>

    <!-- Sección Datos Laborales -->
    <div class="form-section">
        <h3 class="gris">Datos Laborales</h3>
        <div class="row mt-3 mb-3">
            <div class="col-md-6 mb-3">
                <div class="form-group">
                    <label for="empresa">Empresa donde labores:</label>
                    <input type="text" class="form-control" id="empresa" name="empresa" required>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="form-group">
                    <label for="puesto">Puesto:</label>
                    <input type="text" class="form-control" id="puesto" name="puesto" required>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="form-group">
                    <label for="correoLaboral">Correo electrónico:</label>
                    <input type="email" class="form-control" id="correoLaboral" name="correoLaboral" required>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="form-group">
                    <label for="telefonoLaboral">Teléfono:</label>
                    <input type="tel" class="form-control" id="telefonoLaboral" name="telefonoLaboral" required>
                </div>
            </div>
            <div class="col-md-12 mb-3">
                <div class="form-group">
                    <label for="funciones">Funciones:</label>
                    <textarea class="form-control" id="funciones" name="funciones" rows="4" placeholder="Describe las funciones que desempeñas en tú trabajo" required></textarea>
                    <small class="form-text text-muted">0 de 900 caracteres máximos</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Sección Declaraciones -->
    <div class="form-section">
        <div class="row mt-3 mb-3">
            <div class="col-md-6 mb-3">
                <div class="form-group">
                    <label><strong>¿Alguna vez ha sido condenado por algún delito grave o un delito menor?</strong></label>
                    <p>(Puede ser fraude, soborno, corrupción, robo, malversación, captación sexual, o cualquier delito que pone en tela de juicio la integridad o juicio, etc.)</p>
                    <select class="form-control" id="condenadoDelito" name="condenadoDelito" required>
                        <option value="" selected disabled>Elija una opción</option>
                        <option value="1">SI</option>
                        <option value="0">NO</option>
                    </select>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="form-group">
                    <label><strong>Certífico que la información proporcionada es verídica y correcta hasta mi más leal saber y entender.</strong></label>
                    <p>Acepto que se incluyan mis datos personales en de 'Colegio de ingenieros en Sistemas Computacionales para la Seguridad de Información, Control Interno y Gobernanza, A.C' Me obligo a apegarme y cumplir cabalmente con los Estatutos y el Código de Ética del Colegio.</p>
                    <select class="form-control" id="certificaInfo" name="certificaInfo" required>
						<option value="" selected disabled>Elija una opción</option>
                        <option value="1">SI</option>
                        <option value="0">NO</option>
                    </select>
                </div>
            </div>
        </div>
    </div>

    <!-- Botón de envío -->
    <div class="text-center mt-3 mb-5">
        <button id="submit" type="submit" onclick="validateForm(event)" class="btn btn-primary" style="width: 200px;">Guardar</button>
        <center>
            <a href="#" id="actualizar" onclick="actualizar()" class="btn btn-primary" style="width: 200px; display:none;">Actualizar</a>
        </center>
        <br><br><br><br><br>
    </div>
</div>
</form>

</main>


<!-- Modal de Bootstrap -->
<div class="modal fade" id="alerta_modal" tabindex="-1" aria-labelledby="alertaModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 id="alertaModalLabel">Nota</h5>
                <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="alertaMensaje">
                <!-- El mensaje se mostrará aquí -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" data-dismiss="modal">Aceptar</button>
            </div>
        </div>
    </div>
</div>

</div>


<!-- Scripts de Bootstrap y Popper.js -->
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.min.js"></script>

<!-- Script personalizado para la función "alerta" -->
<script>
    function alerta(mensaje) {
        // Establecer el mensaje en el cuerpo del modal
        var alertaMensaje = document.getElementById('alertaMensaje');
        alertaMensaje.innerHTML  = mensaje;

        // Crear una instancia del modal de Bootstrap
        var alertaModal = new bootstrap.Modal(document.getElementById('alerta_modal'));

        // Mostrar el modal
        alertaModal.show();
    }
</script>



<script>

function subirfoto() {
    document.getElementById('foto_archivo').click();
}

function mostrarFoto(event) {
    const archivo = event.target.files[0];
    if (archivo) {
        const lector = new FileReader();
        lector.onload = function(e) {
            const img = document.createElement('img');
            img.src = e.target.result;
            img.style.maxWidth = '150px';
            img.style.height = 'auto';
            const fotoDiv = document.getElementById('foto');
            fotoDiv.innerHTML = '';
            fotoDiv.appendChild(img);
        };
        lector.readAsDataURL(archivo);
    }
}

document.addEventListener('DOMContentLoaded', function() {
    function getQueryParam(param) {
        const urlParams = new URLSearchParams(window.location.search);
        return urlParams.get(param);
    }

    function set_asociado() {
        const id = getQueryParam('id');
        if (id) {
            document.getElementById('submit').style.display = 'none';
            document.getElementById('actualizar').style.display = 'block';

            fetch('get_asociados.php?id=' + id)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Seleccionar el elemento img
                        const imgElement = document.getElementById('img_foto');
                        // Imagen principal y de respaldo
                        const uniqueID = crypto.randomUUID();
                        imgElement.src = data.asociado['foto_id']+"?uuid="+uniqueID;      

                        for (const key in data.asociado) {
                            const element = document.getElementById(key);
                            if (element) {
                                if (element.type === 'checkbox') {
                                    element.checked = data.asociado[key] == 1;
                                } else {
                                    element.value = data.asociado[key];
                                }
                            }
                        }
                    } else {
                        console.error('No se encontró el asociado.');
                    }
                })
                .catch(error => console.error('Error:', error));
        } 
    }

    set_asociado();
});



function validateForm(event) {
   
    const form = document.getElementById('asociados');
    const formData = new FormData(form);

    valid = validar_campos_vacios();
    correos_validos = correo_valido();
    //correos_validos = false;  
    console.log("valid_campos_vacios "+valid);
    console.log("correos_validos "+correos_validos);
    var error = 0;  var msg="";
    if(!valid){ error++;  msg += "Debe incluir todos los datos obligatorios <br>"; }
    if(!correos_validos){ error++;  msg += "Se deben incluir emails validos <br>"; }
    if (error > 0) {
        alerta(msg);
        event.preventDefault();
        return false;
    }

    return true;
    
}

function correo_valido() {
    //console.log("correo_valido");
    const form = document.getElementById('asociados');
    const emailField = form.correo;
    const emailField2 = form.correoLaboral;
    
    // Regex para validar el correo electrónico con extensión de dominio
    const emailPattern = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;

    var error = 0;
    // Verificar que el correo PERSONAL cumpla con el regex
    if (!emailPattern.test(emailField.value) || emailField.value=="" ) {
        emailField.classList.add('invalid-input');
        console.log("correo personal");
        error++;
    } else {
        emailField.classList.remove('invalid-input');
    }
    

    // Verificar que el correo LABORAL cumpla con el regex
    if (!emailPattern.test(emailField2.value) || emailField2.value=="" ) {
        emailField2.classList.add('invalid-input');
        console.log("correo laboral");
        error++;
    } else {
        emailField2.classList.remove('invalid-input');
    }
    

    // devuelve true si los correo es valido
    if(error>0) return false;

    return true;
}

function validar_campos_vacios(){
    const form = document.getElementById('asociados');
    const formData = new FormData(form);
    const requiredElements = form.querySelectorAll('[required]');
    var error = 0; 
    // Verificar si todos los campos requeridos están llenos
    requiredElements.forEach(element => {
        element.classList.remove('invalid-input');
        if (!element.value) {
            element.classList.add('invalid-input');
            error++;
        }
    });

    //  Si todos los campos requeridos están llenos la función devuelve true
    return error === 0;
    
}

function actualizar() {
    const form = document.getElementById('asociados');
    const formData = new FormData(form);

    valid = validar_campos_vacios();
    correos_validos = correo_valido();
    console.log("valid "+valid);
    console.log("correos_validos "+correos_validos)
    var error = 0;  var msg="";
    if(!valid){ error++;  msg += "Debe incluir todos los datos obligatorios <br>"; }
    if(!correos_validos){ error++;  msg += "Se deben incluir emails validos <br>"; }
    if (error > 0) {
        alerta(msg);
        return;
    }

    fetch('actualizar_asociado.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            console.log(data);
            alerta('Registro actualizado exitósamente');
        } else {
            alerta('Error al actualizar el registro: ' + data.message);
        }
    })
    .catch(error => {
        console.log('Error:', error);
        alerta('Error al actualizar el registro...');
    });
}


</script>


<script src="node_modules/bootstrap/dist/js/bootstrap.bundle.min.js"></script>

<?php
include("footer.php");

//echo $_SESSION['foto_up'];
//echo $_SESSION['realsql'];