<div align="center">

<table>
  <tr>
    <td align="center" width="150">
      <img width="120" height="120" alt="utplogo" src="https://github.com/user-attachments/assets/a968e47c-12ab-4109-b141-0c64c0b365a8" />
    </td>
    <td align="center">
      <h3>UNIVERSIDAD TECNOLÓGICA DE PANAMÁ</h3>
      <b>Facultad de Ingeniería de Sistemas Computacionales</b><br/>
      Campus Víctor Levis Sasso<br/><br/>
      <h2>🎯 Sistema de Trivias</h2>
      <i>Examen Final – Propuesta de Examen Final</i>
    </td>
    <td align="center" width="150">
      <img width="120" height="120" alt="fisc" src="https://github.com/user-attachments/assets/4fdcad33-027a-4884-914a-13fc80d8c4d1"/>
    </td>
  </tr>
  <tr>
    <td colspan="3" align="center">
      <b>Estudiantes:</b><br/>
      Gabriel Mendoza<br/>
      Dylan Pitti<br/>
      Vasti Legaspi<br/>
      Samuel Orocu<br/><br/>
      <b><br/>
      <b>Curso:</b> Desarrollo de Software <br/>
      <b>Profesor(a):</b> Irina Fong <br/>
      <b>Fecha:</b> 6/12/2026
    </td>
  </tr>
</table>

<br/>

<img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/php/php-original.svg" alt="Logo de PHP" width="90"/>
&nbsp;&nbsp;&nbsp;
<img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/mysql/mysql-original.svg" alt="Logo de MySQL" width="90"/>

<br/><br/>

</div>

---
# Sistema de Trivias

Aplicación web de trivias desarrollada en **PHP 8.3** y **MySQL 8.4**, con patrón MVC, conexión Singleton mediante PDO y control de acceso por roles (administrador, operativo y jugador).

- **Repositorio:** Semestral De desarrollo web 
- - **Backup de la base de datos:** `sql/trivias_db.sql` 
- **Video explicativo:** _(pega aquí la URL)_

Página de inicio<img width="1363" height="678" alt="inicio de la pagina" src="https://github.com/user-attachments/assets/1575a86c-f8e4-4c4d-886f-fbf0957748a5" />


---

## 1. Requisitos

| Componente | Versión |
|---|---|
| WAMP64 | con Apache 2.4 |
| PHP | 8.3.x |
| MySQL | 8.x |
| Navegador | Chrome, Edge o Firefox actualizados |

## 2. Instalación en WAMP64




### 2.4 Abrir la aplicación

`http://localhost/trivias/`

### 2.5 Acceso como administrador

Usuario `admin@trivias.com` la contraseña está guardada como hash. 
``


## 3. Acceso desde el teléfono

1. Teléfono y PC en la **misma red Wi-Fi**.
2. En la PC, `ipconfig` → copia la **Dirección IPv4** (ej. `192.168.1.12`).
3. Clic en el ícono de WAMP → **Poner en línea**.
4. Firewall de Windows: regla de entrada para el **puerto TCP 80** (perfil Privado).
5. En el teléfono abre `http://192.168.1.12/trivias/` (con **http**, no https).

| Síntoma en el teléfono | Causa probable |
|---|---|
| Carga infinita / tiempo agotado | Firewall o aislamiento de clientes del router |
| 403 Forbidden | WAMP no está "en línea" |
| Conexión rechazada | IP incorrecta o Apache detenido |

Para que los **códigos QR** se puedan escanear, en la pantalla *Códigos QR* cambia el campo "Dirección del servidor para los QR" de `http://localhost/trivias/` a `http://TU-IP/trivias/`.

---

## 4. Resumen de resultados

| Bloque | Casos | ✅ Pasó | ⚠️ |
|---|:---:|:---:|:---:|
| A. Autenticación y usuarios | 10 | 8 | 1 |
| B. Contenido: temas, niveles, preguntas, premios | 6 | 3 | 3 |
| C. Juego | 7 | 5 | 1 |
| D. Ranking, calificación y avatares | 5 | 4 | 0 |
| E. Códigos QR | 6 | 5 | 0 |
| F. Reportes | 2 | 2 | 0 |
| G. Seguridad y errores | 7 | 2 | 0 |
| **Total** | **43** | **29** | **5** |

