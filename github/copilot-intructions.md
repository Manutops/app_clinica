---
description: "Instrucciones para el desarrollo de la app de historias médicas: incluye requisitos funcionales, arquitectura y mejores prácticas."
---

# Requisitos de la App de Historias médicas

## Descripción General
[App historias clinicas es una aplicación que permitirá a un médico independiente llevar control de las historias médicas de sus pacientes, dandole un entorno donde poder almacenar dicha información de cada paciente, como a su vez la capcidad de actualizar las historias médicas de sus pacientes pero sin borrar los antecedentes, como si se tratara de que por cada actualización un nuevo commit al historial del paciente.]

## Requisitos Funcionales
- Usuario quiere iniciar sección:
* programa debe permitir que usuario ingrese su contraseña y usuario.
* Programa debe autenticar ese usuario y contraseña. 
* Programa debe validar los datos en menos de 1s

- Usuario desea abrir una historia médica:
* Programa debe tener botón que indique "nueva historia médica "
* programa debe mostrar "datos de filiación" como primera parte del formulario
* programa debe guardar  la fecha en la que se abre la historia médica
* programa debe permitir ingresar Cedula de Identidad (CI)
* programa debe permitir ingresar Nombre completo del paciente
* programa debe permitir ingresar Fecha de nacimiento del paciente
* programa debe permitir ingresar edad del paciente 
* programa debe permitir ingresar Ocupación del paciente
* programa debe permitir ingresar Estado Civil del paciente
* programa debe permitir ingresar número de teléfono del paciente.
* programa debe mostrar "Anamnesis" como segunda parte del formulario 
* programa debe permitir ingresar motivo de consulta del paciente
* programa debe permitir ingresar relato cronológico de la enfermedad actual del paciente 
* programa debe permitir ingresar antecedentes patológicos que haya tenido el paciente
* programa debe permitir ingresar enfermedades crónicas del paciente
* programa debe permitir ingresar cirugías previas a los que el paciente se ha sometido
* programa debe permitir ingresar alergias a algún medicamento o alimento por parte del paciente
* programa debe permitir ingresar antecedentes por parte de la familia del paciente
* programa debe permitir ingresar hábitos psicobiológicos del paciente 
* programa debe mostrar "Examen físico" como tercera parte del formulario 
* programa debe permitir ingresar la tensión del paciente en mmHg
* programa debe permitir ingresar la frecuencia cardíaca en latidos por minuto
* programa debe permitir ingresar la frecuencia respiratoria reparaciones por minuto 
* programa debe permitir ingresar la temperatura del paciente
* programa debe permitir ingresar el peso del paciente
* programa debe permitir ingresar la talla del paciente
* programa debe permitir ingresar el índice de masa corporal
* programa debe mostrar "Análisis y Plan" como cuarta  parte del formulario 
* programa debe permitir ingresar impresión diagnostica del doctor
* programa debe permitir ingresar exámenes de laboratorio que se van a solicitar
* programa debe permitir ingresar imágenes de diagnóstico avanzado que se le van a solicitar al paciente.
* programa debe permitir ingresar medicamentos que se le recetarán al paciente
* programa debe permitir ingresar tratamiento que debe cumplir el paciente
* programa debe permitir ingresar fecha de la nueva consulta para examinar evolución.
* Programa debe validar el formulario antes de inyectarlo en la BD
* Programa debe guardar todos los datos rellenados en el formulario en la BD.

- Usuario quiere Buscar historia médica por el CI del pacientes:
* Programa debe tener barra buscadora
* Programa debe permitir ingresar datos en la barra buscadora
* Programa debe permitir buscar en la BD las historias médicas usando como parámetro de búsqueda la CI paciente.
* Programa debe responder a esa búsqueda en menos de 1.5 s


- Usuario quiere Leer historia médica:
* Programa debe mostrar al usuario la historia médica del paciente correspondiente al numero de CI ingresado previamente.
* programa debe mostrar la fecha en la que se redactó la historia médica y cada una de sus actualizaciones posteriores
* Programa debe organizar la información de manera que alguien incluso no medico pueda entender.

