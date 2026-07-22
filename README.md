<div align="center">
  <table style="width:100%; border:none; background-color:transparent;">
    <tr>
      <td style="width:20%; text-align:left; border:none;">
        <img src="img/iz.png" alt="Logo SEP/TecNM" width="120">
      </td>
      <td style="width:60%; text-align:center; border:none;">
        <h2>TECNOLÓGICO NACIONAL DE MÉXICO</h2>
        <h3>INSTITUTO TECNOLÓGICO DE OAXACA</h3>
      </td>
      <td style="width:20%; text-align:right; border:none;">
        <img src="img/de.png" alt="Logo ITO" width="100">
      </td>
    </tr>
  </table>
<br>
<p><b>CARRERA:</b></p>
  <p>INGENIERÍA EN SISTEMAS COMPUTACIONALES</p>
<br>
<p><b>MATERIA:</b> PROGRAMACIÓN WEB</p>
<br>
<p><b>PRESENTA:</b></p>
  <p><b>MEIXUEIRO CRUZ ARTURO DANIEL</b></p>
<br>
<p><b>NOMBRE DEL CATEDRÁTICO:</b> MARTINEZ NIETO ADELINA</p>
<br>
<p><b>ACTIVIDAD:</b> Actividad 4: API REST con Laravel y Autenticación con Sanctum</p>
<br><br>
</div>
<div align="right">
  <p>21 DE JULIO DEL 2026</p>
</div>

## URL PARA BRUNO
Primero ocupamos register:
http://66.179.93.253/ADMCact4/api/register

DE ahi la api para crear y listar los peces
http://66.179.93.253/ADMCact4/api/fish

Y para elimar o editar los peces la misma solamente cambiando la x por la id del pez
http://66.179.93.253/ADMCact4/api/fish/x

## PARA PODER HACER LAS CONUSLTAS OCUPAMOS UN TOKEN EL CUAL ES OBTENIDO MEDIANTE UN REGISTRO DE USUARIO, SE PUEDE OCUPAR ESTE SOLAMENTE ALTERANDO LA X POR CUALQUIER COSA, ESE TOQUEN SE PEGE EN AUTH (BEAR) Y CON ESO SE PUEDE PROSEGUIR

{
    "name": "Arturo",
    "email": "arturox@test.com",
    "password": "password123"
}


## DEMOSTRACION DE FUNCIONAMIENTO
### MODO LOCAL (SIN LA VPS SOLAMENTE CORRIENDO CON NUESTRO SERVER LOCAL)
### OBTENCION DE TOKEN
 
COMO METODO DE SEGURIDAD AL MOMENTO DE REGISTRARSE EL USUARIO OBTIENE UN TOKEN CON EL CUAL PUEDE VER REALIZAR TODAS LAS CONSULTAS PROGRAMADAS EN NUESTRA API

![TOKEN SIN VPS](img/TOKENNOVPS.png)

### CREACION DE PEZ
Ese token se copia y pega en cada auth para poder tener autorizacion de hacer cosas con nuestra api, la siguiente imagen pertence a la creacion de un pez en nuestra api

![CREACION DE PEZ](img/CREARPEZNOVPS.png)


### LISTADO DE PECES

La siguiente imagen es la vista del pez que agregamos antes

![LISTA DE PECES](img/VERPEZNOVPS.png)


### MODIFICACION DE PEZ

La siguiente imagen es una actualizacion en nuestro pez pudiendo ser cualquier atributo, en la ruta devemos poner el id del pez que queremos modificar

![MODIFICACION DEL PEZ](img/CAMBIARATRIBUTONOVPS.png)


### ELIMINACION DE PEZ 

Comando para eliminar el pez, al igual que el anterior debemos dar el id del pez  

![ELIMINACION DEL PEZ](img/ELIMINARNOVPS.png)

### VERSION EN EL VPS 
### OBTENCION DEL TOKEN VPS

Mismo comando solamente que ahora apuntando a la vps

![TOKEN CON VPS](img/tokenvps.png)

### CREACION DEL PEZ VPS

Lo mismo que el anterior a tal grado de igual ocupar un token distinto obtenido desde el vps 

![CREACION DEL PEZ CON VPS](img/creacionvps.png)

### LISTADO DE PECES VPS

La siguiente imagen es la vista del pez que agregamos antes

![LISTA DE PECES](img/listadovps.png)


### MODIFICACION DE PEZ VPS

La siguiente imagen es una actualizacion en nuestro pez pudiendo ser cualquier atributo, en la ruta devemos poner el id del pez que queremos modificar

![MODIFICACION DEL PEZ](img/actualizacionvps.png)

DEMOSTRACION
![MODIFICACION DEL PEZ](img/actualizacionvps.png)


### ELIMINACION DE PEZ VPS

Comando para eliminar el pez, al igual que el anterior debemos dar el id del pez  

![ELIMINACION DEL PEZ](img/eliminarvps.png)

DEMOSTRACION
![ELIMINACION DEL PEZ](img/demostracioneliminacionvps.png)