**Leyenda:** ✅ evidencia completa · ⚠️ evidencia .

---

## 5. Plan de pruebas y evidencias

**Datos de prueba:** administrador `admin@trivias.com`; operativo `prueba@gmail.com` (cédula `9-3444-4443`); jugador `Gabriel`; ranking con 4 usuarios.

> Las capturas están en la carpeta `docs/capturas pruebas/` (la misma del zip, con sus subcarpetas y nombres originales).

### A. Autenticación y usuarios (Req. 1, 2, 13)

| # | Prueba | Resultado esperado | Estado | Nota |
|---|---|---|---|---|
| A1 | Login sin contraseña | "Escribe tu contraseña" | ⚠️ | Se probó con correo y sin contraseña; falta el caso con ambos campos vacíos |
| A2 | Correo con formato inválido | "El correo no tiene un formato válido" | ✅ |  |
| A3 | Contraseña incorrecta | Mensaje de credenciales incorrectas | ✅ |  |
| A4 | Login de administrador | Entra al panel | ✅ | Se ve la sesión "Administrador (tú)" en las capturas de A5 |
| A5 | Crear un usuario operativo | Se crea y aparece en el listado | ✅ |  |
| A6 | Repetir cédula o correo | "Ya existe una cuenta con esa cédula/correo" | ✅ | Probado desde el registro público (mismas reglas de validación) |
| A7 | Nombre con números (`Remi123`) | "Tu nombre solo puede tener letras y espacios" | ✅ |  |
| A8 | Editar un usuario | La cédula no se puede modificar | ✅ |  |
| A9 | Entrar con usuario inactivo (`activo=0`) | No permite el acceso | ✅  |  |
| A10 | Contraseña solo con números | "Mínimo 8 caracteres, con al menos una letra y un número" | ✅ |  |

**Evidencias**

**A1 · Login sin contraseña**

<img width="474" height="385" alt="intento de ingresar sin contraseña" src="https://github.com/user-attachments/assets/3d1b4e93-1b5b-4d90-8fa0-225287a4b7c7" />



**A2 · Correo con formato inválido**

<img width="303" height="348" alt="correo con formato no valido" src="https://github.com/user-attachments/assets/88627300-9a18-4413-83a2-d76044caa384" />


**A3 · Contraseña incorrecta**

<img width="309" height="406" alt="contraseña incorrecta" src="https://github.com/user-attachments/assets/e121f2d6-a873-4577-a8b7-3c0110a51782" />



**A5 · Crear un usuario operativo**

<img width="669" height="646" alt="agregar usuario operador" src="https://github.com/user-attachments/assets/c0b8935c-3d14-4867-9937-22a02db6843d" />

<img width="659" height="459" alt="operador agregado exitoso" src="https://github.com/user-attachments/assets/8dfad884-5dc2-4522-aead-303e1495548a" />



**A6 ·  Creacion de usario con cedula ya ingresada**


<img width="1286" height="534" alt="creacion de usario con cedula ya ingresada" src="https://github.com/user-attachments/assets/5d22e70a-2ee0-4863-bcfe-606bcfce4760" />

**A6 ·  Creacion de usuario repitiendo cedula que ya existe**

<img width="405" height="453" alt="creacion de usuario repitiendo cedula que ya existe" src="https://github.com/user-attachments/assets/7c49e850-4f2a-4c4b-bc2d-d81ffd964e76" />


**A7 · Nombre con números no se permite(`Remi123`)**

img width="478" height="535" alt="nombre de usuario no permitido" src="https://github.com/user-attachments/assets/a6afbd2e-9f67-4ec4-82ab-82501f8da871" />



**A8 · Editar un usuario no permite modificar la cédula**

<img width="650" height="414" alt="no se puede modificar cedula" src="https://github.com/user-attachments/assets/b4140f8a-c164-4153-a324-9f66ef91dfde" />






**A9 · Contraseña solo con números**

<img width="407" height="436" alt="contraseña con solo numero" src="https://github.com/user-attachments/assets/cc38b533-550b-486f-ac44-478ca10f7f46" />



### B. Contenido: temas, niveles, preguntas, premios (Req. 3, 4, 5, 6, 9, 16, 17)

