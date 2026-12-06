# Guía de trabajo adaptada: VS Code y GPT

## Entorno elegido
Oscar Andres Yaranga Huamanchaqui ha elegido Visual Studio Code con GPT porque le resulta más cómodo. La herramienta elegida ayuda a redactar, contrastar y corregir; el estudiante revisa y asume la responsabilidad del resultado. La especificación inicial de este paquete fue preparada con Codex y GPT, y puede abrirse y continuarse en VS Code.

## Flujo de trabajo
1. Abrir la carpeta raíz del proyecto en Visual Studio Code y revisar el D0 en `docs/D0.pdf`.
2. Leer las instrucciones del proyecto en `.vscode/steering/`: producto, tecnología, estructura y reglas.
3. Solicitar a GPT la revisión de `.vscode/specs/preverix-pmv/requirements.md` y contrastar los criterios con el D0 y los ocho invariantes.
4. Revisar `design.md`: arquitectura, modelo, contratos JSON y pantallas; corregir inconsistencias antes de programar.
5. Revisar `tasks.md` como lista pendiente para el día 3. En el día 2 no se implementan las tareas.
6. Revisar los ADR y completar `docs/validacion.md` con las decisiones y los prompts efectivamente utilizados. No atribuir a herramientas acciones que no ocurrieron.
7. Inicializar Git, revisar que no se incluyan secretos, crear un repositorio público en GitHub, subir los archivos y comprobar el enlace sin iniciar sesión.
8. Publicar en Padlet el enlace con el título, descripción y plazo exigidos por la guía original.

## Correspondencia con la guía original
Se emplean VS Code y GPT en lugar del flujo propuesto con Kiro. Las instrucciones se guardan en `.vscode/steering/` y la especificación en `.vscode/specs/preverix-pmv/`. La guía original declara obligatorias las rutas `.kiro/steering/` y `.kiro/specs/preverix-pmv/`: esta adaptación no garantiza que se acepte en la evaluación. Confirmar esa diferencia con la docente; usar VS Code no exige cambiar las rutas si se necesita seguir la guía literalmente.

El alcance, los ocho invariantes, el stack, la trazabilidad y el resto de criterios se mantienen. Las reglas de datos y las restricciones de uso de IA del día 1 siguen aplicándose según la guía original.