- Usuario quiere Actualizar una historia médica:
* programa debe mostrar botón de "actualizar" la historia medica incorporado en la vista de lectura de historia médica.
* programa debe mostrar formulario  de "NOTA DE EVOLUCIÓN (FORMATO SOAP)" al presionar "actualizar"
* programa debe permitir que en el formulario se pueda ingresar el estado general del paciente: como se siente hoy?
* programa debe permitir que en el formulario se pueda ingresar síntomas actuales que presenta el paciente
* programa debe permitir que en el formulario se pueda ingresar un "si" o un "no" a la adherencia al tratamiento 
* programa debe permitir que en el formulario se pueda ingresar sí el tratamiento tuvo algún efecto colateral en la salud del paciente.
* programa debe permitir ingresar la tensión del paciente en mmHg
* programa debe permitir ingresar la frecuencia cardíaca en latidos por minuto
* programa debe permitir ingresar la frecuencia respiratoria reparaciones por minuto 
* programa debe permitir ingresar la temperatura del paciente
* programa debe permitir ingresar el peso del paciente
* programa debe permitir ingresar la talla del paciente
* programa debe permitir ingresar el índice de masa corporal
* programa debe permitir que en el formulario se pueda ingresar la evaluación objetiva del medico
* programa debe permitir que en el formulario se pueda ingresar el diagnostico que detecta el doctor.
* programa debe permitir que en el formulario se pueda ingresar las nuevas ordenes del médico.
* programa debe permitir que en el formulario se pueda ingresar los consejos dados al paciente
* programa debe permitir que en el formulario se pueda ingresar la fecha del nuevo control.
* programa deberá agregar la información a la historia medica sin borrar la información anterior.

- Usuario desea borrar historia medica:

* Programa deberá mostrar botón de "borrar" la historia medica incorporado en la vista de lectura de historia médica. 
* programa deberá mostrar cuestionario de "si" o "no" en forma de alerta de que se va a borrar información sensible de la BD
* programa deberá mostrar cuestionario de confirmación de que si esta totalmente de acuerdo de que el programa elimine todos los datos relacionados a ese paciente. 
* Programa deberá borrar todos los datos relacionados a la clave primeria del paciente (su numero de CI) para asi asegurar integridad de borrado de datos del paciente.  


## Arquitectura y Tecnologías
- [Especifica el stack: PHP usando framework de Laravel (con servidor XAMPP), base de datos MySQL, frontend HTML/CSS/JS.]
- [Patrones de diseño: MVC]

## Mejores Prácticas

||||||||||||||||||||||||reglas del negocio (app)|||||||||||||||||

Usuario quiere iniciar sección:

* contraseña debe estar hasheada
* el usuario y contraseña lo crea el desarrolllador, no el usuario .
* el usuario y contraseña no puede registrar usuarios , solo el desarrollador.
* el usuario y contraseña debe estar en el manual. 

Usuario desea abrir una historia médica por primera vez:

* la fecha y hora debe estar reflejada en el documento de historia medica.
* la cedula de identidad debe ser la PK para la tabla pacientes
* la edad del paciente debe ser un numero entero positivo
* el numero de teléfono debe guardarse en formato de numero telefónico (ejemplo: 0415-160 9447)
* el estado civil debe ser un formulario simple booleano de "soltero" o "casado"
* la tensión del paciente debe ser un numero entero positivo acompañado de su unidad que es mmHg
* la frecuencia cardiaca debe ser un numero entero positivo acompañado de su unidad que es LPM
* la frecuencia respiratoria debe ser un numero entero positivo acompañado de su unidad que es RPM
* la temperatura del paciente debe ser un numero float positivo acompañado de su unidad que es °C
* el peso del paciente debe ser un numero float positivo acompañado de su unidad que es Kg
* la talla del paciente debe ser un numero float positivo acompañado de su unidad que es m
* el índice de masa corporal debe ser un numero float positivo.

Usuario quiere Buscar historia médica por el CI del pacientes:

* el panel de búsqueda solo mostrará resultados si se utiliza el numero de cédula de los pacientes.

Usuario quiere Leer historia médica:

* cada nuevo commit que se realice en la historia médica debe registrar la fecha y hora de esa actualización, como si fuera un chat.

Usuario quiere Actualizar una historia médica:

* la tensión del paciente debe ser un numero entero positivo acompañado de su unidad que es mmHg
* la frecuencia cardiaca debe ser un numero entero positivo acompañado de su unidad que es LPM
* la frecuencia respiratoria debe ser un numero entero positivo acompañado de su unidad que es RPM
* la temperatura del paciente debe ser un numero float positivo acompañado de su unidad que es °C
* el peso del paciente debe ser un numero float positivo acompañado de su unidad que es Kg
* la talla del paciente debe ser un numero float positivo acompañado de su unidad que es m
* el índice de masa corporal debe ser un numero float positivo.
* el programa debe mostrar mensaje de confirmación si se va a actualizar la historia medica, después no hay marcha atrás, el commit quedará guardado.

Usuario desea borrar historia medica:

* debe haber mensaje de alerta y de confirmación cada vez que se quiera  borrar una historia médica.


Reglas generales:
* Para todos los formularios que no se especifican detalles en las reglas del negocio tomar como referencia que se podrá ingresar tanto cadenas de texto como números, caracteres especiales etc.
* la app debe tener validaciones de datos para todos los formularios para evitar intentar llenar el servidor con datos basura o simplemente evitar usar recursos en errores por parte del servidor. 

## Notas Adicionales
- comenta en español el código para que un programador principiante pueda entender, explicando el que, el porque y el para qué del codigo de la app.
- trabaja con el entorno que ya tenemos creado de laravel.
- debes crear la BD también en MySQL