| # | Prueba | Resultado esperado | Estado | Nota |
|---|---|---|---|---|
| B1 | Temas creados y visibles | 4 temas con imagen y 18 preguntas cada uno | ✅ |  |
| B2 | Preguntas de opción múltiple y verdadero/falso | Ambos tipos se muestran y se juegan | ✅ |  |
| B3 | Premios con imagen y puntos por nivel | Listado con imagen, tema, nivel y puntos | ✅ |  |
| B4 | Imágenes de resultado por rango de aciertos | Una imagen distinta por rango | 
| B5 | Subir un archivo no permitido (`.exe`) | Lo rechaza | 
| B6 | Eliminar una pregunta | Desaparece del listado | 

**Evidencias**

**B1 · Temas creados y visibles**

<img width="650" height="627" alt="temas agregados a la pagina" src="https://github.com/user-attachments/assets/bfb394cd-016a-47a6-869b-660006447563" />



**B2 · Preguntas de opción múltiple y verdadero/falso listado de preguntas**

<img width="643" height="410" alt="preguntas verdadero falso" src="https://github.com/user-attachments/assets/50426508-b507-4201-a239-bcf7c29664dc" />



**B3 · Premios con imagen y puntos por nivel (listado de premios)**

<img width="666" height="634" alt="listado de premios" src="https://github.com/user-attachments/assets/52f06409-99ca-4305-8b7c-f3bf0004001d" />


**B4 · Imágenes de resultado por rango de aciertos**

<img width="637" height="576" alt="ranking listado de los mejores" src="https://github.com/user-attachments/assets/44e04dac-9254-4fbb-a84b-df8730c8629c" />




**B5 · Subir un archivo no permitido (`.exe`)**

<img width="289" height="524" alt="intento de agregar una ejecutable pero no deja" src="https://github.com/user-attachments/assets/ccb9e18e-deb4-4914-aaab-41b643252e5b" />



**B6 · Eliminar una pregunta**

<img width="624" height="295" alt="eliminacion de pregunta" src="https://github.com/user-attachments/assets/b4a0c06a-438a-424b-b27d-25e048363c91" />



### C. Juego (Req. 4, 5, 8, 9, 16)

| # | Prueba | Resultado esperado | Estado | Nota |
|---|---|---|---|---|
| C1 | Jugador nuevo | Solo Novato disponible; los demás bloqueados | ✅ |  |
| C2 | Aprobar Novato con 5/5 | Imagen de resultado, premio y puntos | ✅ |  |
| C3 | Revisar el siguiente nivel | Principiante se desbloquea; Experto sigue bloqueado | ✅ |  |
| C4 | Intentar entrar a un nivel bloqueado por URL | No permite jugarlo | 
| C5 | Fallar a propósito | No aprueba; imagen de resultado distinta | ✅ |  |
| C6 | Repetir un nivel ya aprobado | El premio no se duplica | ✅ | Sin tarjeta de premio y puntos totales sin cambio (150) |


**Evidencias**

**C1 · Jugador nuevo**

<img width="622" height="567" alt="jugador nuevo novato" src="https://github.com/user-attachments/assets/91d64176-cf43-4b24-8578-826a433c1e73" />


**C2 · Aprobar Novato con 5/5**

<img width="629" height="633" alt="Resolver quiz 5 de 5" src="https://github.com/user-attachments/assets/3c059ab0-b751-40d0-b500-68f3f44db283" />


**C3 · Revisar el siguiente nivel.  Se desbloquea ahora principiante despues de hacer el quiz de novato**

<img width="603" height="424" alt="Se desbloquea ahora principiante despues de hacer el quiz de novato" src="https://github.com/user-attachments/assets/17e1b9c3-901c-431a-b78a-c186159650cf" />


**C4 · Intentar entrar a un nivel bloqueado por URL y no deja entrar al nivel experto**

<img width="667" height="528" alt="Ingreso la url de Experto y no deja jugarlo ya que no lo desbloquie" src="https://github.com/user-attachments/assets/77074cfd-f541-413d-a8cd-7c325ccf3b2e" />



**C5 · Fallar a propósito y sigue bloqueado el siguente nivel**

<img width="678" height="511" alt="fallo a proposito y sigue bloqueado el siguente nivel" src="https://github.com/user-attachments/assets/457d7056-6b26-406a-8dba-364a59be0e95" />



**C6 · Repetir un nivel ya aprobado (para ver si me dan de nuevo la insignia)**

<img width="677" height="604" alt="repito el nivel a proposito para ver si me dan de nuevo la insignia" src="https://github.com/user-attachments/assets/6e34ab9f-c14d-49a6-a214-5aa07d40f5df" />





### D. Ranking, calificación y avatares (Req. 7, 8, 18)

| # | Prueba | Resultado esperado | Estado | Nota |
|---|---|---|---|---|
| D1 | Ranking con 3 o más jugadores | Posición propia, puntos, avance y premios | ✅ |  |
| D2 | Calificar un tema jugado | Se guarda la opinión | ✅ |  |
| D3 | Calificar un tema no jugado | borrar el registro | ✅ |  |
| D5 | El jugador usa un avatar | Aparece "En uso" y en la barra superior | ✅ |  |

**Evidencias**

**D1 · Ranking con 3 o más jugadores (vista de administrador**

<img width="679" height="575" alt="Ranking de 3 o más jugadores" src="https://github.com/user-attachments/assets/118ff884-2604-49b6-b984-252062db5628" />



**D2 · Calificar un tema jugado**

![D2 Realizo calificacion de nivel ya realizado]<img width="659" height="456" alt="Realizo calificacion de nivel ya realizado" src="https://github.com/user-attachments/assets/42f29c5e-042f-4c9e-9ed8-1546d450a6ce" />

**D2 ·  Se guarda de forma correcta la opinion**

<img width="625" height="104" alt="Se guarda de forma correcta la opinion" src="https://github.com/user-attachments/assets/67f1b6b4-e6f0-4e40-8fdc-f4b2ebf7d48c" />






**D4 · Subir, editar, activar/desactivar un avatar**

<img width="668" height="508" alt="Admin editar eliminar " src="https://github.com/user-attachments/assets/425dba9b-483d-40ef-85e1-61d85819158e" />

**D4 · Ingresar avatar**

<img width="665" height="363" alt="Ingresar avatar" src="https://github.com/user-attachments/assets/05058471-1403-4fc7-87ef-6ebb79c3ff9b" />


**D5 · El jugador usa un avatar**

<img width="683" height="338" alt="Avatar guardado" src="https://github.com/user-attachments/assets/4a8e48ea-cb09-4393-acb5-d4f52005d4f5" />



### E. Códigos QR (Req. 10, 19)

| # | Prueba | Resultado esperado | Estado | Nota |
|---|---|---|---|---|
| E1 | Generar QR por nivel (sesión operativa) | Se muestran los códigos con su estado | ✅ |  |
| E2 | Abrir el enlace sin sesión | Pide iniciar sesión y regresa al set | ✅ |  |
| E3 | Jugar el set desde el QR | Se completa la partida del nivel | ✅ |  |
| E4 | Desactivar el QR y reabrir el enlace | "Código no válido" | ✅ |  |
| E5 | Alterar un carácter del token | "Código no válido" | ✅ |  |

**Evidencias**

**E1 · Generar QR por nivel (sesión operativa)**

<img width="882" height="613" alt="QR activo Modo operador" src="https://github.com/user-attachments/assets/4abfa5c9-b2b3-45e2-8fc8-cf6f39529ad7" />



**E2 · Abrir el enlace sin sesión Ingresando al qr pide iniciar sesion**

<img width="675" height="652" alt="Ingresando al qr pide iniciar sesion" src="https://github.com/user-attachments/assets/96c56d10-e1b7-436c-ae33-1286bc303ea6" />



**E3 · Jugar el set desde el QR**

<img width="655" height="639" alt="Realizo la prueba del qr" src="https://github.com/user-attachments/assets/f990395d-fb41-4c55-b24a-5949f9b753e3" />



**E4 · Desactivo el QR y reabrir el enlace**

<img width="594" height="573" alt="desactivo el qr" src="https://github.com/user-attachments/assets/59e3df45-354f-4e88-88b6-e69738ab1cb7" />

**E4 · Desactivo el qr y muestra en la pagina qr no valido**

<img width="1026" height="516" alt="Desactivo el qr y muestra en la pagina qr no valido " src="https://github.com/user-attachments/assets/d0b6d89f-155b-4767-bab9-39e844ed9a0c" />



**E5 · Alterar un carácter del token (ingreso un caracter que no existe)**

<img width="679" height="494" alt="Activo el qr pero ingreso un caracter que no existe y me muestra error en el qr ya que le agreuge una r " src="https://github.com/user-attachments/assets/d52b7a7c-ab12-49d9-b886-05ffcaaa5cc4" />




### F. Reportes (Req. 15)

| # | Prueba | Resultado esperado | Estado | Nota |
|---|---|---|---|---|
| F1 | Reporte en pantalla y descarga del Excel | Indicadores y 4 hojas | ✅ |  |
| F2 | Comparar el Excel con lo jugado | Los totales coinciden (4 jugadores, 18 partidas, promedio 41.1, 5.7 s) | ✅ |  |

**Evidencias**

**F1 · Reporte en pantalla y descarga del Excel**

<img width="535" height="636" alt="Descarga del excel" src="https://github.com/user-attachments/assets/5e077b06-1224-4412-b6af-844bdb7ddc13" />


**F2 · Comparar el Excel con lo jugado es correcto**

<img width="534" height="380" alt="Y comparado con lo jugado es correcto" src="https://github.com/user-attachments/assets/14cc68fc-8c6f-4326-b21a-48ae8794346f" />



### G. Seguridad y errores (Req. 11, 12, 13)

| # | Prueba | Resultado esperado | Estado | Nota |
|---|---|---|---|---|
| G1 | Usuario con rol mínimo abre `/trivias/usuarios/` | Acceso denegado | ✅ |  ||
| G3 | Intento de inyección SQL en el login | No entra | ✅ |  |



**Evidencias**

**G1 · Intento ingresar a usuarios con privilegio minimo`/trivias/usuarios/`**

<img width="733" height="193" alt="Intento ingresar a usuarios con privilegio minimo aparece error" src="https://github.com/user-attachments/assets/7d750982-c3ac-4d64-8099-0f3a3837f3ec" />






**G3 · Intento de inyección SQL en el login**

<img width="934" height="592" alt="Intento de inyeccion sql" src="https://github.com/user-attachments/assets/4cb0af0b-a579-4b45-b758-5d86a3672785" />











## 6. Problemas encontrados y solución

### Página sin estilos ni imágenes

Al abrir `http://localhost/trivias/trivias/` la página cargaba solo el HTML.

<img width="1358" height="674" alt="image" src="https://github.com/user-attachments/assets/9e6ad94c-14f3-444a-89b7-9c275e8cddb7" />


**Causa:** el proyecto quedó en `www\trivias\trivias\` (carpeta duplicada), pero `BASE_URL` apunta a `/trivias/`, y el navegador buscaba el CSS y las imágenes en una ruta inexistente (404).

**Solución:** mover el contenido de la carpeta interna a `C:\wamp64\www\trivias\` y abrir `http://localhost/trivias/`. Alternativa: cambiar `BASE_URL` a `'/trivias/trivias/'`.

### Error `Unknown database 'trivias_db'`

La base de datos no estaba importada en el equipo. Solución: importar `sql/trivias_db.sql` desde phpMyAdmin (sección 2.2).

### Posible error de colaciones (`Illegal mix of collations`)

Algunas columnas están en `utf8mb3` o `utf32` y el resto en `utf8mb4`. Si aparece el error:

```sql
ALTER TABLE theme_levels   CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
ALTER TABLE users          CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
ALTER TABLE questions      CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
ALTER TABLE answer_options CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### No se ve el enlace "Reportes" en el menú

El menú del administrador termina con Calificaciones, Códigos QR y **Reportes**. En ventanas angostas esos enlaces quedan fuera de la vista. Reducir el zoom (`Ctrl` + `-`) o abrir `http://localhost/trivias/reportes/index.php`.

---





## 8. Diagramas:
##Diagrama de Clases:
<img width="2505" height="1370" alt="clases_app (1)" src="https://github.com/user-attachments/assets/fb951a73-862a-4d29-bbd9-f7a2375d407a" />

##Diagrama entidad relación:
<img width="2152" height="2089" alt="er_" src="https://github.com/user-attachments/assets/c1fc0fe0-5768-44ec-afe0-93fad45fc223" />
